@extends("layout.app")

@section('contenu')
    C'est le point de départ.
    @include("components.$article", ['article' => $article])

@endsection