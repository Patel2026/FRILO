<?php

namespace App\Services;

use App\Models\ContactRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ContactRetentionService
{
    /** @return Builder<ContactRequest> */
    public function candidates(): Builder
    {
        $cutoff = now()->subMonthsNoOverflow(12)->startOfSecond();

        return ContactRequest::withTrashed()
            ->where('status', ContactRequest::STATUS_DONE)
            ->whereNull('order_reference')
            ->whereNotIn('email', function ($query): void {
                $query->select('users.email')
                    ->from('users')
                    ->join('orders', 'orders.user_id', '=', 'users.id');
            })
            ->where('created_at', '<=', $cutoff)
            ->where('processed_at', '<=', $cutoff)
            ->where('updated_at', '<=', $cutoff);
    }

    /** @param list<int> $ids */
    public function purgeReviewedContacts(array $ids): int
    {
        if ($ids === []) {
            throw new RuntimeException('Indiquez les identifiants des demandes vérifiées.');
        }

        return DB::transaction(function () use ($ids): int {
            $contacts = $this->candidates()->whereKey($ids)->orderBy('id')->lockForUpdate()->get();
            if ($contacts->count() !== count($ids)) {
                throw new RuntimeException('La sélection contient une demande absente ou non éligible. Aucune suppression effectuée.');
            }

            foreach ($contacts as $contact) {
                if (! $contact->forceDelete()) {
                    throw new RuntimeException('La suppression a échoué. Aucune suppression effectuée.');
                }
            }

            return $contacts->count();
        });
    }
}
