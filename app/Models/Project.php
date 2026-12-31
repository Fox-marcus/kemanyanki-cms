<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = [
        'service_id','client_id','category_id','featured_image_id','location',
        'start_date','completion_date','status','specifications',
        'is_confidential','is_featured','display_order','workflow_status',
        'created_by','updated_by','approved_by','published_by','published_at','scheduled_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date'=>'date','completion_date'=>'date','specifications'=>'array',
            'is_confidential'=>'boolean','is_featured'=>'boolean',
            'display_order'=>'integer','published_at'=>'datetime','scheduled_at'=>'datetime',
        ];
    }

    public function service()       { return $this->belongsTo(Service::class); }
    public function client()        { return $this->belongsTo(Client::class); }
    public function category()      { return $this->belongsTo(Category::class); }
    public function featuredImage() { return $this->belongsTo(Media::class, 'featured_image_id'); }
    public function images()        { return $this->hasMany(ProjectImage::class)->orderBy('display_order'); }

    public function scopePublished($q)
    {
        return $q->where('workflow_status','published')
                 ->where('is_confidential', false)
                 ->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function scopeOrdered($q)  { return $q->orderBy('display_order'); }
    public function scopeByStatus($q, string $s) { return $q->where('status', $s); }
}