<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserReview extends Model
{
    protected $fillable = ['post_id','reviewer_name','reviewer_email','rating','content','approved'];
    protected $casts = ['approved' => 'boolean', 'rating' => 'decimal:1'];

    public function post(): BelongsTo { return $this->belongsTo(Post::class); }
}
