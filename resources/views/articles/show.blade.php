<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->titre }}</title>
</head>
    <body>

        <div>
            <div>
                <div>
                    <p> <a href="/">Retour à l'accueil</a></p>
                    <h1>{{ $article->titre }}</h1>
                    <p>
                        Publié par <a href="{{ route('utilisateur.show', $article->editeur) }}"><span>{{ $article->editeur->name }}</span></a>
                        le {{ $article->created_at->format('d/m/Y') }}
                    </p>

                    <p>
                        Article vu {{ $article->nb_vues }} fois
                    </p>

                </div>

                <div>
                    <img src="{{ asset($article->image) }}" alt="Image article">
                </div>

                <div>
                    <span>Rythme : {{ $article->rythme->texte }}</span> <br />
                    <span>Accessibilité : {{ $article->accessibilite->texte }}</span> <br>
                    <span>Conclusion : {{ $article->conclusion->texte }}</span>
                </div>

                <p> Petit résumé : {{ $article->resume }}</p>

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
                    <p>{!!  $article->texte !!}</p>
                </div>

                <div>
                    <h3>Likes :</h3>
                    <p>{{ $article->likes->where('pivot.nature',1)->count() }} personnes aiment cet article.</p>
                    <p>{{ $article->likes->where('pivot.nature',0)->count() }} personnes n'aiment pas cet article.</p>




                </div>

                <div>
                    <h3>Commentaires ({{ $article->avis->count() }})</h3>

                    @forelse($article->avis as $avis)
                        <div>
                            <div>
                                <span>{{ $avis->user->name }}</span>
                                <span>{{ $avis->created_at->diffForHumans() }}</span>
                            </div>
                            <p>{{ $avis->contenu }}</p>
                        </div>
                    @empty
                        <p>Soyez le premier à commenter cet article !</p>
                    @endforelse
                </div>

            </div>
        </div>

    <div>
        <h3>Articles Similaires :</h3>

        @if($articlesSimilaires->count() > 0)
            <ul>
                @foreach($articlesSimilaires as $similaire)
                    <li>
                        <a href="{{ route('articles.show', $similaire )  }}" style="color: blue;">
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