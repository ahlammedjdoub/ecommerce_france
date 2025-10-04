@extends('admin.layout')

@section('content')
<style>


    .card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px;
        border-bottom: 1px solid #e5e7eb;
    }

    .card-header h2 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1f2937;
        margin-left: 12px;
    }

    form {

        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
    }

    input[type="text"],
    textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        font-size: 0.875rem;
        transition: border-color 0.2s, box-shadow 0.2s;
        resize: none;
    }

    input[type="text"]:focus,
    textarea:focus {
        border-color: #000;
        box-shadow: 0 0 0 2px rgba(0,0,0,0.1);
        outline: none;
    }

    .error-message {
        margin-top: 4px;
        font-size: 0.875rem;
        color: #b91c1c;
    }

    .helper-text {
        margin-top: 4px;
        font-size: 0.75rem;
        color: #6b7280;
    }

    .info-box {
        padding: 16px;
        background-color: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        display: flex;
        gap: 12px;
    }

    .info-box svg {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        color: #3b82f6;
    }

    .info-box h3 {
        font-size: 0.875rem;
        font-weight: 500;
        color: #1e40af;
    }

    .info-box ul {
        margin-top: 8px;
        font-size: 0.875rem;
        color: #1d4ed8;
        list-style: disc inside;
        padding-left: 16px;
    }

    .form-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding-top: 24px;
        border-top: 1px solid #e5e7eb;
    }

    @media(min-width: 640px) {
        .form-actions {
            flex-direction: row;
            justify-content: flex-end;
        }
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 24px;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: background 0.3s;
        text-decoration: none;
    }

    .btn-cancel {
        background-color: #fff;
        color: #374151;
        border: 1px solid #d1d5db;
    }

    .btn-cancel:hover {
        background-color: #f3f4f6;
    }

    .btn-submit {
        background-color: #000;
        color: #fff;
    }

    .btn-submit:hover {
        background-color: #111827;
    }

    .btn svg {
        margin-right: 8px;
    }
</style>

<div class="container">
    <div class="card">
        <!-- Header -->
        <div class="card-header">
            <div style="display:flex; align-items:center;">
                <a href="{{ route('admin.categories.store') }}" style="color:#6b7280; text-decoration:none;">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h2>Ajouter une Catégorie</h2>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <!-- Category Name -->
            <div>
                <label for="nom">Nom de la catégorie <span style="color:#dc2626">*</span></label>
                <input type="text" id="nom" name="nom" value="{{ old('nom') }}" placeholder="Entrez le nom de la catégorie" required>
                @error('nom')
                    <p class="error-message">{{ $message }}</p>
                @enderror
                <p class="helper-text">
                    Le nom doit être unique et descriptif (ex: Électronique, Cuisine, Mode)
                </p>
            </div>

            <!-- Description -->
            <div>
                <label for="description">Description <span style="color:#dc2626">*</span></label>
                <textarea id="description" name="description" rows="4" placeholder="Décrivez cette catégorie et les types de produits qu'elle contient..." required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="error-message">{{ $message }}</p>
                @enderror
                <p class="helper-text">
                    Une description claire aide les clients à mieux comprendre cette catégorie
                </p>
            </div>

            <!-- Info Box -->
            <div class="info-box">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h3>À propos des catégories</h3>
                    <ul>
                        <li>Les catégories aident à organiser vos produits</li>
                        <li>Elles facilitent la navigation pour vos clients</li>
                        <li>Vous pouvez modifier ou supprimer une catégorie plus tard</li>
                        <li>Les produits existants seront mis à jour automatiquement</li>
                    </ul>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.categories.store') }}" class="btn btn-cancel">Annuler</a>
                <button type="submit" class="btn btn-submit">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Créer la catégorie
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-resize textarea
document.getElementById('description').addEventListener('input', function(e) {
    e.target.style.height = 'auto';
    e.target.style.height = e.target.scrollHeight + 'px';
});
</script>
@endsection
