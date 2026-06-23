<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    protected $fillable = ['name','slug','description','meta_title','meta_description','parent_id','sort_order','show_in_footer','icon_svg'];

    public function parent(): BelongsTo { return $this->belongsTo(Category::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Category::class, 'parent_id'); }
    public function posts(): BelongsToMany { return $this->belongsToMany(Post::class, 'post_categories'); }

    public function getRouteKeyName(): string { return 'slug'; }
}
