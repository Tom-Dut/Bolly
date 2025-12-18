@extends("layout.app")

@section('contenu')

    <style>
        .btn-like-active { background-color: #22c55e !important; color: white !important; border-color: #16a34a !important; }
        .btn-dislike-active { background-color: #ef4444 !important; color: white !important; border-color: #dc2626 !important; }
        .btn-neutral { background-color: #f3f4f6; color: #374151; }
        .article-container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .article-image { max-width: 100%; border-radius: 8px; margin-bottom: 20px; }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: bold; }
        .alert-success { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
    </style>

    <div class="article-container" style="position: relative;">
        <!-- Back Button (Positioned Absolute Left) -->
        <a href="{{ route('accueil') }}" class="btn-submit-compact" style="position: absolute; left: -140px; top: 0; text-decoration: none; display: flex; align-items: center; gap: 5px;">
            <i class="fas fa-arrow-left"></i> Retour
        </a>

        <!-- HEADER ROW: Image Left | Info Right -->
        <div class="article-header-row">
            <!-- Left: Square Image -->
            <div class="article-header-image-col">
                <img src="{{ Str::startsWith($article->image, '/') ? asset($article->image) : asset('storage/' . $article->image) }}" alt="{{ $article->titre }} " class="article-square-image"/>
            </div>

            <!-- Right: Info -->
            <div class="article-header-info-col">
                
                <h1 class="article-info-title">{{ $article->titre }}</h1>
                
                <div class="article-info-meta">
                    <p>
                        Publié par <a href="{{ route('utilisateur.show', $article->editeur) }}">{{ $article->editeur->name }}</a><br>
                        le {{ $article->created_at->format('d/m/Y') }}
                    </p>
                    <p class="article-views">Vu {{ $article->nb_vues }} fois</p>
                </div>

                <div class="article-details-inline">
                    <p><strong>Rythme :</strong> {{ $article->rythme->nom ?? $article->rythme->texte }}</p>
                    <p><strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? $article->accessibilite->texte }}</p>
                    <p><strong>Conclusion :</strong> {{ $article->conclusion->nom ?? $article->conclusion->texte }}</p>
                </div>

                @auth
                    @if(Auth::id() === $article->user_id)
                        <div style="margin-top: 15px; display: flex; gap: 10px;">
                            <a href="{{ route('articles.edit', $article) }}"
                               style="background: #f59e0b; color: white; padding: 5px 10px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 0.9rem;">
                                Modifier
                            </a>
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet article ?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background: #ef4444; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 0.9rem;">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>



        @if($article->media)
            <div class="mb-6">
                <p class="font-bold mb-2">Écouter l'extrait :</p>
                
                <!-- Custom Alpine.js Audio Player -->
                <div x-data="{
                    playing: false,
                    audio: null,
                    progress: 0,
                    currentTime: '0:00',
                    duration: '0:00',
                    initAudio() {
                        this.audio = this.$refs.audioElement;
                        this.audio.addEventListener('timeupdate', () => {
                            this.progress = (this.audio.currentTime / this.audio.duration) * 100;
                            this.currentTime = this.formatTime(this.audio.currentTime);
                        });
                        this.audio.addEventListener('loadedmetadata', () => {
                            this.duration = this.formatTime(this.audio.duration);
                        });
                        this.audio.addEventListener('ended', () => {
                            this.playing = false;
                            this.progress = 0;
                            this.currentTime = '0:00';
                            this.audio.currentTime = 0;
                        });
                    },
                    togglePlay() {
                        if (this.playing) {
                            this.audio.pause();
                        } else {
                            this.audio.play();
                        }
                        this.playing = !this.playing;
                    },
                    seek(e) {
                        const rect = e.target.getBoundingClientRect();
                        const pos = (e.clientX - rect.left) / rect.width;
                        this.audio.currentTime = pos * this.audio.duration;
                    },
                    formatTime(seconds) {
                        const m = Math.floor(seconds / 60);
                        const s = Math.floor(seconds % 60);
                        return `${m}:${s < 10 ? '0' : ''}${s}`;
                    }
                }" x-init="initAudio()" class="custom-audio-player">
                    
                    <audio x-ref="audioElement" src="{{ $article->media }}" preload="metadata"></audio>

                    <button @click="togglePlay()" class="audio-btn">
                        <span x-show="!playing">▶</span>
                        <span x-show="playing" style="display: none;">❚❚</span>
                    </button>

                    <div class="audio-progress-container" @click="seek($event)">
                        <div class="audio-progress-bar" :style="`width: ${progress}%`"></div>
                    </div>

                    <div class="audio-time" x-text="currentTime">0:00</div>
                </div>
            </div>
        @endif

        <div class="article-resume-box">
            <strong>Résumé :</strong> {{ $article->resume }}
        </div>



        <!-- CONTENT SECTION -->
        <div class="article-section article-body">
            <div class="article-content-text">
                {!! Str::markdown($article->texte) !!}
            </div>
        </div>

        <div class="mb-10">
            <h3 class="section-title">Avis des lecteurs</h3>

            @auth
                @php
                    $userVote = $article->likes()->where('user_id', auth()->id())->first();
                    $initialChoice = $userVote ? $userVote->pivot->nature : 'null';
                @endphp

                <div x-data="{
                        likes: {{ $article->likes()->where('nature', 1)->count() }},
                        dislikes: {{ $article->likes()->where('nature', 0)->count() }},
                        userChoice: {{ $initialChoice }},
                        isLoading: false
                    }" class="vote-container">

                    <button @click.prevent.stop="
                        if(isLoading) return;
                        isLoading = true;
                        fetch('{{ route('articles.like', $article->id) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ nature: 1 })
                        })
                        .then(res => res.json())
                        .then(data => {
                            likes = data.likesCount;
                            dislikes = data.dislikesCount;
                            userChoice = data.userChoice;
                            isLoading = false;
                        })
                        .catch(() => isLoading = false)"
                            :class="userChoice === 1 ? 'btn-action-like active' : 'btn-action-like'"
                            :disabled="isLoading">
                        👍 <span>J'aime</span> (<span x-text="likes"></span>)
                    </button>

                    <button @click.prevent.stop="
                        if(isLoading) return;
                        isLoading = true;
                        fetch('{{ route('articles.like', $article->id) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ nature: 0 })
                        })
                        .then(res => res.json())
                        .then(data => {
                            likes = data.likesCount;
                            dislikes = data.dislikesCount;
                            userChoice = data.userChoice;
                            isLoading = false;
                        })
                        .catch(() => isLoading = false)"
                            :class="userChoice === 0 ? 'btn-action-dislike active' : 'btn-action-dislike'"
                            :disabled="isLoading">
                        👎 <span>J'aime pas</span> (<span x-text="dislikes"></span>)
                    </button>
                </div>
            @endauth

            @guest
                <div class="guest-vote-box">
                    <p class="mb-2"><a href="{{ route('login') }}" class="login-link">Connectez-vous</a> pour voter.</p>
                    <p>
                        👍 <strong>{{ $article->likes->where('pivot.nature', 1)->count() }}</strong> J'aime &nbsp;|&nbsp;
                        👎 <strong>{{ $article->likes->where('pivot.nature', 0)->count() }}</strong> J'aime pas
                    </p>
                </div>
            @endguest
        </div>

        <div class="comment-box">
            <h3 class="section-title comment-title">Commentaires ({{ $article->avis->count() }})</h3>

            @if(session('success'))
                <div class="flash-message flash-success">
                    {{ session('success') }}
                </div>
            @endif

            @auth
            <form action="{{ route('articles.avis.store', $article) }}" method="POST" class="comment-form">
                @csrf
                <div class="comment-form-inner">
                    <label for="contenu" class="comment-label">Un avis?</label>
                    <textarea
                            name="contenu"
                            id="contenu"
                            rows="3"
                            class="comment-textarea"
                            placeholder="Partagez votre avis..."
                            required></textarea> <!-- Added border style to match mockup box -->

                    <button type="submit" class="btn-submit-compact">
                        Envoyer
                    </button>
                </div>
            </form>
            @endauth

            @guest
                <p class="guest-comment-box">
                    Vous devez être <a href="{{ route('login') }}" class="login-link">connecté</a> pour laisser un commentaire.
                </p>
            @endguest

            <div class="comments-list">
                @forelse($article->avis as $avis)
                    <div class="comment-item">
                        <div class="comment-meta">
                            <span class="comment-author">{{ $avis->user->name }}</span>
                            <span>{{ $avis->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="comment-text">{{ $avis->contenu }}</p>
                    </div>
                @empty
                    <p class="no-comments">Soyez le premier à commenter cet article !</p>
                @endforelse
            </div>
        </div>

        <div class="similar-articles-container">
            <h3 class="section-title">Articles Similaires :</h3>
            @if($articlesSimilaires->count() > 0)
                <ul class="similar-list">
                    @foreach($articlesSimilaires as $similaire)
                        <li class="similar-item">
                            <a href="{{ route('articles.show', $similaire ) }}" class="similar-link">
                                {{ $similaire->titre }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Pas d'autres articles similaires pour l'instant.</p>
            @endif
        </div>

    </div>
@endsection

