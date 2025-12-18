@extends('layout.app')

@section('contenu')
@auth
<div class="article-form-container">
    <div class="article-form-card">
        <h1 class="article-form-title">Créer un nouvel article</h1>

        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label for="titre" class="article-form-label">Titre de l'article</label>
                <input type="text" name="titre" value="{{ old('titre') }}" class="input-field input-green" required>
                @error('titre') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="resume" class="article-form-label">Résumé</label>
                <textarea name="resume" rows="3" class="input-field input-green" style="border-radius: 20px;" required>{{ old('resume') }}</textarea>
                @error('resume') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label for="texte" class="article-form-label">Contenu de l'article (Markdown)</label>

                <input type="hidden" name="texte" value="{{ old('texte') }}">

                <div class="markdown-toolbar">
                    <button id="reset-button" type="button" class="btn-submit-compact" style="font-size: 0.8rem; padding: 5px 10px;">Reset</button>
                    <button id="copy-button" type="button" class="btn-submit-compact" style="font-size: 0.8rem; padding: 5px 10px;">Copy</button>
                    <label style="font-family: sans-serif; font-size: 0.9rem;">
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

                @error('texte') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image" class="article-form-label">Photo d'accroche (Obligatoire)</label>
                <input type="file" name="image" accept=".png,.jpg,.jpeg,.gif" class="input-field" style="padding: 10px; border: 3px solid #00a651;" required>
                @error('image') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="media" class="article-form-label">Média Son (URL Obligatoire)</label>
                <input type="url" name="media" value="{{ old('media') }}" placeholder="https://..." class="input-field input-blue" required>
                @error('media') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <hr style="margin: 30px 0; border-top: 2px dashed #ddd;">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div>
                    <label for="rythme_id" class="article-form-label">Rythme</label>
                    <select name="rythme_id" class="input-field input-green" required>
                        <option value="">-- Choisir un rythme --</option>
                        @foreach($rythmes as $rythme)
                            <option value="{{ $rythme->id }}">{{ $rythme->texte  }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="accessibilite_id" class="article-form-label">Accessibilité</label>
                    <select name="accessibilite_id" class="input-field input-green" required>
                        <option value="">-- Choisir l'accessibilité --</option>
                        @foreach($accessibilites as $acc)
                            <option value="{{ $acc->id }}">{{ $acc->texte ?? $acc->libelle ?? 'Nom inconnu' }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="conclusion_id" class="article-form-label">Conclusion</label>
                    <select name="conclusion_id" class="input-field input-green" required>
                        <option value="">-- Choisir une conclusion --</option>
                        @foreach($conclusions as $conc)
                            <option value="{{ $conc->id }}">{{ $conc->texte ?? $conc->libelle ?? 'Nom inconnu' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="margin-top: 40px; text-align: center;">
                <button type="submit" class="btn-submit">Créer l'article</button>
            </div>
        </form>
    </div>
</div>
@else
    <div class="article-form-container">
        <div class="article-form-card" style="text-align: center; padding: 40px; max-width: 500px;">
            <h2 style="font-family: 'Corben', serif; color: #333; margin-bottom: 20px;">Accès requis</h2>
            <p style="font-size: 1.3rem; margin-bottom: 30px; font-family: 'Georgia', serif;">Vous devez être connecté pour rédiger un article sur BloggyWood.</p>
            <a href="{{ route('login') }}" class="btn-submit">Se connecter</a>
        </div>
    </div>
@endauth

@vite(['resources/js/markdown.js'])
@endsection