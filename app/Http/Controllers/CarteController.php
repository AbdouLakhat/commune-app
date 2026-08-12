<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Zone;
use App\Models\Equipement;
use App\Models\Signalement;
class CarteController extends Controller
{
    public function index()
    {
        $zones = Zone::all();
        $equipements = Equipement::all();
        $signalements = Signalement::all();

        return view('carte.index', compact('zones', 'equipements', 'signalements'));
    }
}
