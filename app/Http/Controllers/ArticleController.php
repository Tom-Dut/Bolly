<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Affiche la page d'accueil avec les articles.
     * (Cette méthode gère le filtre Rythme et la session aléatoire persistante)
     */
    public function index(Request $request)
    {
        try {
            $rythmes = Rythme::all();
        } catch (\Exception $e) {
            $rythmes = collect();
        }

        if ($request->filled('rythme')) {
            $articles = Article::where('rythme_id', $request->rythme)
                ->inRandomOrder()
                ->take(6)
                ->get();
        }
        else {
            $articles = collect();

            $ids = session()->get('selection_articles_accueil');

            if ($ids && is_array($ids)) {
                $articles = Article::whereIn('id', $ids)->get();

                if ($articles->isNotEmpty()) {
                    $articles = $articles->sortBy(function ($model) use ($ids) {
                        return array_search($model->id, $ids);
                    })->values();
                }
            }

            if ($articles->isEmpty()) {
                $articles = Article::inRandomOrder()->take(6)->get();

                $newIds = $articles->pluck('id')->toArray();

                session()->put('selection_articles_accueil', $newIds);
                session()->save(); // Sauvegarde explicite
            }
        }

        return view('welcome', compact('articles', 'rythmes'));
    }

    public function create()
    {
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.create', compact('rythmes', 'accessibilites', 'conclusions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10000',
            'media' => 'required|url',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ], [
            'image.mimes' => 'Le fichier n\'est pas une image valide',
            'image.image' => 'Le fichier téléchargé n\'est pas une image valide.',
            'media.url' => 'Le lien média n\'est pas une URL valide.',
        ]);

        $imagePath = $request->file('image')->store('images', 'public');

        Article::create([
            'titre' => $request->titre,
            'resume' => $request->resume,
            'texte' => $request->texte,
            'image' => $imagePath,
            'media' => $request->media,
            'en_ligne' => true,
            'user_id' => auth()->id() ?? 1,
            'rythme_id' => $request->rythme_id,
            'accessibilite_id' => $request->accessibilite_id,
            'conclusion_id' => $request->conclusion_id,
        ]);

        return redirect()->route('accueil')->with('succes', 'Article créé avec succès');
    }

    public function show(Article $article)
    {
        $article->increment('nb_vues');

        $articlesSimilaires = Article::where('id', '!=', $article->id)
            ->where(function ($query) use ($article) {
                $query->where('rythme_id', $article->rythme_id)
                    ->orWhere('accessibilite_id', $article->accessibilite_id)
                    ->orWhere('conclusion_id', $article->conclusion_id);
            })
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'articlesSimilaires'));
    }
}