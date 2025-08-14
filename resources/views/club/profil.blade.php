@extends('layout.base')
@section('content')
    <h1 class="admin">Espace Administrateur</h1>
    <div class="profil">
        <a href="{{ route('equipes.index')}}" class="ce">Créer une équipe</a>
        <a href="{{ route('joueurs.index')}}" class="cj">Créer un joueur</a>
        <a href="" class="cm">Créer un match</a>
    </div>
@endsection
