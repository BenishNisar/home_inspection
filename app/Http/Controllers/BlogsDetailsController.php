<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class BlogsDetailsController extends Controller
{
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        $recent_posts = Blog::where('id', '!=', $blog->id)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        $related_articles = Blog::where('id', '!=', $blog->id)
            ->orderBy('id', 'desc')
            ->limit(3)
            ->get();

        return view("Home.blog_details", compact('blog', 'recent_posts', 'related_articles'));
    }
}
