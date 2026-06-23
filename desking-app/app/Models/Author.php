<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    protected $fillable = ['user_id','name','slug','title','bio','photo','email','twitter','linkedin','website','is_active'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function posts(): HasMany { return $this->hasMany(Post::class, 'author_id'); }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) return asset('storage/' . $this->photo);
        return asset('images/default-author.webp');
    }

    public function getRouteKeyName(): string { return 'slug'; }
}
