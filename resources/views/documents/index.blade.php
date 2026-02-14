@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <a href="{{ route('documents.create') }}" class="btn btn-success mb-3">
            Ajouter un document
        </a>

        <div class="row">
            @forelse ($documents as $document)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if ($document->fichier)
                            <img src="{{ asset('storage/' . $document->fichier) }}" class="card-img-top" alt="Fichier"
                                style="height:200px; object-fit:cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $document->titre }}</h5>
                            <p class="card-text">{{ $document->description }}</p>
                            <p class="card-text"><strong>Status:</strong> {{ $document->est_actif ? 'Actif' : 'Non actif' }}
                            </p>
                            <p class="card-text"><strong>Nom categorie:</strong>{{ $document->categorie->nom }} </p>
                            <a href="{{ route('documents.show', $document) }}" class="btn btn-primary btn-sm">Détails</a>
                            <a href="{{ route('documents.edit', $document) }}" class="btn btn-warning btn-sm">Modifier</a>
                        </div>
                        <div class="card-footer">
                            <form onsubmit="return confirm('Voulez-vous vraiment supprimer ce document ?');"
                                action="{{ route('documents.destroy', $document) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <h4 class="text-center">Aucun document disponible</h4>
                </div>
            @endforelse
        </div>
    </div>
@endsection
