<?php
namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobVacancy extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = [
        'reference_code','department','location','employment_type','application_deadline',
        'display_order','is_featured','workflow_status','is_published',
        'created_by','updated_by','approved_by','published_by','published_at','scheduled_at',
    ];

    protected function casts(): array
    {
        return ['application_deadline'=>'date','is_featured'=>'boolean','is_published'=>'boolean','display_order'=>'integer','published_at'=>'datetime','scheduled_at'=>'datetime'];
    }

    public function applications() { return $this->hasMany(JobApplication::class); }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->where('workflow_status','published')->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function scopeOpen($q)
    {
        return $q->where(function($w){ $w->whereNull('application_deadline')->orWhere('application_deadline','>=',now()->toDateString()); });
    }
    public function scopeOrdered($q) { return $q->orderBy('display_order'); }
}