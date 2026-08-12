<?php

namespace App\Observers;

use App\Models\Signalement;
use App\Models\Historique;
class SignalementObserver
{
    /**
     * Handle the Signalement "created" event.
     */
    public function created(Signalement $signalement): void
    {
        Historique::create([
            'type_objet' => 'Signalement',
            'id_objet' => $signalement->id,
            'action' => 'création',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Signalement "updated" event.
     */
    public function updated(Signalement $signalement): void
    {
        Historique::create([
            'type_objet' => 'Signalement',
            'id_objet' => $signalement->id,
            'action' => 'modification',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Signalement "deleted" event.
     */
    public function deleted(Signalement $signalement): void
    {
        Historique::create([
            'type_objet' => 'Signalement',
            'id_objet' => $signalement->id,
            'action' => 'suppression',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Signalement "restored" event.
     */
    public function restored(Signalement $signalement): void
    {
        //
    }

    /**
     * Handle the Signalement "force deleted" event.
     */
    public function forceDeleted(Signalement $signalement): void
    {
        //
    }
}
