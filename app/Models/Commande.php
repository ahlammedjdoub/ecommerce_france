<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
     protected $fillable = [
        'user_id',
        'total',
        'statut'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function produits()
    {
        return $this->belongsToMany(Produit::class, "commande_produits")
            ->withPivot('quantite', 'prix_unitaire')
            ->withTimestamps();
    }

     public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }
}
