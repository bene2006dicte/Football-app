@extends('layout.base')

@section('content')
    <h1 class="admin">Liste des équipes</h1>
    <a href="{{ route('equipes.create')}}" class="index" >
       Créer une équipe 
    </a>

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    @foreach ($equipes as $equipe)
     
    <p>  
        <b>Logo :</b> {{$equipe->logo ?  $equipe->logo: 'Non rempli.'}} <br>
        <b>Nom :</b> {{ $equipe->name }} <br>
        <b>Année de création : </b> {{ $equipe->year ?  $equipe->year : 'Non rempli.'}}<br>
        <b>Nombre de joueurs : </b> {{ $equipe->number ?  $equipe->number: 'Non rempli.'}}<br>
        <b>Description :</b> {{ $equipe->description ? $equipe->description : "Non rempli" }} <br> <br>


        <a href="{{ route('equipes.show', $equipe->id)}}"class="index" >
            Détails
        </a><br> 
        <a href="{{ route('equipes.edit', $equipe->id) }}"class="index">
            Modifier
        </a>
        <form action="{{ route('equipes.destroy', $equipe->id) }}" method="post" onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette équipe ? Cette action sera irréversible !')">
         @csrf

         @method('DELETE')
         <button type="submit" class="delete">
           Supprimer 
          
         </button>
        </form>
    </p>
    @endforeach
@endsection
