@extends('layouts.app')

@section('title', 'Inscription - France Équipements CHR')

@section('content')
<section class="hero">
    <div class="register-container">
        <h2 class="register-title">Inscription</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="nom">Nom</label>
                <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required autofocus class="form-input">
                @error('nom')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input id="prenom" type="text" name="prenom" value="{{ old('prenom') }}" required class="form-input">
                @error('prenom')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-input">
                @error('email')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" required class="form-input">
                @error('password')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="form-input">
                @error('password_confirmation')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="cta-button">S'inscrire</button>
        </form>

        <p class="login-link">
            Déjà inscrit ? <a href="{{ route('login') }}">Connectez-vous</a>
        </p>
    </div>
</section>
@endsection


<style>
/* Section */
.hero {
    padding: 60px 0;
    background: #f8f9fa;
}

/* Container */
.register-container {
    max-width: 500px;
    margin: 0 auto;
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
}

/* Title */
.register-title {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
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

/* Error text */
.error-text {
    color: red;
    font-size: 13px;
    margin-top: 5px;
    display: block;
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

/* Link */
.login-link {
    text-align: center;
    margin-top: 20px;
}

.login-link a {
    color: #e74c3c;
    text-decoration: none;
}

.login-link a:hover {
    text-decoration: underline;
}

</style>
