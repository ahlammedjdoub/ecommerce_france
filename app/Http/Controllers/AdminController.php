<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Commande;
use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function dashboard(){

        $totalProduits = Produit::count();
        $totalCategories = Categorie::count();
        $totalUtilisateurs = User::count();
        $totalCommandes = Commande::count();

        return view('admin.layout', compact('totalProduits',
        'totalCategories',
        'totalUtilisateurs',
        'totalCommandes'));
    }
}

class ProduitsController extends Controller
{
    public function index()
    {
        // $produits = Product::all();
        return view('admin.produits.index');
    }

    public function create()
    {
        return view('admin.produits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'categorie' => 'required|string|max:255',
            'prix' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|string|in:jpg, png, gif',
        ]);

        // Product::create($request->all()); // Uncomment when you have Product model

        return redirect()->route('admin.produits.index')
                        ->with('success', 'Produit créé avec succès.');
    }

    public function edit($id)
    {
        // $produit = Product::findOrFail($id); // Uncomment when you have Product model
        return view('admin.produits.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'categorie' => 'required|string|max:255',
            'prix' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        // $produit = Product::findOrFail($id);
        // $produit->update($request->all());

        return redirect()->route('admin.produits.index')
                        ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy($id)
    {
        // Product::findOrFail($id)->delete();

        return redirect()->route('admin.produits.index')
                        ->with('success', 'Produit supprimé avec succès.');
    }
}

// Orders Controller
class CommandesController extends Controller
{
    public function index()
    {
        $commandes = Commande::with('user')->latest()->get(); 
        return view('admin.commandes.index');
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

// Users Controller




