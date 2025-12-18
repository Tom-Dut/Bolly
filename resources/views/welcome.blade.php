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

    <div class="mb-6">
        <p class="text-lg text-gray-700 mb-4">C'est le point de départ.</p>

        <form action="{{ route('accueil') }}" method="GET" class="mb-4 bg-gray-50 p-4 rounded shadow-inner">
            <label for="rythme-select" class="font-bold mr-2">Filtrer par rythme :</label>
            <select id="rythme-select" name="rythme" onchange="this.form.submit()" class="border p-2 rounded">
                <option value="" {{ request('rythme') == '' ? 'selected' : '' }}>Tous les rythmes</option>

                @foreach($rythmes as $rythme)
                    {{-- Sur MAIN, on utilise 'nom' car c'est ce qu'on a créé dans la migration --}}
                    <option value="{{ $rythme->id }}" {{ request('rythme') == $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->nom }}
                    </option>
                @endforeach
            </select>
            @if(request('rythme'))
                <a href="{{ route('accueil') }}" class="ml-4 text-red-500 text-sm hover:underline">❌ Effacer</a>
            @endif
        </form>

        {{-- Lien Création --}}
        @auth
            <div class="mb-4">
                <a href="{{ route('articles.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Créer un article
                </a>
            </div>
        @endauth
    </div>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <div class="w-full text-center py-10 bg-gray-100 rounded">
                <p class="text-gray-500">Aucun article trouvé.</p>
            </div>
        @endforelse
    </div>
@endsection