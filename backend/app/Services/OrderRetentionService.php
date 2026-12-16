<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderRetentionService
{
    private const TERMINAL = [OrderStatus::Completed->value, OrderStatus::Cancelled->value];

    /** @return Builder<Order> */
    public function candidates(): Builder
    {
        $cutoff = now()->subYearsNoOverflow(3)->startOfDay();

        return Order::withTrashed()
            ->whereIn('status', self::TERMINAL)
            ->whereNull('operational_data_purged_at')
            ->where('follow_up_closed_on', '<=', $cutoff->toDateString())
            ->where('updated_at', '<', $cutoff->copy()->addDay())
            ->where(fn (Builder $query) => $query->whereNull('hosting_expires_at')->orWhere('hosting_expires_at', '<=', $cutoff->toDateString()))
            ->whereDoesntHave('instruction', fn (Builder $query) => $query->where('updated_at', '>=', $cutoff->copy()->addDay()));
    }

    public function recordClosure(int $id, string $date): void
    {
        $parts = explode('-', $date);
        if (count($parts) !== 3 || ! checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])
            || CarbonImmutable::parse($date)->isFuture()) {
            throw new InvalidArgumentException('Indiquez une date de fin de suivi valide (AAAA-MM-JJ).');
        }

        DB::transaction(function () use ($id, $date): void {
            $order = Order::withTrashed()->lockForUpdate()->find($id);
            if (! $order || ! in_array($order->status->value, self::TERMINAL, true)
                || $order->operational_data_purged_at !== null || $date < $order->created_at->toDateString()) {
                throw new InvalidArgumentException('La date doit correspondre à un dossier terminé ou annulé, avant purge.');
            }

            Order::withoutTimestamps(fn () => $order->forceFill(['follow_up_closed_on' => $date])->save());
        });
    }

    /** @param list<int> $ids */
    public function purgeReviewedOrders(array $ids): int
    {
        if ($ids === []) {
            throw new InvalidArgumentException('Indiquez les identifiants des dossiers vérifiés.');
        }

        return DB::transaction(function () use ($ids): int {
            $orders = $this->candidates()->whereKey($ids)->orderBy('id')->lockForUpdate()->get();
            if ($orders->count() !== count($ids)) {
                throw new InvalidArgumentException('Au moins un dossier est absent ou non éligible. Aucune donnée modifiée.');
            }

            $cutoff = now()->subYearsNoOverflow(3)->startOfDay()->addDay();
            foreach ($orders as $order) {
                $instruction = $order->instruction()->lockForUpdate()->first();
                if ($instruction && $instruction->updated_at >= $cutoff) {
                    throw new InvalidArgumentException('Des instructions ont changé. Aucune donnée modifiée.');
                }

                $instruction?->update([
                    'enterprise_name' => null,
                    'activity_description' => null,
                    'colors' => null,
                    'specific_instructions' => null,
                ]);
                $order->forceFill([
                    'client_feedback' => null,
                    'preview_url' => null,
                    'material_missing_note' => null,
                    'delivery_note' => null,
                    'internal_follow_up_note' => null,
                    'last_client_reminder_message' => null,
                    'operational_data_purged_at' => now(),
                ])->save();
            }

            return $orders->count();
        });
    }
}
