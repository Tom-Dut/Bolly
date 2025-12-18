@extends("layout.app")

@section('contenu')
    <div class="profile-container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar-container">
                <img src="{{ Str::startsWith($user->avatar_url, 'http') ? $user->avatar_url : asset('storage/'.$user->avatar_url) }}" 
                     alt="Avatar de {{ $user->name }}" 
                     class="profile-avatar"
                     onerror="this.src='{{ asset('images/no-profile-picture.png') }}'">
            </div>
            
            <div class="profile-name">{{ $user->name }}</div>
            <div class="profile-date">Actif depuis le : {{ $user->created_at->format('d/m/Y') }}</div>

            <a href="{{ route('personnel.edit') }}" class="btn-submit-compact" style="text-decoration: none; font-size: 0.9rem; padding: 5px 15px;">
                Modifier mon profil
            </a>
        </div>

        <!-- Notifications Section -->
        <h2 class="profile-section-title">🔔 Notifications</h2>
        <div class="notification-box">
            @forelse($notifications as $notif)
                <div class="bollywood-alert" style="margin-bottom: 10px; padding: 10px; font-size: 1rem;">
                    <div class="alert-content">
                        <span>{{ $notif->data['message'] }}</span>
                        <a href="{{ route('notifications.read', $notif->id) }}" style="margin-left: 10px; font-weight: bold; color: inherit; text-decoration: underline;">
                            Voir
                        </a>
                    </div>
                </div>
            @empty
                <p class="notification-empty">Aucune nouvelle notification.</p>
            @endforelse
        </div>

        <!-- My Articles Section -->
        @if($articles->count() > 0)
            <h2 class="profile-section-title">Mes Articles</h2>
            <div class="articles-grid">
                @foreach($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
        @endif

        <!-- Stats Section -->
        <div style="margin-top: 40px; text-align: center; color: #555; font-size: 1.1rem;">
            <p>J'ai <strong>{{ $user->suivis_count }}</strong> abonnements et <strong>{{ $user->suiveurs_count }}</strong> abonnés.</p>
        </div>

        <!-- Followed Users Section -->
        <h2 class="profile-section-title">Utilisateurs suivis</h2>
        <div class="followed-list">
            @forelse($user->suivis as $suivi)
                <div class="followed-item">
                    <span class="followed-info">{{ $suivi->name }}</span>
                    <a href="{{ route('utilisateur.show', $suivi) }}" class="btn-profile-action">Voir le profil</a>
                </div>
            @empty
                <p class="notification-empty">Vous ne suivez personne pour le moment.</p>
            @endforelse
        </div>

        <!-- Suggested Profiles Section -->
        <h2 class="profile-section-title">🤝 Profils suggérés</h2>
        <p style="color: #666; margin-bottom: 20px; font-style: italic;">
            Basé sur les rythmes musicaux que vous aimez.
        </p>

        @if($usersSimilaires->count() > 0)
            <div class="followed-list"> <!-- Reusing the followed list grid/stack style -->
                @foreach($usersSimilaires as $amiPotentiel)
                    <div class="followed-item">
                        <div>
                            <span class="followed-info">{{ $amiPotentiel->name }}</span>
                            <div style="font-size: 0.9rem; color: #777;">Membre depuis {{ $amiPotentiel->created_at->format('Y') }}</div>
                        </div>
                        <a href="{{ route('utilisateur.show', $amiPotentiel) }}" class="btn-profile-action">Voir le profil</a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bollywood-alert alert-content">
                <p>
                    Pas encore de suggestions !<br>
                    Commencez par "Liker" 👍 des articles pour que nous puissions trouver des gens qui ont les mêmes goûts que vous.
                </p>
            </div>
        @endif

    </div>
@endsection
