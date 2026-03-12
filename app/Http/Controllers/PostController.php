<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $public_posts = Post::where('status','approved')->latest()->get();
        return view('postpublic.index',compact('public_posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = $request->validate([

            'fullname' => 'required|string|max:255',
            'address'  => 'required|string',
            'number'   => 'required|string|max:20',
            'email'    => 'required|email|unique:posts,email',
            'description'  => 'required|string',
            'documents'   => 'required|array', // Validate the array itself
            'documents.*' => 'file|mimes:pdf,jpg,png|max:2048',
        ]);
        $path = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $path[] = $document->store('documents', 'public');
            }
        }
        Post::create([
            'fullname' => $validator['fullname'],
            'address'  => $validator['address'],
            'number'   => $validator['number'],
            'email'    => $validator['email'],
            'description'  => $validator['description'],
            'documents'   => $path,
        ]);

        return redirect(route('posts.index'))->with('pending', 'Admin will soon verify it  and will post it');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::findorfail($id);
        dd($post);
        return view('postpublic.show',compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
