@extends('layout.base')

@section('content')
<h1 class="admin">Modifier le joueur</h1>

<form action="{{ route('joueurs.update', $joueur->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Nom:</label>
    <input type="text" name="nom" value="{{ old('nom', $joueur->nom) }}" required>

    <label>Date de naissance:</label>
    <input type="date" name="date_naissance" value="{{ $joueur->date_naissance }}">

    <label>Nationalité:</label>
    <input type="text" name="nationalite" value="{{ $joueur->nationalite }}">

    <label>Poste:</label>
    <select name="poste" required>
        <option {{ $joueur->poste == 'Gardien' ? 'selected' : '' }}>Gardien</option>
        <option {{ $joueur->poste == 'Défenseur' ? 'selected' : '' }}>Défenseur</option>
        <option {{ $joueur->poste == 'Milieu' ? 'selected' : '' }}>Milieu</option>
        <option {{ $joueur->poste == 'Attaquant' ? 'selected' : '' }}>Attaquant</option>
    </select>

    <label>Numéro de maillot:</label>
    <input type="number" name="numero_maillot" value="{{ $joueur->numero_maillot }}">

    <label>Taille (m):</label>
    <input type="number" step="0.01" name="taille" value="{{ $joueur->taille }}">

    <label>Poids (kg):</label>
    <input type="number" step="0.1" name="poids" value="{{ $joueur->poids }}">

    <label>Pied fort:</label>
    <select name="pied_fort">
        <option {{ $joueur->pied_fort == 'Gauche' ? 'selected' : '' }}>Gauche</option>
        <option {{ $joueur->pied_fort == 'Droit' ? 'selected' : '' }}>Droit</option>
        <option {{ $joueur->pied_fort == 'Ambidextre' ? 'selected' : '' }}>Ambidextre</option>
    </select>

    <label>Photo:</label>
    <input type="file" name="photo">

    <button type="submit">Mettre à jour</button>
</form>
@endsection

