<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{

    public function create()
    {
        return view('article.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string',
            'resume' => 'required|text',
            'texte' => 'required|text',
            'image' => 'required|string',
            'media' => 'required|string',
            'en_ligne' => 'nullable|boolean',
            'created_at' => 'required|date',
            'updated_at' => 'required|date'
        ],[
            'image.mimes' => 'Le fichier n\'est pas une image valide',
            'media.mimes' => 'Le lien n\'est pas valide',
        ]);
        $imagePath = $request->file('image')->store('images', 'public');

        Article::create([
            'titre' => $request->titre,
            'resume' => $request->resume,
            'texte' => $request->texte,
            'image' => $imagePath,
            'media' => $request->media,
            'en_ligne' => $request->en_ligne,
            'created_at' => $request->created_at,
            'updated_at' => $request->updated_at,
            ]);

        return redirect()->route('home')->with('succes','article cree');
    }

    public function show(Article $article)
    {
        $article->increment('nb_vues');
        return view('articles.show', compact('article'));
    }

}