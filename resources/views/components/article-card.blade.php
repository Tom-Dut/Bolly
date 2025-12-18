@props(['article'])

@if($article->en_ligne===1 || Auth::id() === $article->user_id)
<div class="article" style="width: 300px; margin-bottom: 20px; border: 1px solid #ddd; padding: 10px; border-radius: 8px;">

    <a href="{{ route('articles.show', $article) }}" style="text-decoration: none; color: inherit;">
    {{ $article->titre }}
    </a>
    @auth
        @if(Auth::id()===$article->user_id)
        <a href="{{ route('articles.edit',$article) }}">edit</a>
            @endif
    @endauth
    <img src="{{ asset($article->image) }}"
         alt="{{ $article->titre }}"
         style="max-width: 100%; height: auto; border-radius: 5px;">
</div>
@endif