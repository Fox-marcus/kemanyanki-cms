<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['name','slug','description','display_order','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean','display_order'=>'integer']; }

    public function documents() { return $this->hasMany(Document::class); }

    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeOrdered($q) { return $q->orderBy('display_order'); }
}