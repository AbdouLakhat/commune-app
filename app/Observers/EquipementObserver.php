<?php

namespace App\Observers;

use App\Models\Equipement;
use App\Models\Historique;
class EquipementObserver
{
    /**
     * Handle the Equipement "created" event.
     */
    public function created(Equipement $equipement): void
    {
        Historique::create([
            'type_objet' => 'Equipement',
            'id_objet' => $equipement->id,
            'action' => 'création',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Equipement "updated" event.
     */
    public function updated(Equipement $equipement): void
    {
        Historique::create([
            'type_objet' => 'Equipement',
            'id_objet' => $equipement->id,
            'action' => 'modification',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Equipement "deleted" event.
     */
    public function deleted(Equipement $equipement): void
    {
        Historique::create([
            'type_objet' => 'Equipement',
            'id_objet' => $equipement->id,
            'action' => 'suppression',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Equipement "restored" event.
     */
    public function restored(Equipement $equipement): void
    {
        //
    }

    /**
     * Handle the Equipement "force deleted" event.
     */
    public function forceDeleted(Equipement $equipement): void
    {
        //
    }
}
