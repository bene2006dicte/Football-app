@extends('layout.base')

@section('content')
<h1 class="admin">Détails de l'équipe</h1>
@if ($equipe->logo)
    <img src="{{ asset('storage/' . $equipe->logo) }}" alt="Logo de l'équipe" width="150">
@else
    <p>Logo : Non rempli.</p>
@endif
<b>Nom de l'equipe : </b> {{ $equipe->name}} <br>
<b>Année de création : </b> {{ $equipe->year ?  $equipe->year : 'Non rempli.'}}<br>
<b>Nombre de joueurs : </b> {{ $equipe->number ?  $equipe->number: 'Non rempli.'}}<br>
<b>Détails de l'équipe : </b> {{ $equipe->description ?  $equipe->description : 'Non rempli.'}}<br>


@endsection