<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMember extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = ['name','slug','photo_media_id','email','phone','linkedin_url','is_leadership','display_order','workflow_status','is_published','created_by','approved_by','published_at'];
    protected function casts(): array { return ['is_leadership'=>'boolean','is_published'=>'boolean','display_order'=>'integer','published_at'=>'datetime']; }

    public function photo() { return $this->belongsTo(Media::class, 'photo_media_id'); }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeLeadership($q) { return $q->where('is_leadership', true); }
    public function scopeOrdered($q)    { return $q->orderBy('display_order'); }
}