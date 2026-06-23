<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\UserReview;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show(string $slug)
    {
        $post = Post::published()->where('slug', $slug)
            ->with('author','coAuthor','reviewedBy','categories','images','pricingPlans','userReviews')
            ->firstOrFail();

        $post->increment('view_count');

        $related = Post::published()->where('type', $post->type)
            ->whereHas('categories', fn($q) => $q->whereIn('categories.id', $post->categories->pluck('id')))
            ->where('id','!=',$post->id)->take(4)->get();

        if ($post->type === 'ranking') {
            $post->load('rankingItems.reviewPost.author','rankingItems.reviewPost.pricingPlans');
        }

        return view('frontend.post', compact('post','related'));
    }

    public function storeReview(Request $request, Post $post)
    {
        $request->validate([
            'reviewer_name' => 'required|string|max:100',
            'reviewer_email' => 'nullable|email',
            'rating' => 'required|numeric|min:1|max:5',
            'content' => 'required|string|min:20|max:2000',
        ]);
        UserReview::create([
            'post_id' => $post->id,
            'reviewer_name' => $request->reviewer_name,
            'reviewer_email' => $request->reviewer_email,
            'rating' => $request->rating,
            'content' => $request->content,
            'approved' => false,
        ]);
        return back()->with('review_success', 'Thank you! Your review will be published after moderation.');
    }
}
