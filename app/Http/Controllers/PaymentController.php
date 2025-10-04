<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Paiement;

class PaymentController extends Controller
{
    
    public function checkout($commandeId)
    {
        $commande = Commande::findOrFail($commandeId);
        return view('payments.mock', compact('commande'));
    }

     public function pay(Request $request, $commandeId)
    {
        $commande = Commande::findOrFail($commandeId);

        
        Paiement::create([
            'commande_id' => $commande->id,
            'montant'     => $commande->total,
            'statut'      => 'payee',
        ]);

      
        $commande->update(['statut' => 'payee']);

        return redirect()->route('payments.success', $commande->id);
    }

    public function success($commandeId)
    {
        $commande = Commande::findOrFail($commandeId);
        return view('payments.success', compact('commande'));
    }

    public function cancel($commandeId)
    {
        $commande = Commande::findOrFail($commandeId);
        $commande->update(['statut' => 'annulee']);

        return view('payments.cancel', compact('commande'));
    }
}
