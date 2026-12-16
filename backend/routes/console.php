<?php

use App\Services\ContactRetentionService;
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
