@extends('admin.layout')
@section('content')

<div class="container">
    <div class="card">

        <div class="card-header">
            <div class="header-left">
                <a href="{{ route('admin.produits.store') }}" class="back-link">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h2>Ajouter un Produit</h2>
            </div>
        </div>

        <form action="{{ route('admin.produits.store') }}" method="POST" enctype="multipart/form-data" class="form">
            @csrf

            <div class="grid">
                <!-- Left column -->
                <div class="column">

                    <div class="form-group">
                        <label for="titre">Titre du produit <span class="required">*</span></label>
                        <input type="text" id="titre" name="titre" value="{{ old('titre') }}" placeholder="Entrez le titre du produit" required>
                        @error('titre')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description <span class="required">*</span></label>
                        <textarea id="description" name="description" rows="5" placeholder="Décrivez votre produit en détail..." required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="categorie_id">Catégorie <span class="required">*</span></label>
                        <select id="categorie_id" name="categorie_id" required>
                            <option value="">Sélectionnez une catégorie</option>
                            @forelse($categories ?? [] as $category)
                                <option value="{{ $category->id ?? 1 }}" {{ old('categorie_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nom }}
                                </option>
                            @empty
                                <option value="1">Cuisine</option>
                                <option value="2">Électronique</option>
                                <option value="3">Maison</option>
                                <option value="4">Jardin</option>
                                <option value="5">Sport</option>
                            @endforelse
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
                            <svg class="icon-lg" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <label class="upload-label">
                                <span>Télécharger un fichier</span>
                                <input id="image" name="image" type="file" accept="image/*">
                            </label>
                            <p>ou glisser-déposer</p>
                            <p class="note">PNG, JPG, JPEG jusqu'à 2MB</p>
                        </div>
                        @error('image')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="prix">Prix (€) <span class="required">*</span></label>
                            <input type="number" id="prix" name="prix" value="{{ old('prix') }}" step="0.01" min="0" placeholder="0.00" required>
                            @error('prix')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="stock">Stock <span class="required">*</span></label>
                            <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0" placeholder="0" required>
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
                <button type="submit" class="btn submit">
                    <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Créer le produit
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Container & card */
.container { max-width: 1100px; margin: 0 auto; padding: 1rem; }
.card { background: #fff; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); overflow: hidden; }
.card-header { border-bottom: 1px solid #ddd; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
.header-left { display: flex; align-items: center; gap: 1rem; }
.header-left h2 { font-size: 1.5rem; font-weight: 600; color: #333; }

/* Form layout */
.form { padding: 1.5rem; display: flex; flex-direction: column; gap: 1.5rem; }
.grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
.column { display: flex; flex-direction: column; gap: 1.5rem; }
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

/* Inputs */
.form-group label { display: block; margin-bottom: .5rem; font-weight: 500; color: #444; }
.form-group input, .form-group textarea, .form-group select {
    width: 100%; padding: .75rem; border: 1px solid #ccc; border-radius: 6px;
    font-size: 1rem; transition: border-color .2s, box-shadow .2s;
}
.form-group input:focus, .form-group textarea:focus, .form-group select:focus {
    border-color: #000; outline: none; box-shadow: 0 0 0 2px rgba(0,0,0,0.2);
}
textarea { resize: none; }

/* Upload */
.upload-box { border: 2px dashed #ccc; border-radius: 8px; text-align: center; padding: 1rem; }
.upload-label { display: inline-block; margin: .5rem 0; padding: .25rem .75rem; border: 1px solid #000; border-radius: 4px; cursor: pointer; background: #fff; }
.upload-label input { display: none; }
.note { font-size: .8rem; color: #666; }

/* Info */
.info-box { background: #f9f9f9; border-radius: 6px; padding: 1rem; display: flex; gap: .75rem; align-items: start; font-size: .9rem; color: #555; }

/* Buttons */
.actions { border-top: 1px solid #eee; padding: 1rem; display: flex; flex-wrap: wrap; gap: 1rem; justify-content: flex-end; }
.btn { padding: .75rem 1.25rem; border-radius: 6px; font-size: .9rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: .5rem; cursor: pointer; }
.btn.cancel { border: 1px solid #ccc; background: #fff; color: #333; }
.btn.cancel:hover { background: #f2f2f2; }
.btn.submit { background: #000; color: #fff; border: none; }
.btn.submit:hover { background: #333; }

/* SVG icons */
.icon { width: 24px; height: 24px; }
.icon-lg { width: 48px; height: 48px; margin: 0 auto; color: #888; }
.icon-sm { width: 16px; height: 16px; }

/* Helpers */
.required { color: red; }
.error { font-size: .85rem; color: red; margin-top: .25rem; }

/* Responsive */
@media (max-width: 900px) {
    .grid { grid-template-columns: 1fr; }
    .grid-2 { grid-template-columns: 1fr; }
}
</style>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.createElement('img');
            preview.src = e.target.result;
            preview.style.maxWidth = '200px';
            preview.style.marginTop = '1rem';
            preview.style.borderRadius = '6px';
            preview.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';

            const existingPreview = document.querySelector('.image-preview');
            if (existingPreview) existingPreview.remove();

            const container = document.createElement('div');
            container.className = 'image-preview';
            container.appendChild(preview);

            e.target.closest('.upload-box').appendChild(container);
        };
        reader.readAsDataURL(file);
    }
});

document.getElementById('description').addEventListener('input', function(e) {
    e.target.style.height = 'auto';
    e.target.style.height = e.target.scrollHeight + 'px';
});
</script>
@endsection
