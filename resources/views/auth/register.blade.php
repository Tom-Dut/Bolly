@extends("layout.app")

@section('contenu')
<form action="{{route("register")}}" method="post">
    @csrf
    <input type="text" name="name" required placeholder="Name" /><br />
    @error('name')
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    <input type="email" name="email" required placeholder="Email" /><br />
    @error('email')
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    <input type="password" name="password" required placeholder="password" /><br />
    @error('password')
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    <input type="password" name="password_confirmation" required placeholder="password confirmation" /><br />
    <input type="submit" /><br />
</form>
Déjà un compte ? <a href="{{route("login")}}">Connectez vous</a>

@endsection
