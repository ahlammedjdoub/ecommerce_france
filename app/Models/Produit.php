<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
     protected $fillable = ['titre', 'description', 'image', 'categorie_id', 'prix', 'stock'];


    public function categorie(){
        return $this->belongsTo(Categorie::class);
    }

    public function commandes()
    {
        return $this->belongsToMany(Commande::class, "commande_produits")
         ->withPivot('quantite', 'prix_unitaire')
            ->withTimestamps();
    }


}
