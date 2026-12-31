<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = [
        'template','workflow_status','created_by','updated_by','approved_by','published_by',
        'published_at','scheduled_at','is_homepage','display_order','is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_homepage'=>'boolean','is_active'=>'boolean',
            'display_order'=>'integer','published_at'=>'datetime','scheduled_at'=>'datetime',
        ];
    }

    public function creator()   { return $this->belongsTo(User::class, 'created_by'); }
    public function updater()   { return $this->belongsTo(User::class, 'updated_by'); }
    public function approver()  { return $this->belongsTo(User::class, 'approved_by'); }
    public function publisher() { return $this->belongsTo(User::class, 'published_by'); }

    public function scopePublished($q)
    {
        return $q->where('workflow_status','published')
                 ->whereNotNull('published_at')
                 ->where('published_at','<=',now());
    }
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeHomepage($q) { return $q->where('is_homepage', true); }
}