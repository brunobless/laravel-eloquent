<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use function Laravel\Prompts\title;
use function Symfony\Component\Translation\t;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        // dd($posts);

        return view('posts.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // DEBUG
        // dd($request->input());

        // Dies wird ein MassAssinable Fehler ausgeben
        // "public $fillable = ['title', 'content'];" wird im  Model "Post" benötigt
        // Neuer "Post" erstellen
        // $post = new Post([
        //     'title' => $request->input('title'),
        //     'content' => $request->input('content')
        // ]);

        // $post = new Post();
        // $post->title = $request->title;
        // $post->content = $request->content;

        // MassAssinable erlauben:
        // "public $fillable = ['title', 'content'];" wird im  Model "Post" benötigt
        $post = Post::create($request->input());

        // Einen neuen Post-Eintrag in die DB speichern
        // $post->save();
        // dd($post);

        // Nach dem Anlegen des neuen Post-Eintrags direkt auf die Detailseite navigieren
        // z.B.: http://127.0.0.1:8000/posts/2
        return redirect()->route('posts.show', compact('post'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        // Validieren, bei Erfolg update ausführen
        $post->update($data);
        // $post->update($request->input());

        // $post->title = $request->title;
        // $post->content = $request->content;

        // $post-> update();

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // dd($post);

        // $post->forceDelete();
        $post->delete();
        return redirect()->route('posts.index');
    }
}
