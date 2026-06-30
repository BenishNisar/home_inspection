<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogsController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('id', 'desc')->paginate(9);

        return view("Home.blog", compact('blogs'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $blogs = Blog::where('title', 'like', '%' . $query . '%')
            ->select('slug', 'title')
            ->limit(8)
            ->get();

        return response()->json($blogs);
    }
}
