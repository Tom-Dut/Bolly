@extends("layout.app")

@section('contenu')
    <p>
        C'est le point de départ.
    </p>
    <br/>
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        @forelse ($articles->take(6) as $article)
            <div class="article" style="width: 300px; margin-bottom: 20px;">
                <h3>{{ $article->titre }}</h3>
                <img src="{{ asset($article->image) }}"
                     alt="{{ $article->titre }}"
                     style="max-width: 100%; height: auto; border-radius: 5px;">
            </div>
        @empty
            <p>Aucun article trouvé.</p>
        @endforelse
    </div>
@endsection