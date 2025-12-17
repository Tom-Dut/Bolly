@extends("layout.app")

@section('contenu')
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
        <a href="{{ route('personnel.edit') }}">
            Edit
        </a>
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

    <div>
        <h3>Utilisateurs suivis :</h3>
        @if($user->suivis->count() > 0)
            <ul>
                @foreach($user->suivis as $suivi)
                    <li>
                        <a href="{{ route('utilisateur.show', $suivi) }}">{{ $suivi->name }}</a>
                    </li>
                @endforeach
            </ul>
        @else
            <p>Aucun utilisateur suivi.</p>
        @endif
    </div>

@endsection
