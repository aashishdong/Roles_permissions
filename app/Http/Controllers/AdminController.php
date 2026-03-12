<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $posts = Post::where('status','pending')->get();
        return view('admin.index', compact('posts'));
    }

    public function approved(Request $request,Post $post) {
    $post->update(['status'=>$request->status]);
    return redirect(route('admin.index'))->with('success','Post'.$request->status. '');

    }
    public function declined() {

    }
}
