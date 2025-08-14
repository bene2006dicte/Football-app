@extends('layout.base')

@section('content')
<h1 class="admin">Liste des joueurs</h1>

<a href="{{ route('joueurs.create') }}">➕ Ajouter un joueur</a>

<table>
    <thead>
        <tr>
            <th>Nom</th><br>
            <th>Poste</th><br>
            <th>Numéro</th><br>
            <th>Actions</th><br>
        </tr>
    </thead>
    <tbody>
        @foreach($joueurs as $joueur)
        <tr>
            <td>{{ $joueur->nom }}</td>
            <td>{{ $joueur->poste }}</td>
            <td>{{ $joueur->numero_maillot }}</td>
            <td>
                <a href="{{ route('joueurs.show', $joueur->id) }}">👁️</a>
                <a href="{{ route('joueurs.edit', $joueur->id) }}">✏️</a>
                <form action="{{ route('joueurs.destroy', $joueur->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

