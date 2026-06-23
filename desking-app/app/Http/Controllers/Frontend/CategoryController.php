<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;

class CategoryController extends Controller
{
    public function show(string $slug)
    {
        // Handle nested slugs like software-reviews/antivirus
        $parts = explode('/', $slug);
        $mainSlug = array_pop($parts);
        $category = Category::where('slug', $mainSlug)->firstOrFail();
        $posts = Post::published()->whereHas('categories', fn($q) => $q->where('categories.id',$category->id))
            ->with('author')->latest('published_at')->paginate(12);
        return view('frontend.category', compact('category','posts'));
    }
}
