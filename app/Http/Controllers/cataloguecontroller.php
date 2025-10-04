<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Models\Produit;

class cataloguecontroller extends Controller
{

    public function index(Request $request)
    {
        $categories = Categorie::all();

        $produits = Produit::when($request->categorie, function($query, $categorie_id) {
        return $query->where('categorie_id', $categorie_id);
    })->get();

    return view('catalogue', compact('produits', 'categories'));
    }
}
