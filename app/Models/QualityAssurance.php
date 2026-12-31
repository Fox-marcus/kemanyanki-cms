<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QualityAssurance extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = ['section_type','featured_image_id','display_order','workflow_status','created_by','approved_by','published_at'];
    protected function casts(): array { return ['display_order'=>'integer','published_at'=>'datetime']; }

    public function featuredImage() { return $this->belongsTo(Media::class, 'featured_image_id'); }

    public function scopePublished($q)
    {
        return $q->where('workflow_status','published')->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeOfType($q, string $t) { return $q->where('section_type', $t); }
    public function scopeOrdered($q) { return $q->orderBy('display_order'); }
}