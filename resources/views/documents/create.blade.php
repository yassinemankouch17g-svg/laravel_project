@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5>Ajouter un document</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
                    @csrf


                    <div class="mb-3">
                        <label class="form-label">Référence</label>
                        <input type="text" name="reference" class="form-control" value="{{ old('reference') }}" required>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" name="titre" class="form-control" value="{{ old('titre') }}" required>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select" required>
                            <option value="">-- Choisir --</option>
                            <option value="facture" {{ old('type') == 'facture' ? 'selected' : '' }}>Facture</option>
                            <option value="contrat" {{ old('type') == 'contrat' ? 'selected' : '' }}>Contrat</option>
                            <option value="rapport" {{ old('type') == 'rapport' ? 'selected' : '' }}>Rapport</option>
                            <option value="autre" {{ old('type') == 'autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Fichier</label>
                        <input type="file" name="fichier" class="form-control" required>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select" required>
                            <option value="en_attente" {{ old('statut') == 'en_attente' ? 'selected' : '' }}>En attente
                            </option>
                            <option value="valide" {{ old('statut') == 'valide' ? 'selected' : '' }}>Validé</option>
                            <option value="rejete" {{ old('statut') == 'rejete' ? 'selected' : '' }}>Rejeté</option>
                        </select>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Date dépôt</label>
                        <input type="date" name="date_depot" class="form-control" value="{{ old('date_depot') }}"
                            required>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Montant</label>
                        <input type="number" name="montant" class="form-control" value="{{ old('montant') }}" required>
                    </div>


                    <div class="form-check mb-3">
                        <input type="hidden" name="est_actif" value="0">
                        <input class="form-check-input" type="checkbox" name="est_actif" value="1"
                            {{ old('est_actif') ? 'checked' : '' }}>
                        <label class="form-check-label">Actif</label>
                    </div>



                    <div class="mb-3">
                        <label class="form-label">Categorie</label>
                        <select name="categorie_id" class="form-select" required>
                            <option>Choisi le categorie </option>
                            @foreach ($categories as $categorie)
                                <option value="{{ $categorie->id }}">
                                    {{ $categorie->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <button type="submit" class="btn btn-primary">
                        Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
