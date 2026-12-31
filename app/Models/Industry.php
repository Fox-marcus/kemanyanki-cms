<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Industry extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = ['icon','featured_image_id','display_order','is_active','workflow_status','created_by','approved_by','published_at'];
    protected function casts(): array { return ['is_active'=>'boolean','display_order'=>'integer','published_at'=>'datetime']; }

    public function featuredImage() { return $this->belongsTo(Media::class, 'featured_image_id'); }
    public function creator()       { return $this->belongsTo(User::class, 'created_by'); }

    public function scopePublished($q)
    {
        return $q->where('workflow_status','published')->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeOrdered($q) { return $q->orderBy('display_order'); }
}