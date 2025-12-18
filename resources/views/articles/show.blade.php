@extends("layout.app")

@section('contenu')

    <style>
        .btn-like-active { background-color: #22c55e !important; color: white !important; border-color: #16a34a !important; }
        .btn-dislike-active { background-color: #ef4444 !important; color: white !important; border-color: #dc2626 !important; }
        .btn-neutral { background-color: #f3f4f6; color: #374151; }
        .article-container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .article-image { max-width: 100%; border-radius: 8px; margin-bottom: 20px; }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: bold; }
        .alert-success { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
    </style>

    <div class="article-container">
        <div>
            <p><a href="{{ route('accueil') }}" class="text-blue-600 hover:underline">&larr; Retour à l'accueil</a></p>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                <h1 class="text-3xl font-bold my-4">{{ $article->titre }}</h1>

                @auth
                    @if(Auth::id() === $article->user_id)
                        <div style="display: flex; gap: 10px;">
                            {{-- Modifier --}}
                            <a href="{{ route('articles.edit', $article) }}"
                               style="background: #f59e0b; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                                Modifier
                            </a>

                            <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet article ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background: #ef4444; color: white; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>

            <p class="text-gray-600 mb-4">
                Publié par <a href="{{ route('utilisateur.show', $article->editeur) }}" class="font-bold underline">{{ $article->editeur->name }}</a>
                le {{ $article->created_at->format('d/m/Y') }}
            </p>
            <p class="text-sm text-gray-500">Article vu {{ $article->nb_vues }} fois</p>
        </div>

        <div>
            <img src="{{ asset('storage/' . $article->image) }}" alt="Image article" class="article-image">
        </div>

        <div class="bg-gray-100 p-4 rounded-lg mb-6">
            <p><strong>Rythme :</strong> {{ $article->rythme->nom ?? $article->rythme->texte }}</p>
            <p><strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? $article->accessibilite->texte }}</p>
            <p><strong>Conclusion :</strong> {{ $article->conclusion->nom ?? $article->conclusion->texte }}</p>
        </div>

        <div class="bg-yellow-50 p-4 border-l-4 border-yellow-400 mb-6">
            <strong>Résumé :</strong> {{ $article->resume }}
        </div>

        @if($article->media)
            <div class="mb-6">
                <p class="font-bold mb-2">Écouter l'extrait :</p>
                <audio controls class="w-full">
                    <source src="{{ $article->media }}" type="audio/mp3">
                    Votre navigateur ne supporte pas l'audio.
                </audio>
            </div>
        @endif

        <div class="prose max-w-none mb-8">
            {!! Str::markdown($article->texte) !!}
        </div>

        <div class="mb-10">
            <h3 class="text-xl font-bold mb-4">Avis des lecteurs</h3>

            @auth
                @php
                    $userVote = $article->likes()->where('user_id', auth()->id())->first();
                    $initialChoice = $userVote ? $userVote->pivot->nature : 'null';
                @endphp

                <div x-data="{
                        likes: {{ $article->likes()->where('nature', 1)->count() }},
                        dislikes: {{ $article->likes()->where('nature', 0)->count() }},
                        userChoice: {{ $initialChoice }},
                        isLoading: false
                    }" class="flex gap-4">

                    <button @click.prevent.stop="
                        if(isLoading) return;
                        isLoading = true;
                        fetch('{{ route('articles.like', $article->id) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ nature: 1 })
                        })
                        .then(res => res.json())
                        .then(data => {
                            likes = data.likesCount;
                            dislikes = data.dislikesCount;
                            userChoice = data.userChoice;
                            isLoading = false;
                        })
                        .catch(() => isLoading = false)"
                            :class="userChoice === 1 ? 'btn-like-active' : 'btn-neutral'"
                            :disabled="isLoading"
                            style="padding: 10px 20px; border-radius: 5px; cursor: pointer; display: flex; align-items: center; gap: 8px; border: 1px solid #ccc; transition: 0.3s;">
                        👍 <span>J'aime</span> (<span x-text="likes"></span>)
                    </button>

                    <button @click.prevent.stop="
                        if(isLoading) return;
                        isLoading = true;
                        fetch('{{ route('articles.like', $article->id) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ nature: 0 })
                        })
                        .then(res => res.json())
                        .then(data => {
                            likes = data.likesCount;
                            dislikes = data.dislikesCount;
                            userChoice = data.userChoice;
                            isLoading = false;
                        })
                        .catch(() => isLoading = false)"
                            :class="userChoice === 0 ? 'btn-dislike-active' : 'btn-neutral'"
                            :disabled="isLoading"
                            style="padding: 10px 20px; border-radius: 5px; cursor: pointer; display: flex; align-items: center; gap: 8px; border: 1px solid #ccc; transition: 0.3s;">
                        👎 <span>J'aime pas</span> (<span x-text="dislikes"></span>)
                    </button>
                </div>
            @endauth

            @guest
                <div class="bg-gray-100 p-4 rounded text-center">
                    <p class="mb-2"><a href="{{ route('login') }}" class="text-blue-600 underline font-bold">Connectez-vous</a> pour voter.</p>
                    <p>
                        👍 <strong>{{ $article->likes->where('pivot.nature', 1)->count() }}</strong> J'aime &nbsp;|&nbsp;
                        👎 <strong>{{ $article->likes->where('pivot.nature', 0)->count() }}</strong> J'aime pas
                    </p>
                </div>
            @endguest
        </div>

        <div class="comment-box mt-10 border-t pt-6">
            <h3 class="text-xl font-bold mb-4">Commentaires ({{ $article->avis->count() }})</h3>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @auth
                <form action="{{ route('articles.avis.store', $article) }}" method="POST" class="mb-8">
                    @csrf
                    <div class="flex flex-col gap-2">
                        <label for="contenu" class="font-bold">Ajouter un commentaire :</label>
                        <textarea
                                name="contenu"
                                id="contenu"
                                rows="3"
                                class="w-full p-2 border rounded"
                                placeholder="Partagez votre avis..."
                                required></textarea>

                        <button type="submit" class="self-start bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Envoyer
                        </button>
                    </div>
                </form>
            @endauth

            @guest
                <p class="bg-gray-50 p-4 rounded text-center mb-6">
                    Vous devez être <a href="{{ route('login') }}" class="text-blue-600 underline">connecté</a> pour laisser un commentaire.
                </p>
            @endguest

            <div class="space-y-4">
                @forelse($article->avis as $avis)
                    <div class="border-b pb-4">
                        <div class="flex justify-between items-center mb-1 text-sm text-gray-600">
                            <span class="font-bold text-gray-900">{{ $avis->user->name }}</span>
                            <span>{{ $avis->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-800">{{ $avis->contenu }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 italic">Soyez le premier à commenter cet article !</p>
                @endforelse
            </div>
        </div>

        <div class="mt-10 pt-6 border-t">
            <h3 class="text-xl font-bold mb-4">Articles Similaires :</h3>
            @if($articlesSimilaires->count() > 0)
                <ul class="list-disc pl-5">
                    @foreach($articlesSimilaires as $similaire)
                        <li class="mb-2">
                            <a href="{{ route('articles.show', $similaire ) }}" class="text-blue-600 hover:underline font-medium">
                                {{ $similaire->titre }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Pas d'autres articles similaires pour l'instant.</p>
            @endif
        </div>

    </div>
@endsection