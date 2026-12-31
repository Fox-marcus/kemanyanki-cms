<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = ['type','parent_id','display_order','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean','display_order'=>'integer']; }

    public function parent()   { return $this->belongsTo(Category::class, 'parent_id'); }
    public function children() { return $this->hasMany(Category::class, 'parent_id'); }
    public function news()     { return $this->hasMany(News::class); }
    public function projects() { return $this->hasMany(Project::class); }

    public function scopeOfType($q, string $type) { return $q->where('type', $type); }
    public function scopeActive($q) { return $q->where('is_active', true); }
}