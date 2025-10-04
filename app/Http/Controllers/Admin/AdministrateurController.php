<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;

use Illuminate\Http\Request;

class AdministrateurController extends Controller
{
      public function index()
    {
        $commandes = Commande::with('user')->latest()->get(); 

        return view('admin.commandes.index', compact("commandes"));
    }

    public function show($id)
    {
        // $commande = Order::with('user', 'items')->findOrFail($id);
        return view('admin.commandes.show', compact('id'));
    }

    public function edit($id)
    {
        // $commande = Order::findOrFail($id);
        return view('admin.commandes.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:Payée,En attente,Annulée',
        ]);

        // $commande = Order::findOrFail($id);
        // $commande->update($request->only('statut'));

        return redirect()->route('admin.commandes.index')
                        ->with('success', 'Commande mise à jour avec succès.');
    }

    public function destroy($id)
    {
        // Order::findOrFail($id)->delete();

        return redirect()->route('admin.commandes.index')
                        ->with('success', 'Commande supprimée avec succès.');
    }
}
