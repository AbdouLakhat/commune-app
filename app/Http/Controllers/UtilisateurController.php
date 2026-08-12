<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class UtilisateurController extends Controller
{
    public function index()
    {
        $utilisateurs = User::all();

        return view('utilisateurs.index', compact('utilisateurs'));
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,agent,citoyen',
        ]);

        $user->update($validated);

        return redirect()->route('utilisateurs.index');
    }
}
