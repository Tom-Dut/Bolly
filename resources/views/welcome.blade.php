@extends("layout.app")

@section('contenu')

    <form action="{{ route('accueil') }}" method="GET" class="mb-4">
        <label for="rythme-select">Filtrer par rythme :</label>
        <select id="rythme-select" name="rythme" onchange="this.form.submit()" class="border p-2 rounded">
            <option value="">Tous les rythmes</option>

            @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}">{{ $rythme->texte  }}</option>
            @endforeach
        </select>
    </form>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('articles.create') }}">Créer un article</a>
    </div>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p>Aucun article trouvé.</p>
        @endforelse
    </div>

@endsection

