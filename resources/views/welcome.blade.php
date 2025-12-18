@extends("layout.app")

@section('contenu')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded shadow-sm flex items-center justify-between">
            <div class="flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @elseif(session('wrong'))
        <div class="bg-red-200 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded shadow-sm flex items-center justify-between">
            <div class="flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <p>{{ session('wrong') }}</p>
            </div>
        </div>
    @endif

    <div class="welcome-container">

        <form action="{{ route('accueil') }}" method="GET" class="filter-section mb-6">
            <label for="rythme-select" class="filter-label font-bold mr-2">Quelle Rythme Aujourd'hui ?</label>
            <select id="rythme-select" name="rythme" onchange="this.form.submit()" class="border p-2 rounded">
                <option value="" {{ request('rythme') == '' ? 'selected' : '' }}>Tous les rythmes</option>

                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" {{ request('rythme') == $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->nom ?? $rythme->texte }}
                    </option>
                @endforeach
            </select>
        </form>

        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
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