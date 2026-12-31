<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = ['document_category_id','title','slug','description','file_media_id','external_url','is_public','requires_consent','download_count','display_order','workflow_status','is_published','created_by','approved_by','published_at'];
    protected function casts(): array { return ['is_public'=>'boolean','requires_consent'=>'boolean','is_published'=>'boolean','download_count'=>'integer','display_order'=>'integer','published_at'=>'datetime']; }

    public function category() { return $this->belongsTo(DocumentCategory::class, 'document_category_id'); }
    public function file()     { return $this->belongsTo(Media::class, 'file_media_id'); }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopePublic($q) { return $q->where('is_public', true); }
    public function scopeOrdered($q) { return $q->orderBy('display_order'); }
}