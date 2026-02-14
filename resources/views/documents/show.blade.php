@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card shadow-sm">
            @if ($document->fichier)
                <img src="{{ asset('storage/' . $document->fichier) }}" class="card-img-top" alt="Fichier"
                    style="height:300px; object-fit:cover;">
            @endif
            <div class="card-body">
                <h3 class="card-title">{{ $document->titre }}</h3>
                <p><strong>Référence:</strong> {{ $document->reference }}</p>
                <p><strong>Description:</strong> {{ $document->description }}</p>
                <p><strong>Type:</strong> {{ ucfirst($document->type) }}</p>
                <p><strong>Statut:</strong> {{ ucfirst($document->statut) }}</p>
                <p><strong>Date de dépôt:</strong> {{ $document->date_depot }}</p>
                <p><strong>Montant:</strong> {{ number_format($document->montant, 2, ',', ' ') }} DH</p>
                <p><strong>Actif:</strong> {{ $document->est_actif ? 'Oui' : 'Non' }}</p>

                <p><strong>description de categorie:</strong> {{ $document->categorie->description }}</p>
                @if ($historiques->isEmpty())
                    <p>Aucune action enregistrée.</p>
                @else
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($document->historiques as $historique)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $historique->action }}</td>
                                    <td>{{ $historique->date_action }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>

            <div class="card-footer">
                <a href="{{ route('documents.index') }}" class="btn btn-secondary">Retour</a>
                <a href="{{ route('documents.edit', $document) }}" class="btn btn-warning">Modifier</a>
            </div>
        </div>
    </div>
@endsection
