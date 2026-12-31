<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityAssuranceTranslation extends Model
{
    protected $fillable = ['quality_assurance_id','language_code','title','slug','description','content','seo_title','seo_description'];

    public function qualityAssurance() { return $this->belongsTo(QualityAssurance::class); }
}