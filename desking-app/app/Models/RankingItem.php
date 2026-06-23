<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RankingItem extends Model
{
    protected $fillable = ['ranking_post_id','review_post_id','position','badge','summary_override'];

    public function rankingPost(): BelongsTo { return $this->belongsTo(Post::class, 'ranking_post_id'); }
    public function reviewPost(): BelongsTo { return $this->belongsTo(Post::class, 'review_post_id'); }
}
