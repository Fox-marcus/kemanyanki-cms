<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class News extends Model
{
    use HasTranslations, SoftDeletes;

    protected $table = 'news';

    protected $fillable = [
        'category_id','author_id','featured_image_id','is_featured','view_count',
        'workflow_status','created_by','updated_by','approved_by','published_by',
        'published_at','scheduled_at',
    ];

    protected function casts(): array
    {
        return ['is_featured'=>'boolean','view_count'=>'integer','published_at'=>'datetime','scheduled_at'=>'datetime'];
    }

    public function category()      { return $this->belongsTo(Category::class); }
    public function author()        { return $this->belongsTo(User::class, 'author_id'); }
    public function featuredImage() { return $this->belongsTo(Media::class, 'featured_image_id'); }

    public function scopePublished($q)
    {
        return $q->where('workflow_status','published')->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function scopeLatest($q)   { return $q->orderByDesc('published_at'); }
}