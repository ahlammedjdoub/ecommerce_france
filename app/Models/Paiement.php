<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = ['commande_id', 'stripe_payment_id', 'montant', 'statut'];

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }
}
