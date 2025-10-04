@extends('layouts.app')

@section('title', 'Connexion - France Équipements CHR')

@section('content')
<section class="hero">
    <div class="login-container">
        <h2 class="login-title">Connexion</h2>

        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" required class="form-input">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" required class="form-input">
            </div>

            <button type="submit" class="cta-button">Se connecter</button>
        </form>

        <p class="register-link">
            Pas encore de compte ? <a href="{{ route('register') }}">Inscrivez-vous</a>
        </p>
    </div>
</section>
@endsection

<style>
.hero {
    padding: 60px 0;
    background: #f8f9fa;
}

/* Container */
.login-container {
    max-width: 500px;
    margin: 0 auto;
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
}

/* Title */
.login-title {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
}

/* Error message */
.error-message {
    background: #f8d7da;
    color: #842029;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
}

/* Form */
.form-group {
    margin-bottom: 20px;
    color: #2c3e50;
}

.form-input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    color: #2c3e50;
    outline: none;
}

.form-input:focus {
    border-color: #3498db;
    box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
}

/* Button */
.cta-button {
    width: 100%;
    padding: 12px;
    background: #e74c3c;
    color: #fff;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.cta-button:hover {
    background: #c0392b;
}

/* Register link */
.register-link {
    text-align: center;
    margin-top: 20px;
}

.register-link a {
    color: #e74c3c;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}
</style>
