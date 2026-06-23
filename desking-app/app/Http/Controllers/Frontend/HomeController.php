<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Post::published()->where('type','review')->with('author','categories')
            ->whereNotNull('rating')->orderByDesc('rating')->take(6)->get();

        $latestReviews = Post::published()->where('type','review')->with('author','categories')
            ->latest('published_at')->skip(6)->take(9)->get();

        $latestArticles = Post::published()->where('type','article')->with('author','categories')
            ->latest('published_at')->take(6)->get();

        $rankings = Post::published()->where('type','ranking')->with('author')
            ->latest('published_at')->take(3)->get();

        $categories = Category::withCount(['posts' => fn($q) => $q->published()])->orderByDesc('posts_count')->take(12)->get();

        return view('frontend.home', compact('featured','latestReviews','latestArticles','rankings','categories'));
    }
}
