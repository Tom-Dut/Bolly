@extends("layout.app")

@section('contenu')

<div class="auth-container">
    <div class="bollywood-auth-card">
        
        <p class="auth-subtitle">
            Déjà un compte? <a href="{{route("login")}}">Connectez-vous!</a>
        </p>

        <form action="{{route("register")}}" method="post">
            @csrf
            
            <div class="input-group">
                <input type="text" name="name" required placeholder="Nom" class="input-field input-green" />
                @error('name')
                <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="input-group">
                <input type="email" name="email" required placeholder="Mail" class="input-field input-blue" />
                @error('email')
                <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="input-group">
                <input type="password" name="password" required placeholder="Mot de passe" class="input-field input-green" />
                @error('password')
                <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="input-group">
                <input type="password" name="password_confirmation" required placeholder="Confirmer le mot de passe" class="input-field input-blue" />
            </div>

            <input type="submit" value="Envoyer" class="btn-submit" />
        </form>
        
    </div>
</div>

@endsection
