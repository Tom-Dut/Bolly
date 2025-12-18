<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'contenu' => 'required|string|min:3|max:1000',
        ]);


        $article->avis()->create([
            'user_id' => Auth::id(),
            'contenu' => $request->input('contenu')
        ]);

        return back()->with('success', 'Merci pour votre commentaire !');
    }
}