@extends('layout.base')

@section('content')
<h2>{{ $joueur->nom }}</h2>

@if($joueur->photo)
    <img src="{{ asset('storage/' . $joueur->photo) }}" alt="Photo de {{ $joueur->nom }}" width="150">
@endif

<ul>
    <li><strong>Poste:</strong> {{ $joueur->poste }}</li>
    <li><strong>Nationalité:</strong> {{ $joueur->nationalite }}</li>
    <li><strong>Date de naissance:</strong> {{ $joueur->date_naissance }}</li>
    <li><strong>Numéro:</strong> {{ $joueur->numero_maillot }}</li>
    <li><strong>Taille:</strong> {{ $joueur->taille }} m</li>
    <li><strong>Poids:</strong> {{ $joueur->poids }} kg</li>
    <li><strong>Pied fort:</strong> {{ $joueur->pied_fort }}</li>
</ul>

<a href="{{ route('joueurs.edit', $joueur->id) }}">Modifier</a>
<form action="{{ route('joueurs.destroy', $joueur->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>
@endsection
