@props(['article'])

<div class="article" style="width: 300px; margin-bottom: 20px; border: 1px solid #ddd; padding: 10px; border-radius: 8px;">
    <h3>{{ $article->titre }}</h3>
    <img src="{{ asset($article->image) }}"
         alt="{{ $article->titre }}"
         style="max-width: 100%; height: auto; border-radius: 5px;">
</div>