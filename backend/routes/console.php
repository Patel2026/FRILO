<?php

use App\Services\ContactRetentionService;
use App\Services\OrderRetentionService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('frilo:retention-contacts {--apply} {--id=*}', function (ContactRetentionService $retention): int {
    if (! $this->option('apply')) {
        $candidates = $retention->candidates();
        $this->info('Demandes éligibles : '.$candidates->count());
        $ids = $candidates->orderBy('id')->limit(100)->pluck('id');
        if ($ids->isNotEmpty()) {
            $this->line('Identifiants à vérifier (100 premiers) : '.$ids->implode(', '));
        }

        return 0;
    }

    $ids = $this->option('id');
    if ($ids === [] || count($ids) > 100 || count(array_unique($ids)) !== count($ids)
        || collect($ids)->contains(fn ($id) => filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false)) {
        $this->error('Indiquez entre 1 et 100 identifiants positifs distincts à supprimer.');

        return 1;
    }

    try {
        $deleted = $retention->purgeReviewedContacts(array_map('intval', $ids));
    } catch (RuntimeException $exception) {
        report($exception);
        $this->error('Purge interrompue. Vérifiez que toutes les demandes de la sélection sont encore éligibles.');

        return 1;
    }

    $this->info('Demandes supprimées : '.$deleted);

    return 0;
})->purpose('Simuler la rétention des contacts ou purger une sélection vérifiée');

Artisan::command('frilo:order-follow-up-closed {order} {date}', function (OrderRetentionService $retention): int {
    $id = filter_var($this->argument('order'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $date = $this->argument('date');
    if ($id === false || ! preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
        $this->error('Indiquez un identifiant de commande et une date au format AAAA-MM-JJ.');

        return 1;
    }

    try {
        $retention->recordClosure($id, $date);
    } catch (InvalidArgumentException $exception) {
        $this->error($exception->getMessage());

        return 1;
    }

    $this->info('Fin de suivi enregistrée.');

    return 0;
})->purpose('Enregistrer la date vérifiée de fin de suivi contractuel');

Artisan::command('frilo:retention-orders {--apply} {--id=*}', function (OrderRetentionService $retention): int {
    if (! $this->option('apply')) {
        $candidates = $retention->candidates();
        $this->info('Dossiers éligibles : '.$candidates->count());
        $ids = $candidates->orderBy('id')->limit(100)->pluck('id');
        if ($ids->isNotEmpty()) {
            $this->line('Identifiants à vérifier (100 premiers) : '.$ids->implode(', '));
        }

        return 0;
    }

    $ids = array_map(fn ($id) => filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]), $this->option('id'));
    if ($ids === [] || count($ids) > 100 || in_array(false, $ids, true) || count(array_unique($ids)) !== count($ids)) {
        $this->error('Indiquez entre 1 et 100 identifiants positifs distincts à traiter.');

        return 1;
    }

    try {
        $count = $retention->purgeReviewedOrders($ids);
    } catch (InvalidArgumentException $exception) {
        $this->error($exception->getMessage());

        return 1;
    }

    $this->info('Dossiers dont les données de suivi ont été retirées : '.$count);

    return 0;
})->purpose('Simuler la rétention des dossiers de commande ou traiter une sélection vérifiée');
