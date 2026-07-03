<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('tags')->withCount('comments');//Eager Loading(postと併せてタグ取得)を行う。
        //タグの絞り込み
        if ($request->has('tag')) {
            $tagName = $request->tag;//変数tagNameに送られてきたタグを入れる。
            $query->whereHas('tags', function ($q) use ($tagName) {//tagsテーブルからtagNameでフィルタリング
                $q->where('name',$tagName);
            });
        }
        $posts = $query->latest()->get();
        return view('posts.index', compact('posts'));
    }
    public function show($id)
    {
        $post = Post::with(['comments','tags'])->findOrFail($id);//Eager Loading(投稿と併せてコメントとタグ取得)を行う。
        return view('posts.show', compact('post'));
    }
}
