@extends("layout.app")

@section('contenu')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded shadow-sm flex items-center justify-between" role="alert">
            <div class="flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @elseif(session('wrong'))
        <div class="bg-red-200 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded shadow-sm flex items-center justify-between" role="alert">
            <div class="flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <p>{{ session('wrong') }}</p>
            </div>
        </div>
    @endif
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

    <br/>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">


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

    <div style="margin-bottom: 20px;">
        @auth
            <a href="{{ route('articles.create') }}">Crée un article</a>
        @endauth
    </div>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p>Aucun article trouvé.</p>
        @endforelse
    </div>

@endsection

