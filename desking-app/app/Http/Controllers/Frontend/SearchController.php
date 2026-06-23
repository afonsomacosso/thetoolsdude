<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q','');
        $posts = Post::published()
            ->where(fn($q) => $q->where('title','ilike','%'.$query.'%')
                ->orWhere('excerpt','ilike','%'.$query.'%')
                ->orWhere('software_name','ilike','%'.$query.'%'))
            ->with('author','categories')
            ->latest('published_at')
            ->paginate(12)->withQueryString();
        return view('frontend.search', compact('posts','query'));
    }

    public function autocomplete(Request $request)
    {
        $q = $request->get('q','');
        $results = Post::published()
            ->where('title','ilike','%'.$q.'%')
            ->select('title','slug','type','software_logo','featured_image')
            ->take(8)->get()
            ->map(fn($p) => [
                'title' => $p->title,
                'url' => url('/'.$p->slug),
                'type' => $p->type,
                'logo' => $p->software_logo ? asset('storage/'.$p->software_logo) : null,
            ]);
        return response()->json($results);
    }
}
