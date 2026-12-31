<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'job_vacancy_id','full_name','email','phone','address','cover_letter',
        'cv_path','cv_original_name','cv_mime_type','cv_size',
        'status','status_updated_at','status_updated_by','reference_number',
        'ip_address','user_agent','rejection_reason',
    ];

    protected function casts(): array
    {
        return ['status_updated_at'=>'datetime','cv_size'=>'integer'];
    }

    public function vacancy() { return $this->belongsTo(JobVacancy::class, 'job_vacancy_id'); }
    public function notes()   { return $this->hasMany(JobApplicationNote::class)->latest(); }
    public function statusUpdater() { return $this->belongsTo(User::class, 'status_updated_by'); }

    public function scopeByStatus($q, string $s) { return $q->where('status', $s); }
    public function scopeRecent($q) { return $q->orderByDesc('created_at'); }
}