@extends("layout.app")

@section('contenu')
    @if(session('success'))
        <div class="bollywood-alert alert-success">
            <div class="alert-content">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @elseif(session('wrong'))
        <div class="bollywood-alert alert-error">
            <div class="alert-content">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <p>{{ session('wrong') }}</p>
            </div>
        </div>
    @endif

    <div class="welcome-container">

        <form action="{{ route('accueil') }}" method="GET" class="filter-section mb-6">
            <label for="rythme-select" class="filter-label font-bold mr-2">Quel rythme aujourd'hui ?</label>
            <select id="rythme-select" name="rythme" onchange="this.form.submit()" class="bollywood-select">
                <option value="" {{ request('rythme') == '' ? 'selected' : '' }}>Tous les rythmes</option>


                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" {{ request('rythme') == $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->nom ?? $rythme->texte }}
                    </option>
                @endforeach
            </select>
        </form>

        <div class="article-grid">
            @forelse ($articles as $article)
                <x-article-card :article="$article" />
            @empty
                <p>Aucun article trouvé.</p>
            @endforelse
        </div>

        <!-- New Idea Section (Bottom) -->
        @auth
            <div class="new-idea-container">

                    <h2>Une Nouvelle Idée ?</h2>
                    <a href="{{ route('articles.create') }}" class="bollywood-btn">Créer un article</a>

            </div>
        @endauth

    </div>

    </div>
@endsection