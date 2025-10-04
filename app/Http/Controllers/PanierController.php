<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class PanierController extends Controller
{
    public function index()
    {

        return view('panier.index');
    }

    public function ajouter($id)
    {
        $produit = Produit::findOrFail($id);
        $panier = session()->get('panier', []);

        if (isset($panier[$id])) {
            $panier[$id]['quantite']++;
        } else {
            $panier[$id] = [
                "titre" => $produit->titre,
                "prix" => $produit->prix,
                "quantite" => 1
            ];

        }

        session()->put('panier', $panier);

        return redirect()->route("panier.index")->with('success', 'Produit ajouté au panier');
    }

    public function update(Request $request, $id)
    {
        $panier = session()->get('panier', []);
        if (isset($panier[$id])) {
            $panier[$id]['quantite'] = $request->quantite;
            session()->put('panier', $panier);
        }
        return redirect()->route('panier.index')->with('success', 'Quantité mise à jour');
    }

    public function supprimer($id)
    {
        $panier = session()->get('panier', []);
        if (isset($panier[$id])) {
            unset($panier[$id]);
            session()->put('panier', $panier);
        }
        return redirect()->route('panier.index')->with('success', 'Produit supprimé du panier');
    }
}
