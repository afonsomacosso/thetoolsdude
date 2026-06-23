<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Author;

class AuthorController extends Controller
{
    public function show(Author $author)
    {
        $posts = $author->posts()->published()->with('categories')->latest('published_at')->paginate(12);
        return view('frontend.author', compact('author','posts'));
    }

    public function index()
    {
        $authors = Author::where('is_active',true)->withCount('posts')->get();
        return view('frontend.authors', compact('authors'));
    }
}
