@extends("layout.app")

@section('contenu')

    <form action="{{route("login")}}" method="post">
        @csrf
        <input type="email" name="email" required placeholder="Email" /><br />
        <input type="password" name="password" required placeholder="password" /><br />
        @error('email')
            <p class="mt-1 text-sm text-red-600">Le mot de passe ou l'adresse mail est incorrect</p>
        @enderror
        @error('password')
        <p class="mt-1 text-sm text-red-600">Le mot de passe ou l'adresse mail est incorrect</p>
        @enderror
        Remember me<input type="checkbox" name="remember"   /><br />
        <input type="submit" /><br />
    </form>
@endsection