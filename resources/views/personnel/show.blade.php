@extends("layout.app")

@section('contenu')
    <div class="flex justify-between items-center mb-8">
        <div>
            <img src="{{ $user->avatar_url }}" alt="Avatar" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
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

    <div class="mb-6">
        <h3 class="font-bold text-xl mb-4">🔔 Notifications</h3>

        <div class="bg-white rounded shadow p-4">
            @forelse($notifications as $notif)
                <div class="border-b py-2 flex justify-between items-center">
                    <p>{{ $notif->data['message'] }}</p>
                    <a href="{{ route('notifications.read', $notif->id) }}" class="text-blue-600 text-sm font-bold">
                        Allez voir la notification
                    </a>
                </div>
            @empty
                <p class="text-gray-500">Aucune nouvelle notification.</p>
            @endforelse
        </div>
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

    <div class="mt-8 p-6 bg-white rounded shadow">
        <h3 class="text-xl font-bold mb-4">🤝 Profils suggérés pour vous</h3>
        <p class="text-gray-600 mb-4">
            Basé sur les rythmes musicaux que vous aimez, ces personnes pourraient avoir des goûts similaires aux vôtres.
        </p>

        @if($usersSimilaires->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($usersSimilaires as $amiPotentiel)
                    <div class="border rounded p-4 flex items-center gap-4 hover:bg-gray-50 transition">
                        <div>
                            <p class="font-bold">{{ $amiPotentiel->name }}</p>
                            <p class="text-xs text-gray-500">
                                Membre depuis {{ $amiPotentiel->created_at->format('Y') }}
                            </p>
                            <a href="{{ route('utilisateur.show', $amiPotentiel) }}" class="text-blue-600 text-sm hover:underline">
                                Voir le profil
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 bg-yellow-50 text-yellow-800 rounded border border-yellow-200">
                <p>
                    Pas encore de suggestions !
                    Commencez par "Liker" 👍 des articles pour que nous puissions trouver des gens qui ont les mêmes goûts que vous.
                </p>
            </div>
        @endif
    </div>

@endsection
