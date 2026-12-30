<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Project extends Model {
    protected $fillable = ['title', 'slug', 'description', 'location', 'client', 'completion_date', 'featured_image', 'gallery_images', 'featured', 'sort_order'];
}