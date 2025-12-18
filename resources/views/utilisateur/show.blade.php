@extends("layout.app")

@section('contenu')
    <div class="profile-container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar-container">
                <img src="{{ Str::startsWith($user->avatar_url, 'http') ? $user->avatar_url : asset('storage/'.$user->avatar_url) }}" 
                     alt="Avatar de {{ $user->name }}" 
                     class="profile-avatar"
                     onerror="this.src='{{ asset('images/no-profile-picture.png') }}'"> <!-- Fallback if needed, or use default from backend -->
            </div>
            
            <div class="profile-name">{{ $user->name }}</div>
            <div class="profile-date">Actif depuis le : {{ $user->created_at->format('d/m/Y') }}</div>

            @auth
                @if(auth()->id() === $user->id)
                    <a href="{{ route('personnel.edit') }}" class="btn-submit-compact" style="text-decoration: none; font-size: 0.9rem; padding: 5px 15px;">
                        Modifier mon profil
                    </a>
                @else
                    <form action="{{ route('utilisateur.follow', $user) }}" method="POST" style="display:inline-block; margin-top: 15px;">
                        @csrf
                        <button type="submit" class="btn-submit-compact">
                            {{ auth()->user()->suivis()->where('suivi_id', $user->id)->exists() ? 'Ne plus suivre' : 'Suivre' }}
                        </button>
                    </form>
                @endif
            @endauth
        </div>

        <!-- Notifications Section -->
        <h2 class="profile-section-title">Notifications</h2>
        <div class="notification-box">
           <p class="notification-empty">Aucune nouvelle notification.</p>
           <!-- Placeholder for future logic -->
        </div>

        <!-- Followed Users Section -->
        <h2 class="profile-section-title">Utilisateurs suivis ({{ $user->suivis_count }})</h2>
        <div class="followed-list">
            @forelse($user->suivis as $suivi)
                <div class="followed-item">
                    <span class="followed-info">{{ $suivi->suivi->name }}</span> <!-- Adjustable based on relationship structure -->
                    <a href="{{ route('utilisateur.show', $suivi->suivi) }}" class="btn-profile-action">Voir le profil</a>
                </div>
            @empty
                <p class="notification-empty">Cet utilisateur ne suit personne pour le moment.</p>
            @endforelse
        </div>

         <!-- Statistics / Followers -->
         <div style="margin-top: 30px; text-align: center; color: #666;">
            <p>Suivi par <strong>{{ $user->suiveurs_count }}</strong> personnes</p>
         </div>

        <!-- Articles Section (Optional based on user request "le reste avec la pdp") -->
        @if($articles->count() > 0)
            <h2 class="profile-section-title">Articles de {{ $user->name }}</h2>
            <div class="articles-grid">
                @foreach($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
        @endif

    </div>
@endsection
