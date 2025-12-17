@php use App\Models\Article; @endphp
@extends("layout.app")

@section('contenu')
    @php($user = Auth::user())
    <div class="flex justify-between items-center mb-8">
        <div>
            {{-- L'avatar ne s'affiche pas --}}
            <img src="{{ $user->avatar_url }}" alt="Avatar" >
        </div>
        <div>
            <p>Nom : {{$user -> name }} </p>
        </div>
        <div>
            <p>Actif depuis le : {{$user -> created_at->format('d/m/Y') }} </p>
        </div>
        <a href="{{ route('utilisateur.edit') }}">
            Edit
        </a>
    </div>


    {{-- Mettre les cartes des articles que l'utilisateur a écrit --}}
    {{-- Mettre le nombre de personnes qu'il suit et qui le suivent --}}

@endsection
