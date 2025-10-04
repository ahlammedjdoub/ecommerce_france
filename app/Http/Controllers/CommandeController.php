<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{

    public function list()
    {
        $commandes = Commande::with('produits')->where('user_id', Auth::id())->get();

        return view('commandes.list', compact('commandes'));
    }

    public function index()
    {
        $commandes = Commande::where( 'user_id',  Auth::id())->get();
        return view('commandes.index', compact('commandes'));
    }

    public function store(Request $request)
    {
        $panier = session()->get('panier', []);
        if (empty($panier)) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide');
        }

        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        $commande = Commande::create([
            'user_id' => Auth::id(),
            'total'   => $total,
            'statut'  => 'en attente',
        ]);

        foreach ($panier as $id => $item) {
            $commande->produits()->attach($id, [
                // 'titre'         => $item['titre'],
                'quantite'      => $item['quantite'],
                'prix_unitaire' => $item['prix'],
            ]);
        }

        session()->forget('panier');

        return redirect()->route('commandes.index')->with('success', 'Commande passée avec succès');
    }

    public function listCommandes()
    {
        $commandes  = Commande::with('produits')->where('user_id', Auth::id())->get();
        return view('commandes.list', compact('commandes'));
    }

}
