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
        .btn-action { padding: 10px 15px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: bold; }
    </style>
</head>
<body>

    <p><a href="{{ route('accueil') }}">&larr; Retour à l'accueil</a></p>

    <h1>{{ $article->titre }}</h1>
    
    @if($article->image)
        <img src="{{ asset('storage/' . $article->image) }}" alt="Image" style="max-width:100%; border-radius:8px;">
    @endif

    <div style="background:#f9fafb; padding:15px; margin:20px 0;">
        <p><strong>Rythme :</strong> {{ $article->rythme->nom ?? $article->rythme->texte }}</p>
        <p><strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? $article->accessibilite->texte }}</p>
        <p><strong>Conclusion :</strong> {{ $article->conclusion->nom ?? $article->conclusion->texte }}</p>
    </div>

    <div>{!! nl2br(e($article->texte)) !!}</div>

    <div style="margin: 40px 0;">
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
                }" class="flex gap-4" style="display: flex; gap: 15px;">

                <button @click.prevent="
                    fetch('/articles/{{ $article->id }}/like', {
                        method: 'POST',
                        headers: { 
                            'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ nature: 1 })
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Erreur HTTP ' + res.status);
                        return res.json();
                    })
                    .then(data => {
                        likes = data.likesCount;
                        dislikes = data.dislikesCount;
                        userChoice = data.userChoice;
                    })
                    .catch(error => alert('Erreur : ' + error))"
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
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ nature: 0 })
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Erreur HTTP ' + res.status);
                        return res.json();
                    })
                    .then(data => {
                        likes = data.likesCount;
                        dislikes = data.dislikesCount;
                        userChoice = data.userChoice;
                    })
                    .catch(error => alert('Erreur : ' + error))"
                    :class="userChoice === 0 ? 'btn-dislike-active' : 'btn-neutral'"
                    class="btn-action">
                    👎 <span>J'aime pas</span> (<span x-text="dislikes"></span>)
                </button>
            </div>
        @endauth

        @guest
            <p><a href="{{ route('login') }}">Connectez-vous</a> pour voter.</p>
        @endguest
    </div>

</body>
</html>