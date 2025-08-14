@extends('layout.base')

@section('content')
    <h1 class="admin">Ajouter un joueur</h1>
    <div class="form-container">
        <form action="{{ route('joueurs.store') }}" method="POST" enctype="multipart/form-data" class="form">
            @csrf

            <label>Nom:</label><br>
            <input type="text" name="nom" value="{{ old('nom') }}" required class="input"><br>

            <label>Date de naissance:</label><br>
            <input type="date" name="date_naissance" class="input"><br>

            <label>Nationalité:</label><br>
            <input type="text" name="nationalite"class="input"><br>

            <label>Poste:</label><br>
            <select name="poste" required class="input">
                <option>Gardien</option>
                <option>Défenseur</option>
                <option>Milieu</option>
                <option>Attaquant</option>
            </select><br>

            <label>Numéro de maillot:</label><br>
            <input type="number" name="numero_maillot" class="input"><br>

            <label>Taille (m):</label><br>
            <input type="number" step="0.01" name="taille" class="input"><br>

            <label>Poids (kg):</label><br>
            <input type="number" step="0.1" name="poids" class="input"><br>

            <label>Pied fort:</label><br>
            <select name="pied_fort" class="input"><br>
                <option>Gauche</option>
                <option>Droit</option>
                <option>Ambidextre</option>
            </select><br>

            <label>Photo:</label><br>
            <input type="file" name="photo" class="input"><br>

            <div class="divsubmit">
                <button type="submit" class="enregistre">Enregistrer</button>
            </div>
        </form>
    </div>
@endsection
