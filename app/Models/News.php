<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class News extends Model {
    protected $fillable = ['title', 'slug', 'content', 'excerpt', 'featured_image', 'status', 'views', 'created_by', 'published_at'];
    protected $casts = ['published_at' => 'datetime'];
}