<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title','slug','type','status','content','excerpt','featured_image','featured_image_alt',
        'seo_title','seo_description','seo_tags','canonical_url','noindex',
        'author_id','co_author_id','reviewed_by_id',
        'software_name','software_logo','software_website','affiliate_url',
        'rating','summary','pros','cons','verdict','software_category','starting_price','has_free_plan',
        'og_image','og_title','og_description','published_at','view_count',
    ];

    protected $casts = [
        'seo_tags' => 'array',
        'pros' => 'array',
        'cons' => 'array',
        'published_at' => 'datetime',
        'has_free_plan' => 'boolean',
        'noindex' => 'boolean',
        'rating' => 'decimal:1',
    ];

    public function author(): BelongsTo { return $this->belongsTo(Author::class, 'author_id'); }
    public function coAuthor(): BelongsTo { return $this->belongsTo(Author::class, 'co_author_id'); }
    public function reviewedBy(): BelongsTo { return $this->belongsTo(Author::class, 'reviewed_by_id'); }
    public function categories(): BelongsToMany { return $this->belongsToMany(Category::class, 'post_categories'); }
    public function images(): HasMany { return $this->hasMany(PostImage::class)->orderBy('sort_order'); }
    public function pricingPlans(): HasMany { return $this->hasMany(PricingPlan::class)->orderBy('sort_order'); }
    public function rankingItems(): HasMany { return $this->hasMany(RankingItem::class, 'ranking_post_id')->orderBy('position'); }
    public function userReviews(): HasMany { return $this->hasMany(UserReview::class)->where('approved', true); }

    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->featured_image) return asset('storage/' . $this->featured_image);
        return asset('images/placeholder.webp');
    }

    public function getSoftwareLogoUrlAttribute(): string
    {
        if ($this->software_logo) return asset('storage/' . $this->software_logo);
        return asset('images/software-placeholder.webp');
    }

    public function getAverageUserRatingAttribute(): ?float
    {
        $reviews = $this->userReviews;
        if ($reviews->isEmpty()) return null;
        return round($reviews->avg('rating'), 1);
    }

    public function getSeoTitleAttribute($value): string
    {
        return $value ?: $this->title . ' | Desking App';
    }

    public function getRouteKeyName(): string { return 'slug'; }

    public function scopePublished($query) { return $query->where('status', 'published')->where('published_at', '<=', now()); }
    public function scopeOfType($query, string $type) { return $query->where('type', $type); }
}
