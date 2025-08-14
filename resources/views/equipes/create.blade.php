@extends('layout.base')

@section('content')
    <h1 class="admin">Créer une équipe</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipes.store') }}" method="post"enctype="multipart/form-data">
        @csrf

        <label for="logo">Logo de l'équipe</label>

        <input type="file" id="logo" name="logo">

        <label for="name">Nom</label>
        <input type="text" placeholder="Saisir le nom de l'équipe ..." value="{{ old('name') }}" id="name"
            name="name">

        <label for="year">Année de création</label>
        <input type="number" id="year" name="year">

        <label for="number">Nombre de joueur</label>
        <input type="number" id="number" name="number" required>
        <br>
        <br>
        <br>

        <label for="description">Détails de l'équipe</label>
        <textarea name="description" id="description" cols="30" rows="5">{{ old('description') }}</textarea>


        <button type="submit">
            Soumettre
        </button>
    </form>
@endsection
