@extends('admin.layout')

@section('content')
<div class="container">
    <div class="card">
        <!-- Header -->
        <div class="card-header">
            <div class="header-left">
                <a href="{{ route('admin.categories.index') }}" class="back-btn">←</a>
                <h2>Modifier la Catégorie</h2>
            </div>
            <div class="header-right">
                ID: {{ $category->id ?? $id ?? '1' }}
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.categories.update', $category->id ?? $id ?? 1) }}" method="POST" class="form">
            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div class="form-group">
                <label for="nom">Nom de la catégorie <span class="required">*</span></label>
                <input type="text" id="nom" name="nom"
                       value="{{ old('nom', $category->nom ?? 'Cuisine') }}"
                       placeholder="Entrez le nom de la catégorie" required>
                @error('nom')
                    <p class="error">{{ $message }}</p>
                @enderror
                <small>Le nom doit être unique et descriptif (ex: Électronique, Cuisine, Mode)</small>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">Description <span class="required">*</span></label>
                <textarea id="description" name="description" rows="4" required>{{ old('description', $category->description ?? 'Tous les ustensiles et équipements de cuisine...') }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
                <small>Une description claire aide les clients à mieux comprendre cette catégorie</small>
            </div>







            <!-- Actions -->
            <div class="actions">
                <a href="{{ route('admin.categories.index') }}" class="btn">Retour</a>
                @if(isset($category) && $category->produits_count == 0)
                <button type="submit" formaction="{{ route('admin.categories.destroy', $category->id) }}" formmethod="POST" class="btn danger" onclick="return confirm('Supprimer cette catégorie ?')">
                    Supprimer
                </button>
                @endif
                <button type="submit" class="btn primary">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<style>

/* Card */
.card { background: #fff; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); overflow: hidden; }

/* Header */
.card-header { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #ddd; }
.header-left { display: flex; align-items: center; gap: 10px; }
.header-left h2 { margin: 0; font-size: 20px; }
.back-btn { text-decoration: none; font-size: 20px; color: #444; }
.header-right { font-size: 14px; color: #666; }

/* Form */
.form { padding: 15px; display: flex; flex-direction: column; gap: 20px; }
.form-group label { font-weight: bold; margin-bottom: 5px; display: block; }
.required { color: red; }
input, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
textarea { resize: vertical; }
.error { color: red; font-size: 13px; margin-top: 4px; }
small { display: block; font-size: 12px; color: #666; margin-top: 4px; }

/* Stats */
.stats { display: flex; gap: 10px; flex-wrap: wrap; }
.stat { flex: 1; padding: 10px; border-radius: 6px; color: #fff; text-align: center; }
.stat p { margin: 0; font-size: 14px; }
.stat strong { font-size: 18px; }
.blue { background: #3b82f6; }
.green { background: #22c55e; }

/* Alert */
.alert { background: #fff8e1; border: 1px solid #ffe082; padding: 10px; border-radius: 6px; font-size: 14px; }

/* Meta */
.meta { display: flex; justify-content: space-between; font-size: 13px; color: #555; padding: 10px; background: #f9f9f9; border-radius: 6px; }

/* Actions */
.actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-end; }
.btn { padding: 8px 14px; border: 1px solid #ccc; border-radius: 6px; background: #f5f5f5; text-decoration: none; color: #333; cursor: pointer; font-size: 14px; }
.btn:hover { background: #eee; }
.btn.primary { background: black; color: white; border: none; }
.btn.primary:hover { background: #333; }
.btn.danger { background: #fff; color: red; border: 1px solid red; }
.btn.danger:hover { background: #ffe5e5; }

/* Responsive */
@media (max-width: 600px) {
    .card-header { flex-direction: column; align-items: flex-start; gap: 5px; }
    .stats { flex-direction: column; }
    .meta { flex-direction: column; gap: 5px; }
    .actions { flex-direction: column; align-items: stretch; }
    .btn { width: 100%; text-align: center; }
}
</style>
@endsection
