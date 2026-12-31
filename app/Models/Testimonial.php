<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = ['client_name','client_position','client_company','client_photo_media_id','rating','is_featured','display_order','workflow_status','is_published','created_by','approved_by','published_at'];
    protected function casts(): array { return ['rating'=>'integer','is_featured'=>'boolean','is_published'=>'boolean','display_order'=>'integer','published_at'=>'datetime']; }

    public function photo() { return $this->belongsTo(Media::class, 'client_photo_media_id'); }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function scopeOrdered($q)  { return $q->orderBy('display_order'); }
}