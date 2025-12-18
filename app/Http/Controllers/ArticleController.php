<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Notifications\NouvelNotification;
use Illuminate\Support\Facades\Notification;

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
                ->get();
        }
        else {
            $totalCount = Article::count();


            $ids = session()->get('selection_articles_accueil', []);

            if (count($ids) !== $totalCount) {

                $articles = Article::inRandomOrder()->get();

                session()->put('selection_articles_accueil', $articles->pluck('id')->toArray());
                session()->save();

            } else {
                $articles = Article::whereIn('id', $ids)->get();

                if ($articles->isNotEmpty()) {
                    $articles = $articles->sortBy(function ($model) use ($ids) {
                        return array_search($model->id, $ids);
                    })->values();
                }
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

        $article = Article::create([
            'titre' => $request->titre,
            'resume' => $request->resume,
            'texte' => $request->texte,
            'image' => $imagePath,
            'media' => $request->media,
            'en_ligne' => $request->en_ligne ?? 0,
            'user_id' => auth()->id() ,
            'rythme_id' => $request->rythme_id,
            'accessibilite_id' => $request->accessibilite_id,
            'conclusion_id' => $request->conclusion_id,
        ]);

        if (auth()->user()->suiveurs()->exists()) {
            Notification::send(auth()->user()->suiveurs, new NouvelNotification($article));
        }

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

    public function edit(Article $article){
        if(Auth::id() != $article->user_id){
            abort(403);
        }

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();
        $en_ligne = $article->en_ligne;
        return view('articles.edit', compact('article', 'rythmes', 'accessibilites', 'conclusions','en_ligne'));
    }

    public function update(Request $request, Article $article){
        if(Auth::id() != $article->user_id){
            abort(403);
        }

        $request->validate([
            'titre' => 'required|string',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10000',
            'media' => 'required|url',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        if ($request->hasFile('image')) {
            if($article->imagePath) Storage::disk('public')->delete($article->imagePath);
            $imagePath = $request->file('image')->store('images', 'public');
        }

        $article->update([
            'titre' => $request->titre,
            'resume' => $request->resume,
            'texte' => $request->texte,
            'image' => $imagePath,
            'media' => $request->media,
            'en_ligne' => $request->en_ligne,
        ]);

        return redirect()->route('articles.show',$article)->with('success','modifié avec succes');
    }

    public function destroy(Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            abort(403, "Vous n'avez pas le droit de supprimer cet article.");
        }
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $article->delete();
        return redirect()->route('accueil')->with('success', 'Article supprimé avec succès.');
    }


    public function like(Request $request, Article $article)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $nature = (int) $request->input('nature');

        $currentChoice = null;

        $existingVote = $user->belongsToMany(Article::class, 'likes')
            ->where('article_id', $article->id)
            ->withPivot('nature')
            ->first();

        if ($existingVote) {
            if ((int)$existingVote->pivot->nature === $nature) {
                $user->belongsToMany(Article::class, 'likes')->detach($article->id);
                $currentChoice = null;
            } else {
                $user->belongsToMany(Article::class, 'likes')
                    ->updateExistingPivot($article->id, ['nature' => $nature]);
                $currentChoice = $nature;
            }
        } else {
            $user->belongsToMany(Article::class, 'likes')
                ->attach($article->id, ['nature' => $nature]);
            $currentChoice = $nature;
        }

        return response()->json([
            'likesCount'    => $article->belongsToMany(User::class, 'likes')->where('nature', 1)->count(),
            'dislikesCount' => $article->belongsToMany(User::class, 'likes')->where('nature', 0)->count(),
            'userChoice'    => $currentChoice
        ]);
    }

}