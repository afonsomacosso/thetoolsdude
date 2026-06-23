<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    protected $fillable = ['subject','post_ids','body','status','sent_count','sent_at'];
    protected $casts = ['post_ids' => 'array', 'sent_at' => 'datetime'];
}
