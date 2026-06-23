<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = ['email','name','active','token','confirmed_at'];
    protected $casts = ['active' => 'boolean', 'confirmed_at' => 'datetime'];
}
