@extends('layouts.app')

@section('title', 'Paiement Commande #'.$commande->id)

@section('content')
<style>
    .pay-container {
        max-width: 1000px;
        margin: 30px auto;
    }

    .pay-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        align-items: start;
    }
    @media (max-width: 850px) {
        .pay-grid { grid-template-columns: 1fr; }
    }

    /* Card preview */
    .card-preview {
        background: linear-gradient(135deg, #18306c 0%, #25408f 100%);
        color: #fff;
        border-radius: 16px;
        padding: 24px;
        height: 250px;
        box-shadow: 0 10px 25px rgba(24,48,108,0.25);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .chip {
        width: 50px; height: 35px;
        border-radius: 6px;
        background: linear-gradient(#f8e08a,#d4a323);
    }
    .brand-badge {
        font-weight: 700;
        background: rgba(255,255,255,0.2);
        padding: 6px 12px;
        border-radius: 8px;
    }
    .number {
        font-size: 22px; letter-spacing: 3px; font-weight: 600;
    }
    .row { display: flex; justify-content: space-between; }

    /* Form */
    .pay-form {
        background: #fff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .pay-form h2 {
        margin: 0 0 10px 0;
        color: #18306c;
        font-weight: 800;
    }
    .pay-form p { color: #6b7280; font-size: 14px; margin-bottom: 20px; }

    label { display: block; font-size: 14px; font-weight: 600; margin: 12px 0 6px; }
    input {
        width: 100%;
        padding: 12px;
        border: 1px solid #dbe2f0;
        border-radius: 8px;
        font-size: 15px;
        transition: 0.2s;
    }
    input:focus { border-color: #18306c; outline: none; box-shadow: 0 0 0 3px rgba(24,48,108,0.2); }

    .flex { display: flex; gap: 12px; }
    .col { flex: 1; }

    .btn-pay {
        width: 100%;
        background: #18306c;
        color: #fff;
        border: none;
        padding: 14px;
        border-radius: 10px;
        font-weight: 600;
        margin-top: 20px;
        transition: background 0.3s;
    }
    .btn-pay:hover { background: #0f1d3c; cursor: pointer; }

    .hint {
        margin-top: 12px;
        text-align: center;
        font-size: 13px;
        color: #6b7280;
    }
</style>

<div class="pay-container">
    <div class="pay-grid">
        <!-- Card preview -->
        <div class="card-preview">
            <div class="row">
                <div class="chip"></div>
                <div class="brand-badge" id="brandPreview">VISA</div>
            </div>
            <div class="number" id="numberPreview">•••• •••• •••• ••••</div>
            <div class="row">
                <div>
                    <small>Cardholder</small>
                    <div id="namePreview" style="font-weight:700">FULL NAME</div>
                </div>
                <div style="text-align:right">
                    <small>Expiry</small>
                    <div id="expPreview" style="font-weight:700">MM/YY</div>
                </div>
            </div>
        </div>

        <!-- Payment form -->
        <div class="pay-form">
            <h2>Paiement — Commande #{{ $commande->id }}</h2>
            <p>Total: <strong>{{ number_format($commande->total,2) }} €</strong></p>

            <form id="payForm" method="POST" action="{{ route('payments.pay', $commande->id) }}">
                @csrf

                <label for="card_number">Card number</label>
                <input id="card_number" name="card_number" type="tel" placeholder="4242 4242 4242 4242" required>

                <label for="card_name">Full name</label>
                <input id="card_name" name="card_name" type="text" placeholder="John Doe" required>

                <div class="flex">
                    <div class="col">
                        <label for="exp">Expiry (MM/YY)</label>
                        <input id="exp" name="exp" type="text" maxlength="5" placeholder="MM/YY" required>
                    </div>
                    <div class="col">
                        <label for="cvc">CVC</label>
                        <input id="cvc" name="cvc" type="text" maxlength="4" placeholder="123" required>
                    </div>
                </div>

                <button type="submit" class="btn-pay">
                    <i class="fas fa-credit-card"></i> Payer maintenant
                </button>

                <div class="hint">
                    Utilisez une carte test (ex: <code>4242 4242 4242 4242</code>).
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const cardInput = document.getElementById('card_number');
    const nameInput = document.getElementById('card_name');
    const expInput = document.getElementById('exp');

    const numberPreview = document.getElementById('numberPreview');
    const namePreview = document.getElementById('namePreview');
    const expPreview = document.getElementById('expPreview');
    const brandPreview = document.getElementById('brandPreview');

    function formatCardNumber(value){
        return value.replace(/\D/g, '').replace(/(.{4})/g, '$1 ').trim();
    }
    function detectBrand(num){
        const n = num.replace(/\s+/g,'');
        if(/^4/.test(n)) return 'VISA';
        if(/^5[1-5]/.test(n)) return 'MASTERCARD';
        if(/^3[47]/.test(n)) return 'AMEX';
        return 'CARD';
    }

    cardInput.addEventListener('input', (e) => {
        const formatted = formatCardNumber(e.target.value);
        e.target.value = formatted;
        numberPreview.textContent = formatted || '•••• •••• •••• ••••';
        brandPreview.textContent = detectBrand(formatted);
    });

    nameInput.addEventListener('input', (e) => {
        namePreview.textContent = e.target.value.toUpperCase() || 'FULL NAME';
    });

    expInput.addEventListener('input', (e) => {
        let v = e.target.value.replace(/\D/g,'').slice(0,4);
        if(v.length >= 3) v = v.slice(0,2)+'/'+v.slice(2);
        e.target.value = v;
        expPreview.textContent = v || 'MM/YY';
    });
</script>
@endsection
