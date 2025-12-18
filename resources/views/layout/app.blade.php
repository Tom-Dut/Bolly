<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{isset($title) ? $title : "Page en cours"}}</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<header>
    <a href="{{route('accueil')}}"><img src="{{asset('images/logo.jpg')}}" alt="Logo" class="logo"></a>
<nav class="menu">
    <a href="{{route('accueil')}}" class="{{ Request::routeIs('accueil') ? 'active' : '' }}">Accueil</a>
    <a href="{{route('article')}}" class="{{ Request::routeIs('article') ? 'active' : '' }}">Article</a>
    <a href="{{route('apropos')}}" class="{{ Request::routeIs('apropos') ? 'active' : '' }}">A propos</a>
    <a href="{{ route('articles.create') }}" class="{{ Request::routeIs('articles.create') ? 'active' : '' }}">Créer un article</a>
</nav>
    <div class="auth-links">
    @auth
        <a href="{{route("logout")}}"
           onclick="document.getElementById('logout').submit(); return false;">Déconnexion</a>
        <form id="logout" action="{{route("logout")}}" method="post">
            @csrf
        </form>
        <a href="{{route("personnel.show")}}" style="display: flex; align-items: center; text-decoration: none;">
            {{Auth::user()->name}}
            <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="header-avatar">
        </a>
    @else
        <a href="{{route("login")}}">Connexion</a>
        <a href="{{route("register")}}">Inscription</a>
    @endauth
    </div>
</header>

<main>
    @yield("contenu")
</main>

<footer>
    <div class="footer-content">
        <div class="footer-section social">
            <h3>Nos réseaux</h3>
            <div class="icons">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook-square"></i></a>
            </div>
        </div>
        <div class="footer-section links">
            <a href="mailto:contact@bloggywood.com">Mail</a>
            <a href="{{route('apropos')}}">A propos</a>
        </div>
        <div class="footer-section legal">
             <a href="#">Mention légal</a>
        </div>
    </div>
    <div class="footer-copyright">
        <p><strong>@Blogywood</strong></p>
    </div>
</footer>
</body>
</html>
