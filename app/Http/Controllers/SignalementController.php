<?php

namespace App\Http\Controllers;
use App\Models\Signalement;

use Illuminate\Http\Request;

class SignalementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->user()->role === 'citoyen') {
            $signalements = Signalement::where('utilisateur_id', $request->user()->id)->get();
        } else {
            $signalements = Signalement::all();
        }

        return view('signalements.index', compact('signalements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('signalements.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'geometrie' => 'required|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('signalements', 'public');
        }

        $validated['utilisateur_id'] = $request->user()->id;
        $validated['statut'] = 'en attente';

        Signalement::create($validated);

        return redirect()->route('signalements.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Signalement $signalement)
    {
        return view('signalements.show', compact('signalement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Signalement $signalement)
    {
        return view('signalements.edit', compact('signalement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Signalement $signalement)
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'geometrie' => 'required|string',
            'photo' => 'nullable|image|max:2048',
            'statut' => 'required|string',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('signalements', 'public');
        }

        $signalement->update($validated);

        return redirect()->route('signalements.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Signalement $signalement)
    {
        $signalement->delete();

        return redirect()->route('signalements.index');
    }
}
