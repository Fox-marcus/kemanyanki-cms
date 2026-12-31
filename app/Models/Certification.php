<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certification extends Model
{
    use SoftDeletes;

    protected $fillable = ['name','slug','issuing_authority','certificate_number','issued_date','expiry_date','document_media_id','description','display_order','is_featured','workflow_status','is_published','created_by','approved_by','published_at'];
    protected function casts(): array { return ['issued_date'=>'date','expiry_date'=>'date','is_featured'=>'boolean','is_published'=>'boolean','display_order'=>'integer','published_at'=>'datetime']; }

    public function document() { return $this->belongsTo(Media::class, 'document_media_id'); }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeOrdered($q) { return $q->orderBy('display_order'); }
}