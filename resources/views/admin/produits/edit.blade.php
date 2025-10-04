@extends('admin.layout')
@section('content')

<style>
    .container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 20px;
    }

    .card-header {
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .header-left h2 {
        margin: 0;
        font-size: 20px;
        font-weight: bold;
        color: #333;
    }

    .back-link {
        display: flex;
        align-items: center;
        color: #4f46e5;
        text-decoration: none;
        font-size: 14px;
    }

    .back-link .icon {
        width: 20px;
        height: 20px;
        stroke-width: 2.5;
    }

    form.form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group label {
        font-weight: 500;
        font-size: 14px;
        color: #444;
    }

    .form-group .required {
        color: red;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        transition: border 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #4f46e5;
        outline: none;
    }

    .error {
        color: #b91c1c;
        font-size: 12px;
    }

    .upload-box {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .upload-box input {
        padding: 6px;
    }

    .note {
        font-size: 12px;
        color: #666;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .info-box {
        background: #eef2ff;
        color: #3730a3;
        padding: 12px;
        border-radius: 6px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
    }

    .info-box .icon-sm {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 15px;
    }

    .btn {
        padding: 10px 18px;
        border-radius: 6px;
        border: none;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
        text-decoration: none;
    }

    .btn.cancel {
        background: #f3f4f6;
        color: #374151;
    }
    .btn.cancel:hover {
        background: #e5e7eb;
    }

    .btn.submit {
        background: #4f46e5;
        color: #fff;
    }
    .btn.submit:hover {
        background: #3730a3;
    }
</style>

<div class="container">
    <div class="card">

        <div class="card-header">
            <div class="header-left">
                <a href="{{ route('admin.produits.index') }}" class="back-link">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h2>Modifier le Produit</h2>
            </div>
        </div>

        <form action="{{ route('admin.produits.update', $produit->id) }}" method="POST" enctype="multipart/form-data" class="form">
            @csrf
            @method('PUT')

            <div class="grid">
                <!-- Left column -->
                <div class="column">

                    <div class="form-group">
                        <label for="titre">Titre du produit <span class="required">*</span></label>
                        <input type="text" id="titre" name="titre" value="{{ old('titre', $produit->titre) }}" required>
                        @error('titre')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description <span class="required">*</span></label>
                        <textarea id="description" name="description" rows="5" required>{{ old('description', $produit->description) }}</textarea>
                        @error('description')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="categorie_id">Catégorie <span class="required">*</span></label>
                        <select id="categorie_id" name="categorie_id" required>
                            <option value="">Sélectionnez une catégorie</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('categorie_id', $produit->categorie_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right column -->
                <div class="column">
                    <div class="form-group">
                        <label for="image">Image du produit</label>
                        <div class="upload-box">
                            @if($produit->image)
                                <img src="{{ asset('storage/'.$produit->image) }}" alt="Aperçu" style="max-width:200px; border-radius:6px; margin-bottom:1rem;">
                            @endif
                            <input id="image" name="image" type="file" accept="image/*">
                            <p class="note">PNG, JPG, JPEG jusqu'à 2MB</p>
                        </div>
                        @error('image')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="prix">Prix (€) <span class="required">*</span></label>
                            <input type="number" id="prix" name="prix" step="0.01" min="0" value="{{ old('prix', $produit->prix) }}" required>
                            @error('prix')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="stock">Stock <span class="required">*</span></label>
                            <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $produit->stock) }}" required>
                            @error('stock')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="info-box">
                        <svg class="icon-sm" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <p>Le stock sera affiché aux clients. Un stock de 0 marquera le produit comme "Rupture de stock".</p>
                    </div>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('admin.produits.index') }}" class="btn cancel">Annuler</a>
                <button type="submit" class="btn submit">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

@endsection
