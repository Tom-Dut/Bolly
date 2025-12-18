@props(['article'])

@if($article->en_ligne===1 || Auth::id() === $article->user_id)
<div class="bollywood-article-card">

    <a href="{{ route('articles.show', $article) }}">
    {{ $article->titre }}
    </a>
    @auth
        @if(Auth::id()===$article->user_id)
        <a href="{{ route('articles.edit',$article)  }}" style="font-size: 0.9rem; color: #00a651; margin-left: 10px;">edit</a>
            @endif
    @endauth
    <a href="{{ route('articles.show', $article) }}">
        <img src="{{ Str::startsWith($article->image, '/') ? asset($article->image) : asset('storage/' . $article->image) }}"
             alt="{{ $article->titre }}">
    </a>
</div>
@endif