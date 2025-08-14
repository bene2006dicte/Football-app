<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FOOTBALL-APP</title>
    <link rel="stylesheet" href="{{ URL::asset('css/style.css') }}">
</head>

<body>
    <nav>
        <div class="nav">
            <div class="default">
                <a href="{{ route('home') }}"><img src="{{ URL::asset('image/Liga.jpg') }}" alt="logo"
                        width="100px" height="100px"></a>
                <a href="{{ route('home') }}">
                    <p><span class="design">LaLiga</span></p>
                </a>
            </div>
            <div class="liste">
                <a href="" class="matchs">Liste des matchs</a>
                @auth
                 <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="connect">Déconnexion</button>
        </form>
                    @else
                <a href="{{ route('login') }}" class="connect">Se connecter</a>
                @endauth
                
            </div>
        </div>
    </nav>
    <div class="top-right">
    </div>
</div>


    @yield('content')
</body>

</html>
