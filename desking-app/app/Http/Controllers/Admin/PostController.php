<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Author;
use App\Models\PricingPlan;
use App\Models\RankingItem;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct(private ImageService $imageService) {}

    public function index(Request $request)
    {
        $query = Post::with('author','categories')->latest();
        if ($request->type) $query->where('type', $request->type);
        if ($request->status) $query->where('status', $request->status);
        if ($request->search) $query->where('title','ilike','%'.$request->search.'%');
        $posts = $query->paginate(20)->withQueryString();
        return view('admin.posts.index', compact('posts'));
    }

    public function create(Request $request)
    {
        $type = $request->get('type', 'article');
        $categories = Category::orderBy('name')->get();
        $authors = Author::where('is_active', true)->orderBy('name')->get();
        $reviews = Post::where('type','review')->where('status','published')->orderBy('title')->get();
        return view('admin.posts.create', compact('type','categories','authors','reviews'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePost($request);
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->imageService->upload($request->file('featured_image'), $data['slug']);
            $data['featured_image_alt'] = $data['featured_image_alt'] ?: $data['title'];
        }

        if ($request->hasFile('software_logo')) {
            $data['software_logo'] = $this->imageService->upload($request->file('software_logo'), $data['slug'].'-logo');
        }

        $post = Post::create($data);

        if ($request->categories) {
            $post->categories()->sync($request->categories);
        }

        $this->savePricingPlans($post, $request);
        $this->saveRankingItems($post, $request);
        $this->saveGalleryImages($post, $request);

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $post->load('categories','images','pricingPlans','rankingItems.reviewPost','author','coAuthor','reviewedBy');
        $categories = Category::orderBy('name')->get();
        $authors = Author::where('is_active', true)->orderBy('name')->get();
        $reviews = Post::where('type','review')->where('status','published')->orderBy('title')->get();
        return view('admin.posts.edit', compact('post','categories','authors','reviews'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validatePost($request, $post->id);
        if ($data['status'] === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->imageService->upload($request->file('featured_image'), $data['slug'] ?? $post->slug);
        }

        if ($request->hasFile('software_logo')) {
            $data['software_logo'] = $this->imageService->upload($request->file('software_logo'), ($data['slug'] ?? $post->slug).'-logo');
        }

        $post->update($data);
        $post->categories()->sync($request->categories ?? []);
        $this->savePricingPlans($post, $request);
        $this->saveRankingItems($post, $request);
        $this->saveGalleryImages($post, $request);

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted.');
    }

    private function validatePost(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:posts,slug'.($ignoreId ? ','.$ignoreId : ''),
            'type' => 'required|in:article,review,ranking,page',
            'status' => 'required|in:draft,published,scheduled',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|image|max:5120',
            'featured_image_alt' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:70',
            'seo_description' => 'nullable|string|max:160',
            'seo_tags' => 'nullable|string',
            'author_id' => 'nullable|exists:authors,id',
            'co_author_id' => 'nullable|exists:authors,id',
            'reviewed_by_id' => 'nullable|exists:authors,id',
            'software_name' => 'nullable|string|max:255',
            'software_logo' => 'nullable|image|max:2048',
            'software_website' => 'nullable|url',
            'affiliate_url' => 'nullable|url',
            'rating' => 'nullable|numeric|min:0|max:5',
            'summary' => 'nullable|string',
            'verdict' => 'nullable|string',
            'software_category' => 'nullable|string|max:255',
            'starting_price' => 'nullable|numeric',
            'has_free_plan' => 'boolean',
            'noindex' => 'boolean',
        ]);
    }

    private function savePricingPlans(Post $post, Request $request): void
    {
        if (!$request->has('pricing')) return;
        $post->pricingPlans()->delete();
        foreach ($request->pricing as $i => $plan) {
            if (empty($plan['name'])) continue;
            $features = array_filter(explode("\n", $plan['features'] ?? ''));
            PricingPlan::create([
                'post_id' => $post->id,
                'name' => $plan['name'],
                'price' => $plan['price'] ?: null,
                'billing_period' => $plan['billing_period'] ?? 'month',
                'currency' => $plan['currency'] ?? 'USD',
                'features' => array_values($features),
                'affiliate_url' => $plan['affiliate_url'] ?: null,
                'is_featured' => isset($plan['is_featured']),
                'badge' => $plan['badge'] ?? null,
                'sort_order' => $i,
            ]);
        }
    }

    private function saveRankingItems(Post $post, Request $request): void
    {
        if ($post->type !== 'ranking' || !$request->has('ranking_items')) return;
        $post->rankingItems()->delete();
        foreach ($request->ranking_items as $i => $item) {
            if (empty($item['review_post_id'])) continue;
            RankingItem::create([
                'ranking_post_id' => $post->id,
                'review_post_id' => $item['review_post_id'],
                'position' => $i + 1,
                'badge' => $item['badge'] ?? null,
                'summary_override' => $item['summary'] ?? null,
            ]);
        }
    }

    private function saveGalleryImages(Post $post, Request $request): void
    {
        if (!$request->hasFile('gallery_images')) return;
        $maxOrder = $post->images()->max('sort_order') ?? -1;
        foreach ($request->file('gallery_images') as $i => $file) {
            $path = $this->imageService->upload($file, $post->slug.'-gallery-'.($maxOrder + $i + 1));
            $post->images()->create([
                'path' => $path,
                'alt' => $post->title,
                'sort_order' => $maxOrder + $i + 1,
            ]);
        }
    }
}
