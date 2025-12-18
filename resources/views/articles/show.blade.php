@extends("layout.app")

@section('contenu')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->titre }}</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .btn-like-active { background-color: #22c55e !important; color: white !important; border-color: #16a34a !important; }
        .btn-dislike-active { background-color: #ef4444 !important; color: white !important; border-color: #dc2626 !important; }
        .btn-neutral { background-color: #f3f4f6; color: #374151; }
    </style>
</head>
<body>

<div>
    <div>
        <div>
            <p><a href="/">Retour à l'accueil</a></p>
            <h1>{{ $article->titre }}</h1>
            <p>
                Publié par <a href="{{ route('utilisateur.show', $article->editeur) }}"><span>{{ $article->editeur->name }}</span></a>
                le {{ $article->created_at->format('d/m/Y') }}
            </p>

            <p>Article vu {{ $article->nb_vues }} fois</p>
        </div>

        <div>
            <img src="{{ asset($article->image) }}" alt="Image article">
        </div>

        <div>
            <span>Rythme : {{ $article->rythme->texte }}</span> <br />
            <span>Accessibilité : {{ $article->accessibilite->texte }}</span> <br>
            <span>Conclusion : {{ $article->conclusion->texte }}</span>
        </div>

        <p>Petit résumé : {{ $article->resume }}</p>

        @if($article->media)
            <div>
                <p>Écouter l'extrait :</p>
                <audio controls>
                    <source src="{{ $article->media }}" type="audio/mp3">
                    Votre navigateur ne supporte pas l'audio.
                </audio>
            </div>
        @endif

        <div>
            {!! Str::markdown($article->texte) !!}
        </div>

        <div>
            <h3>Avis des lecteurs</h3>

            @auth
                @php
                    $userVote = $article->likes()->where('user_id', auth()->id())->first();
                    $initialChoice = $userVote ? $userVote->pivot->nature : 'null';
                @endphp

                <div x-data="{
                        likes: {{ $article->likes()->where('nature', 1)->count() }},
                        dislikes: {{ $article->likes()->where('nature', 0)->count() }},
                        userChoice: {{ $initialChoice }}
                    }" class="flex gap-4">

                    <button @click.prevent="
                        fetch('{{ route('articles.like', $article->id) }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ nature: 1 })
                        })
                        .then(res => res.json())
                        .then(data => {
                        likes = data.likesCount;
                        dislikes = data.dislikesCount;
                        userChoice = data.userChoice;
                        })"
                            :class="userChoice === 1 ? 'btn-like-active' : 'btn-neutral'"
                            style="padding: 10px; border-radius: 5px; cursor: pointer; display: flex; align-items: center; gap: 5px; border: 1px solid #ccc; transition: 0.3s;">
                        👍 <span>J'aime</span> (<span x-text="likes"></span>)
                    </button>


                    <button @click.prevent="
                        fetch('{{ route('articles.like', $article->id) }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({ nature: 0 })
                        })
                        .then(res => res.json())
                        .then(data => {
                            likes = data.likesCount;
                            dislikes = data.dislikesCount;
                            userChoice = data.userChoice;
                        })"
                            :class="userChoice === 0 ? 'btn-dislike-active' : 'btn-neutral'"
                            style="padding: 10px; border-radius: 5px; cursor: pointer; display: flex; align-items: center; gap: 5px; border: 1px solid #ccc; transition: 0.3s;">
                        👎 <span>J'aime pas</span> (<span x-text="dislikes"></span>)
                    </button>
                </div>
            @endauth

            @guest
                <p><a href="{{ route('login') }}">Connectez-vous</a> pour voter.</p>

                <div>
                    <p>
                        <strong>{{ $article->likes->where('pivot.nature', 1)->count() }}</strong> personnes aiment cet article.
                    </p>

                    <p>
                        <strong>{{ $article->likes->where('pivot.nature', 0)->count() }}</strong> personnes n'aiment pas cet article.
                    </p>
                </div>
            @endguest
        </div>


        <div class="comment-box">
            <h3>Commentaires ({{ $article->avis->count() }})</h3>

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @auth
                <form action="{{ route('articles.avis.store', $article) }}" method="POST" style="margin-bottom: 2rem;">
                    @csrf
                    <div>
                        <label for="contenu" style="font-weight: bold;">Ajouter un commentaire :</label>
                        <textarea
                                name="contenu"
                                id="contenu"
                                rows="3"
                                class="form-control"
                                placeholder="Partagez votre avis..."
                                required></textarea>

                        <button type="submit" class="btn-submit">
                            Envoyer
                        </button>
                    </div>
                </form>
            @endauth

            @guest
                <p style="background-color: #f9fafb; padding: 1rem; border-radius: 0.5rem; text-align: center;">
                    Vous devez être <a href="{{ route('login') }}" style="color: blue; text-decoration: underline;">connecté</a> pour laisser un commentaire.
                </p>
            @endguest

            <div style="margin-top: 1rem;">
                @forelse($article->avis as $avis)
                    <div style="border-bottom: 1px solid #e5e7eb; padding: 1rem 0;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="font-weight: bold;">{{ $avis->user->name }} / Publié il y a : {{ $avis->created_at->diffForHumans() }}</span>
                        </div>
                        <p style="margin: 0;">{{ $avis->contenu }}</p>
                    </div>
                @empty
                    <p style="font-style: italic; color: gray;">Soyez le premier à commenter cet article !</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

<div>
    <h3>Articles Similaires :</h3>

    @if($articlesSimilaires->count() > 0)
        <ul>
            @foreach($articlesSimilaires as $similaire)
                <li>
                    <a href="{{ route('articles.show', $similaire ) }}">
                        {{ $similaire->titre }}
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p>Pas d'autres articles similaires pour l'instant.</p>
    @endif
</div>

</body>
</html>
@endsection
