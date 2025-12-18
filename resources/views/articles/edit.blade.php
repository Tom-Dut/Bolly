@extends('layout.app')


@section('contenu')
    <form action="{{ route('articles.update',$article->id) }}" method="POST"  enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label for="titre">Titre de l'article</label>
            <input type="text" name="titre" value="{{ $article->titre }}" required>
            @error('titre') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="resume">Résumé</label>
            <textarea name="resume" rows="3" required>{{ $article->resume }}</textarea>
            @error('resume') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <label for="texte">Contenu de l'article (Markdown)</label>

        <input type="hidden" name="texte" value="{{ old('texte') }}">

        <div class="markdown-toolbar">
            <button id="reset-button" type="button">Reset</button>
            <button id="copy-button" type="button"><a>Copy</a></button>
            <label>
                <input type="checkbox" id="sync-scroll-checkbox"> Sync Scroll
            </label>
        </div>

        <div id="container">
            <div id="edit" class="column">
                <div id="editor" style="height: 100%;"></div>
            </div>
            <div id="split-divider"></div>
            <div id="preview" class="column markdown-body">
                <div id="output"></div>
            </div>
        </div>


        <div>
            <label for="image">Photo d'accroche (Obligatoire)</label>
            <input type="file" name="image" accept=".png,.jpg,.jpeg,.gif" value="{{ $article->image }}" required>
            @error('image') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="media">Média Son (URL Obligatoire)</label>
            <input type="url" name="media" value="{{ $article->media }}" placeholder="https://..." required>
            @error('media') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="en_ligne">actif</label>
            @if($article->en_ligne === true)
                <input type="checkbox" name="en_ligne" checked/>
            @else
                <input type="checkbox" name="en_ligne"/>
            @endif
        </div>

        <hr>

        <div>
            <label for="rythme_id">Rythme</label>
            <select name="rythme_id" required>
                <option value="">-- Choisir un rythme --</option>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}">{{ $rythme->texte  }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="accessibilite_id">Accessibilité</label>
            <select name="accessibilite_id" required>
                <option value="">-- Choisir l'accessibilité --</option>
                @foreach($accessibilites as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->texte ?? $acc->libelle ?? 'Nom inconnu' }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="conclusion_id">Conclusion</label>
            <select name="conclusion_id" required>
                <option value="">-- Choisir une conclusion --</option>
                @foreach($conclusions as $conc)
                    <option value="{{ $conc->id }}">{{ $conc->texte ?? $conc->libelle ?? 'Nom inconnu' }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit">Créer l'article</button>
        </div>
    </form>
    @vite(['resources/js/markdown.js'])

@endsection