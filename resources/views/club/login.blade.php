@extends('layout.base')

@section('content')

    <div class="connexion">
        <h1 class="admin">Connexion</h1>
        @if ($message = Session::get('success'))
            <h3>{{ $message }}</h3>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('connect') }}" method="post">
            @csrf

            <label for="email"><b>E-mail</b></label><br>
            <input type="text" name="email" id="email" class="email" value="{{ old('email') }}"
                placeholder="Saisir l'e-mail ici ...">
            <br /><br />

            <label for="password"><b>Mot de passe</b></label><br>
            <input type="password" name="password" id="password" class="email" placeholder="Saisir le mot de passe ici ...">
            <br /><br />

            <button type="submit" class="connectme">
                Se connecter
            </button>

        </form>
    </div>
    
@endsection
