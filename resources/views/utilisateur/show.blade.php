@extends("layout.app")

@section('contenu')
    <div class="flex justify-between items-center mb-8">
        <div>
            {{-- L'avatar ne s'affiche pas --}}
            <img src="{{ $user->avatar_url }}" alt="Avatar" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
        </div>
        <div>
            <p>Nom : {{$user -> name }} </p>
        </div>
        <div>
            <p>Actif depuis le : {{$user -> created_at->format('d/m/Y') }} </p>
        </div>
        @if(auth()->id() === $user->id)
            <a href="{{ route('personnel.edit') }}">
                Edit
            </a>
        @endif
    </div>

    <div class="flex justify-between items-center mb-8">
        @foreach($articles as $article)
            <x-article-card :article="$article" />
        @endforeach
    </div>


    <div>

        <p>Suivis : {{ $user->suivis_count }}</p>

        <p>Suiveurs : {{ $user->suiveurs_count }}</p>
    </div>

    @auth
        @if(auth()->id() !== $user->id)
            <form action="{{ route('utilisateur.follow', $user) }}" method="POST" class="mt-4">
                @csrf
                <button type="submit">
                    {{ auth()->user()->suivis()->where('suivi_id', $user->id)->exists() ? 'Ne plus suivre' : 'Suivre' }}
                </button>
            </form>
        @endif
    @endauth

@endsection
