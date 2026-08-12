<?php

namespace App\Observers;
use App\Models\Historique;
use App\Models\Zone;

class ZoneObserver
{
    /**
     * Handle the Zone "created" event.
     */
    public function created(Zone $zone): void
    {
        Historique::create([
            'type_objet' => 'Zone',
            'id_objet' => $zone->id,
            'action' => 'création',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Zone "updated" event.
     */
    public function updated(Zone $zone): void
    {
        Historique::create([
            'type_objet' => 'Zone',
            'id_objet' => $zone->id,
            'action' => 'modification',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Zone "deleted" event.
     */
    public function deleted(Zone $zone): void
    {
        Historique::create([
            'type_objet' => 'Zone',
            'id_objet' => $zone->id,
            'action' => 'suppression',
            'utilisateur_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Zone "restored" event.
     */
    public function restored(Zone $zone): void
    {
        //
    }

    /**
     * Handle the Zone "force deleted" event.
     */
    public function forceDeleted(Zone $zone): void
    {
        //
    }
}
