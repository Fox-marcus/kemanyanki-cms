<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = ['name','logo_media_id','website','description','type','display_order','is_featured','is_published','created_by','approved_by','published_at'];
    protected function casts(): array { return ['is_featured'=>'boolean','is_published'=>'boolean','display_order'=>'integer','published_at'=>'datetime']; }

    public function logo()     { return $this->belongsTo(Media::class, 'logo_media_id'); }
    public function projects() { return $this->hasMany(Project::class); }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeOfType($q, string $type) { return $q->where('type', $type); }
    public function scopeOrdered($q) { return $q->orderBy('display_order'); }
}