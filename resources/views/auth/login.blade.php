@extends("layout.app")

@section('contenu')

<div class="auth-container">
    
    <div class="bollywood-auth-card">
        
        <p class="auth-subtitle">
            Pas de compte ? <a href="{{route("register")}}">Inscrivez-vous !</a>
        </p>

        <form action="{{route("login")}}" method="post" class="auth-form">
            @csrf
            
            <div class="input-group">
                <input type="email" name="email" required placeholder="Mail" class="input-field input-email" />
                @error('email')
                    <p class="error-msg">Le mot de passe ou l'adresse mail est incorrect</p>
                @enderror
            </div>

            <div class="input-group">
                <input type="password" name="password" required placeholder="Mot de passe" class="input-field input-password" />
                @error('password')
                    <p class="error-msg">Le mot de passe ou l'adresse mail est incorrect</p>
                @enderror
            </div>

            <div class="remember-group">
                <label>Se souvenir de moi <input type="checkbox" name="remember" /></label>
            </div>

            <input type="submit" value="Envoyer" class="btn-submit" />
        </form>

    </div>
</div>

@endsection