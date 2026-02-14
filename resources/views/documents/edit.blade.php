@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5>Modifier le document</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Référence</label>
                        <input type="text" name="reference" class="form-control"
                            value="{{ old('reference', $document->reference) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" name="titre" class="form-control"
                            value="{{ old('titre', $document->titre) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required>{{ old('description', $document->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select" required>
                            <option value="">-- Choisir --</option>
                            <option value="facture" {{ old('type', $document->type) == 'facture' ? 'selected' : '' }}>
                                Facture</option>
                            <option value="contrat" {{ old('type', $document->type) == 'contrat' ? 'selected' : '' }}>
                                Contrat</option>
                            <option value="rapport" {{ old('type', $document->type) == 'rapport' ? 'selected' : '' }}>
                                Rapport</option>
                            <option value="autre" {{ old('type', $document->type) == 'autre' ? 'selected' : '' }}>Autre
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fichier</label>
                        @if ($document->fichier)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $document->fichier) }}" target="_blank">Voir le fichier
                                    actuel</a>
                            </div>
                        @endif
                        <input type="file" name="fichier" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select" required>
                            <option value="en_attente"
                                {{ old('statut', $document->statut) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="valide" {{ old('statut', $document->statut) == 'valide' ? 'selected' : '' }}>
                                Validé</option>
                            <option value="rejete" {{ old('statut', $document->statut) == 'rejete' ? 'selected' : '' }}>
                                Rejeté</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date dépôt</label>
                        <input type="date" name="date_depot" class="form-control"
                            value="{{ old('date_depot', $document->date_depot) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Montant</label>
                        <input type="number" name="montant" class="form-control"
                            value="{{ old('montant', $document->montant) }}" step="0.01" required>
                    </div>

                    <div class="form-check mb-3">
                        <input type="hidden" name="est_actif" value="0">
                        <input class="form-check-input" type="checkbox" name="est_actif" value="1"
                            {{ old('est_actif', $document->est_actif) ? 'checked' : '' }}>
                        <label class="form-check-label">Actif</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
@endsection
