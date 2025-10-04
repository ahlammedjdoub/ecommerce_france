<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
     public function index()
    {
        // Fetch all products

        // session()->put('mycarts', [
        //     ['id' => 1, 'name' => 'Produit 1', 'prix' => 100, 'quantite' => 2],
        //     ['id' => 2, 'name' => 'Produit 2', 'prix' => 200, 'quantite' => 1],
        // ]);
        // dd(session()->get('mycarts'));

        $produits = Produit::all();

        return view('accueil', compact('produits'));
    }
}
