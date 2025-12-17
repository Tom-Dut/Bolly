@props(['article'])
@vite(['resources/css/app.css'])

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 hover:shadow-md transition-shadow duration-300">
    <div class="p-6">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="text-xl font-bold text-lens-dark truncate" title="{{ $partition->title }}">
                    {{ $article->titre }}
                </h3>
            </div>
        </div>

        <p class="mt-4 text-gray-600 text-sm line-clamp-3">
            {{ $article->resume }}
        </p>

        <div class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4">
            {{--<a href="{{ route('article.show', $article) }}" class="text-lens-red hover:text-lens-dark text-sm font-semibold transition-colors">--}}
                voir plus
            </a>
        </div>
    </div>
</div>
