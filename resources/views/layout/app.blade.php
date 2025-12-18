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
    <h1 id="title">Blogywood</h1>
<nav class="menu">
    <a href="{{route('accueil')}}" class="{{ Request::routeIs('accueil') ? 'active' : '' }}">Accueil</a>
    <a href="{{route('test-vite')}}" class="{{ Request::routeIs('test-vite') ? 'active' : '' }}">Article</a>
    <a href="#">Contact</a>
</nav>
    <div class="auth-links">
    @auth
        <a href="{{route("logout")}}"
           onclick="document.getElementById('logout').submit(); return false;">Logout</a>
        <form id="logout" action="{{route("logout")}}" method="post">
            @csrf
        </form>
        <a href="{{route("personnel.show")}}">{{Auth::user()->name}}<img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAArhJREFUSEu1lUnIT2EUxn8fdoYsZPjMbEzFZ542IgtKFAoLpD4Zig1lnikUFkohU0lImRdkY4jMc8ocIkpENsJ5vs6r977+9/5t/m/dbvfe97zPeZ7znHOrqPCqqvD5lAOoB4wG+gM1QF9P6AZwG7gKnAV+5SVaBNAeOAgMLsPyCjAZeFVqXx7ADGAb0BC4BuwDHgEP/ZAeQDdgGtAP+A7MA3anIKUApgJ7gZ92LTWQTQUSSMJFduhKoAGg2P0xSArQDngANAKGAqKv1cauXcAgf74EzATe+PMQ4CLwzZmF95kiC0wHDgTWWNbLPbgauAs0S+h/BHoB7/z9OmAxcMHAhoe9MQM5RXrfB3q7RNp32LSf4AxWGHh9QHfV6YjVZqIfJonkrp4eL5dlGMwHtlhGtcDOKNvPQFMrYNtIkk7AM+AD0DLaOxvYDsz1ewYgZCrtL0dBOqS5FU+HvvD3eQDDXCLZe0rK4LVnqQLLdmEFYLFa7axXme+nA4eASdHeFsB7s+9Ls3bHFOAr0Bho5ZtCnJ5vJVLom4qrWolhWDLEW+CLy5qR6LFl1MVHw5nEMU2AhU77N3AA2JgwVcgYGynHgXte7AzAHu/MJcD6CEBOk89lyWDVTz6LZGsBhiXpZO8dxmxWKtEoa/vTXsjuwA+zoe4nvMAJqbrHp5612Kt2Gidy20hL6lwKIH/Lx8pUdl3mB8iG0vW8F09xHYARZufWXovOBrAZmGMSX7cJOyAwS0dFaDYdctTGxnjgZjSmYxaKVTOpscJeje0+wJ2wsdSwUw3WRiepcCdL6WMjZBxwLPq2wJn8fZU3ruV3SaQlfTWGNWOeWy9oggaJ1AtdfZ/m0IY0kaIfjv5eW91BOQTqXqvrNWZUv39WuV+mAsZ6b6hH5CrprB/PE3fYqSL0/wEoii/7reIAfwA4LocZGRNE4QAAAABJRU5ErkJggg=="/></a>
    @else
        <a href="{{route("login")}}">Login</a>
        <a href="{{route("register")}}">Register</a>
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
            <a href="#">Mail</a>
            <a href="#">blabla</a>
            <a href="#">blabla</a>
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
