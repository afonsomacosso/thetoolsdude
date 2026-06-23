<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingPlan extends Model
{
    protected $fillable = ['post_id','name','price','billing_period','currency','features','affiliate_url','is_featured','badge','sort_order'];
    protected $casts = ['features' => 'array', 'is_featured' => 'boolean', 'price' => 'decimal:2'];

    public function post(): BelongsTo { return $this->belongsTo(Post::class); }

    public function getEffectiveAffiliateUrlAttribute(): ?string
    {
        return $this->affiliate_url ?: $this->post?->affiliate_url;
    }
}
