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

    <div class="welcome-container">
        
        <!-- Filter Section (Top) -->
        <form action="{{ route('accueil') }}" method="GET" class="filter-section">
            <label for="rythme-select" class="filter-label">Quelle Rythme Aujourd'hui ?</label>
            <select id="rythme-select" name="rythme" onchange="this.form.submit()" class="bollywood-select">
                <option value="" {{ request('rythme') == '' ? 'selected' : '' }}>Tous les rythmes</option>
    
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}">{{ $rythme->texte  }}</option>
    
                @endforeach
            </select>
        </form>

        <!-- Article Grid (Middle) -->
        <div class="article-grid">
            @forelse ($articles as $article)
                <x-article-card :article="$article" />
            @empty
                <p>Aucun article trouvé.</p>
            @endforelse
        </div>

        <!-- New Idea Section (Bottom) -->
        <div class="new-idea-container">
            @auth
                <h2>Une Nouvelle Idée ?</h2>
                <a href="{{ route('articles.create') }}" class="bollywood-btn">Créer un article</a>
            @endauth
        </div>
        
    </div>

@endsection