<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancyTranslation extends Model
{
    protected $fillable = ['job_vacancy_id','language_code','title','slug','summary','description','responsibilities','qualifications','requirements','benefits','seo_title','seo_description'];

    protected function casts(): array
    {
        return ['responsibilities'=>'array','qualifications'=>'array','requirements'=>'array','benefits'=>'array'];
    }

    public function jobVacancy() { return $this->belongsTo(JobVacancy::class); }
}