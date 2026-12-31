<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplicationNote extends Model
{
    protected $fillable = ['job_application_id','user_id','note','is_internal'];
    protected function casts(): array { return ['is_internal'=>'boolean']; }

    public function application() { return $this->belongsTo(JobApplication::class, 'job_application_id'); }
    public function user()        { return $this->belongsTo(User::class); }
}