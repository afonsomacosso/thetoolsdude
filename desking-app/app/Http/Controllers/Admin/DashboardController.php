<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Subscriber;
use App\Models\Author;
use App\Models\UserReview;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'posts' => Post::count(),
            'published' => Post::where('status','published')->count(),
            'drafts' => Post::where('status','draft')->count(),
            'reviews' => Post::where('type','review')->count(),
            'subscribers' => Subscriber::where('active',true)->count(),
            'pending_reviews' => UserReview::where('approved',false)->count(),
            'categories' => Category::count(),
        ];
        $recent_posts = Post::with('author')->latest()->take(8)->get();
        return view('admin.dashboard', compact('stats','recent_posts'));
    }
}
