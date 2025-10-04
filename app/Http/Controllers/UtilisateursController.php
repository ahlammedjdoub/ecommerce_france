<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;


class UtilisateursController extends Controller
{
    public function index()
    {
        $utilisateurs = User::with('commandes')->get(); // Uncomment when you have User model
        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function show($id)
    {
        // $utilisateur = User::with('orders')->findOrFail($id);
        return view('admin.utilisateurs.show', compact('id'));
    }

    public function destroy($id)
    {
        // User::findOrFail($id)->delete();

        return redirect()->route('admin.utilisateurs.index')
                        ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
