@extends("layout.app")

@section('contenu')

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
    <form action="{{ route('accueil') }}" method="GET" class="mb-4">
        <label for="rythme-select">Filtrer par rythme :</label>
        <select id="rythme-select" name="rythme" onchange="this.form.submit()" class="border p-2 rounded">
            <option value="">Tous les rythmes</option>

            @foreach($rythmes as $rythme)
                <option value="{{ $rythme->id }}">{{ $rythme->texte  }}</option>
            @endforeach
        </select>
    </form>
@endsection