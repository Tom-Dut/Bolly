<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->titre }}</title>
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 800px; margin: 0 auto; line-height: 1.6; }
        .btn-like-active { background-color: #22c55e !important; color: white !important; border-color: #16a34a !important; }
        .btn-dislike-active { background-color: #ef4444 !important; color: white !important; border-color: #dc2626 !important; }
        .btn-neutral { background-color: #f3f4f6; color: #374151; border: 1px solid #d1d5db; }
        .btn-action { padding: 10px 15px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: bold; transition: all 0.2s; }
        .btn-action:hover { opacity: 0.9; transform: translateY(-1px); }
        .meta-info { background: #f9fafb; padding: 15px; border-radius: 8px; margin: 20px 0; border: 1px solid #e5e7eb; }
        .comment-section { margin-top: 40px; border-top: 2px solid #eee; padding-top: 20px; }
        img { max-width: 100%; height: auto; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <p><a href="{{ route('accueil') }}" style="color: #2563eb; text-decoration: none;">&larr; Retour à l'accueil</a></p>

    <h1 style="font-size: 2.5rem; margin-bottom: 10px;">{{ $article->titre }}</h1>
    
    <p style="color: #6b7280; font-style: italic;">
        Publié par 
        <a href="{{ route('utilisateur.show.public', $article->editeur) }}" style="color: #4b5563; font-weight: bold;">
            {{ $article->editeur->name }}
        </a>
        le {{ $article->created_at->format('d/m/Y') }}
        &bull; Vu {{ $article->nb_vues }} fois
    </p>

    @if($article->image)
        <img src="{{ asset('storage/' . $article->image) }}" alt="Image de l'article">
    @endif

    <div class="meta-info">
        <p><strong>Rythme :</strong> {{ $article->rythme->nom ?? $article->rythme->texte }}</p>
        <p><strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? $article->accessibilite->texte }}</p>
        <p><strong>Conclusion :</strong> {{ $article->conclusion->nom ?? $article->conclusion->texte }}</p>
    </div>

    <div style="background: #fffbeb; padding: 15px; border-left: 4px solid #f59e0b; margin-bottom: 20px;">
        <strong>Résumé :</strong> {{ $article->resume }}
    </div>

    @if($article->media)
        <div style="margin-bottom: 20px; background: #f3f4f6; padding: 10px; border-radius: 8px;">
            <p style="margin-bottom: 5px; font-weight: bold;">🎧 Écouter l'extrait :</p>
            <audio controls style="width: 100%;">
                <source src="{{ $article->media }}" type="audio/mp3">
                Votre navigateur ne supporte pas l'audio.
            </audio>
        </div>
    @endif

    <div style="font-size: 1.1rem; margin-bottom: 40px;">
        {!! nl2br(e($article->texte)) !!}
    </div>

    <div style="margin-bottom: 40px;">
        <h3>Avis des lecteurs</h3>

        @auth
            @php
                // On récupère le vote actuel de l'utilisateur connecté
                $userVote = $article->likes()->where('user_id', auth()->id())->first();
                $initialChoice = $userVote ? $userVote->pivot->nature : 'null';
            @endphp

            <div x-data="{
                    likes: {{ $article->likes()->where('nature', 1)->count() }},
                    dislikes: {{ $article->likes()->where('nature', 0)->count() }},
                    userChoice: {{ $initialChoice }}
                }" class="flex gap-4" style="display: flex; gap: 15px;">

                <button @click.prevent="
                    fetch('/articles/{{ $article->id }}/like', {
                        method: 'POST',
                        headers: { 
                            'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                            'Content-Type': 'application/json', 
                            'Accept': 'application/json' 
                        },
                        body: JSON.stringify({ nature: 1 })
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Erreur réseau');
                        return res.json();
                    })
                    .then(data => {
                        likes = data.likesCount;
                        dislikes = data.dislikesCount;
                        userChoice = data.userChoice;
                    })
                    .catch(error => console.error('Erreur:', error))"
                    :class="userChoice === 1 ? 'btn-like-active' : 'btn-neutral'"
                    class="btn-action">
                    👍 <span>J'aime</span> (<span x-text="likes"></span>)
                </button>

                <button @click.prevent="
                    fetch('/articles/{{ $article->id }}/like', {
                        method: 'POST',
                        headers: { 
                            'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                            'Content-Type': 'application/json', 
                            'Accept': 'application/json' 
                        },
                        body: JSON.stringify({ nature: 0 })
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Erreur réseau');
                        return res.json();
                    })
                    .then(data => {
                        likes = data.likesCount;
                        dislikes = data.dislikesCount;
                        userChoice = data.userChoice;
                    })
                    .catch(error => console.error('Erreur:', error))"
                    :class="userChoice === 0 ? 'btn-dislike-active' : 'btn-neutral'"
                    class="btn-action">
                    👎 <span>J'aime pas</span> (<span x-text="dislikes"></span>)
                </button>
            </div>
        @endauth

        @guest
            <div style="background: #f3f4f6; padding: 15px; border-radius: 8px; text-align: center;">
                <p>
                    👍 <strong>{{ $article->likes->where('pivot.nature', 1)->count() }}</strong> J'aime &nbsp;|&nbsp;
                    👎 <strong>{{ $article->likes->where('pivot.nature', 0)->count() }}</strong> J'aime pas
                </p>
                <p style="margin-top: 10px;">
                    <a href="{{ route('login') }}" style="color: #2563eb; font-weight: bold;">Connectez-vous</a> pour voter !
                </p>
            </div>
        @endguest
    </div>

    <div class="comment-section">
        <h3>Commentaires ({{ $article->avis->count() }})</h3>

        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 10px; border-radius: 6px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @auth
            <form action="{{ route('articles.avis.store', $article) }}" method="POST" style="margin-bottom: 30px;">
                @csrf
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <label for="contenu" style="font-weight: bold;">Votre avis :</label>
                    <textarea name="contenu" id="contenu" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" placeholder="Partagez votre avis..." required></textarea>
                    <button type="submit" style="align-self: flex-start; background: #2563eb; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer;">Envoyer</button>
                </div>
            </form>
        @endauth

        @guest
            <p style="background-color: #f9fafb; padding: 1rem; border-radius: 0.5rem; text-align: center;">
                Vous devez être <a href="{{ route('login') }}" style="color: blue; text-decoration: underline;">connecté</a> pour laisser un commentaire.
            </p>
        @endguest

        <div style="display: flex; flex-direction: column; gap: 15px;">
            @forelse($article->avis as $avis)
                <div style="background: #fff; border: 1px solid #e5e7eb; padding: 15px; border-radius: 8px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 0.9em; color: #6b7280;">
                        <span style="font-weight: bold; color: #1f2937;">{{ $avis->user->name }}</span>
                        <span>{{ $avis->created_at->diffForHumans() }}</span>
                    </div>
                    <p style="margin: 0; color: #374151;">{{ $avis->contenu }}</p>
                </div>
            @empty
                <p style="color: gray; font-style: italic;">Soyez le premier à donner votre avis !</p>
            @endforelse
        </div>
    </div>

    <div style="margin-top: 50px; border-top: 2px solid #eee; padding-top: 20px;">
        <h3>Articles Similaires</h3>
        @if($articlesSimilaires->count() > 0)
            <ul style="list-style: none; padding: 0;">
                @foreach($articlesSimilaires as $similaire)
                    <li style="margin-bottom: 10px;">
                        <a href="{{ route('articles.show', $similaire ) }}" style="color: #2563eb; text-decoration: none; font-weight: bold;">
                            &rarr; {{ $similaire->titre }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <p style="color: gray;">Pas d'autres articles similaires pour l'instant.</p>
        @endif
    </div>

</body>
</html>