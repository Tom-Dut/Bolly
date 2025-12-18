@extends('layout.app')


@section('contenu')
<div class="article-form-container">
    <div class="article-form-card">
        <h1 class="article-form-title">Modifier l'article</h1>

        <form action="{{ route('articles.update',$article->id) }}" method="POST"  enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label for="titre" class="article-form-label">Titre de l'article</label>
                <input type="text" name="titre" value="{{ $article->titre }}" class="input-field input-green" required>
                @error('titre') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="resume" class="article-form-label">Résumé</label>
                <textarea name="resume" rows="3" class="input-field input-green" style="border-radius: 20px;" required>{{ $article->resume }}</textarea>
                @error('resume') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label for="texte" class="article-form-label">Contenu de l'article (Markdown)</label>

                <input type="hidden" name="texte" value="{{ old('texte') }}"> <!-- Warning: This might need special handling if markdown.js relies on it, usually it populates from editor -->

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
            </div>


            <div>
                <label for="image" class="article-form-label">Photo d'accroche (Obligatoire)</label>
                <!-- Note: 'value' on file input is insecure/ignored by browsers, removed it. -->
                <input type="file" name="image" accept=".png,.jpg,.jpeg,.gif" class="input-field" style="padding: 10px; border: 3px solid #00a651;"> 
                @error('image') <p class="error-msg">{{ $message }}</p> @enderror
                @if($article->image)
                    <p style="font-size: 0.9rem; color: #666; margin-top: 5px;">Image actuelle : {{ basename($article->image) }}</p>
                @endif
            </div>

            <div>
                <label for="media" class="article-form-label">Média Son (URL Obligatoire)</label>
                <input type="url" name="media" value="{{ $article->media }}" placeholder="https://..." class="input-field input-blue" required>
                @error('media') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div style="margin: 20px 0;">
                <label class="article-form-label" style="display:inline-block; margin-right: 10px;">En ligne ?</label>
                <input type="checkbox" name="en_ligne" style="transform: scale(1.5);" {{ $article->en_ligne ? 'checked' : '' }}/>
            </div>

            <hr style="margin: 30px 0; border-top: 2px dashed #ddd;">

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div>
                    <label for="rythme_id" class="article-form-label">Rythme</label>
                    <select name="rythme_id" class="input-field input-green" required>
                        <option value="">-- Choisir un rythme --</option>
                        @foreach($rythmes as $rythme)
                            <option value="{{ $rythme->id }}" {{ $article->rythme_id == $rythme->id ? 'selected' : '' }}>{{ $rythme->texte  }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="accessibilite_id" class="article-form-label">Accessibilité</label>
                    <select name="accessibilite_id" class="input-field input-green" required>
                        <option value="">-- Choisir l'accessibilité --</option>
                        @foreach($accessibilites as $acc)
                            <option value="{{ $acc->id }}" {{ $article->accessibilite_id == $acc->id ? 'selected' : '' }}>{{ $acc->texte ?? $acc->libelle ?? 'Nom inconnu' }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="conclusion_id" class="article-form-label">Conclusion</label>
                    <select name="conclusion_id" class="input-field input-green" required>
                        <option value="">-- Choisir une conclusion --</option>
                        @foreach($conclusions as $conc)
                            <option value="{{ $conc->id }}" {{ $article->conclusion_id == $conc->id ? 'selected' : '' }}>{{ $conc->texte ?? $conc->libelle ?? 'Nom inconnu' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="margin-top: 40px; text-align: center;">
                <button type="submit" class="btn-submit">Mettre à jour l'article</button>
            </div>
        </form>
    </div>
</div>
    @vite(['resources/js/markdown.js'])

@endsection