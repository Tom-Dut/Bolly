@extends("layout.app")

@section('contenu')
    <p>
        C'est le point de départ.
    </p>

    <br/>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        @forelse ($articles->take(6) as $article)
            <x-article-card :article="$article" />
        @empty
            <p>Aucun article trouvé.</p>
        @endforelse

    </div>
    C'est le point de départ.
    <div>
        <a href="{{ route('articles.create') }}">create</a>
    </div>
@endsection