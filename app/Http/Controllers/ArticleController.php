<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::all(); 

        return view('articles.index', compact('articles')); 

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:5',
            'text' => 'required|min:5|max:1000',
        ]);

        $article = Article::create($data); 
       

        return redirect()->route('articles.show', $article);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::findOrFail($id); 
        

        return view('articles.show', compact('article')); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id); 
        

        return view('articles.edit', compact('article')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
        'title' => 'required|min:5',
        'text' => 'required|min:5|max:1000',
        ]);

        // dd($validated); 

        $article = Article::findOrFail($id);
        $article->update($validated);

        //methode 2 ;
        //Article::query()
        //    ->where('id', $id)
        //    ->update($data);

        return redirect()->route('articles.index');
        // methode 2 : 
        // return redirect()->route('articles.show', $article);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Article::destroy($id); 

        return redirect()->route('articles.index'); 
    }
}
