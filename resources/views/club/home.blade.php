@extends('layout.base')
@section('content')
    <h1 class="title">Parcourir toutes <br>les équipes</h1>
    <h3 class="parcours">Parcourez la liste de toutes les équipes du championnat de <br><span class="laliga">LaLiga</span></h3>
    <div class="equipes">
        <div class="barça">
            <img src="{{ URL::asset('image/bc.png') }}" alt="" width="250px" height="250Ppx">
            <h1>FC Barcelone</h1>
            <p>Année de création : 1899</p>
            <p>Nombre de joueurs : 26 joueurs</p>
            <br>
            <br>
            <a href="" class="détails">Détails de l'équipe</a>

        </div>
        <div class="barça">
            <img src="{{ URL::asset('image/celta.jpg') }}" alt="" width="250px" height="250Ppx" >
            <h1>Celta Vigo</h1>
            <p>Année de création : 1923</p>
            <p>Nombre de joueurs : 26 joueurs</p>
            <br>
            <br>
            <a href="" class="détails">Détails de l'équipe</a>

        </div>
        <div class="barça">
            <img src="{{ URL::asset('image/madrid.jpg') }}" alt="" width="250px" height="250Ppx">
            <h1>Real Madrid</h1>
            <p>Année de création : 1902</p>
            <p>Nombre de joueurs : 26 joueurs</p>
            <br>
            <br>
            <a href="" class="détails">Détails de l'équipe</a>

        </div>
        <div class="barça">
            <img src="{{ URL::asset('image/atletico.png') }}" alt="" width="250px" height="250Ppx">
            <h1>Atlético Madrid</h1>
            <p>Année de création : 1903</p>
            <p>Nombre de joueurs : 26 joueurs</p>
            <br>
            <br>
            <a href="" class="détails">Détails de l'équipe</a>

        </div>
        
        <div class="barça">
            <img src="{{ URL::asset('image/girona.png') }}" alt="" width="250px" height="250Ppx">
            <h1>Girona FC</h1>
            <p>Année de création : 1930</p>
            <p>Nombre de joueurs : 26 joueurs</p>
            <br>
            <br>
            <a href="" class="détails">Détails de l'équipe</a>

        </div>
        <div class="barça">
            <img src="{{ URL::asset('image/valencia.png') }}" alt="" width="250px" height="250Ppx">
            <h1>Valence CF</h1>
            <p>Année de création : 1919</p>
            <p>Nombre de joueurs : 26 joueurs</p>
            <br>
            <br>
            <a href="" class="détails">Détails de l'équipe</a>

        </div>
        <div class="barça">
            <img src="{{ URL::asset('image/leganès.jpg') }}" alt=""width="250px" height="250Ppx">
            <h1>Leganés</h1>
            <p>Année de création : 1928</p>
            <p>Nombre de joueurs : 26 joueurs</p>
            <br>
            <br>
            <a href="" class="détails">Détails de l'équipe</a>

        </div>
        <div class="barça">
            <img src="{{ URL::asset('image/getafe.jpg') }}" alt=""width="250px" height="250Ppx">
            <h1>Getafe CF</h1>
            <p>Année de création : 1983</p>
            <p>Nombre de joueurs : 26 joueurs</p>
            <br>
            <br>
            <a href="" class="détails">Détails de l'équipe</a>

        </div>

    </div>
@endsection