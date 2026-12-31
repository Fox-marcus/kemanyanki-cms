<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = [
        'icon','featured_image_id','is_featured','display_order','workflow_status',
        'created_by','updated_by','approved_by','published_by','published_at','scheduled_at',
    ];

    protected function casts(): array
    {
        return ['is_featured'=>'boolean','display_order'=>'integer','published_at'=>'datetime','scheduled_at'=>'datetime'];
    }

    public function featuredImage() { return $this->belongsTo(Media::class, 'featured_image_id'); }
    public function creator()       { return $this->belongsTo(User::class, 'created_by'); }
    public function projects()      { return $this->hasMany(Project::class); }

    public function scopePublished($q)
    {
        return $q->where('workflow_status','published')->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function scopeOrdered($q)  { return $q->orderBy('display_order'); }
}