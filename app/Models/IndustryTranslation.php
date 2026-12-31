<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustryTranslation extends Model
{
    protected $fillable = ['industry_id','language_code','title','slug','short_description','description','seo_title','seo_description'];

    public function industry() { return $this->belongsTo(Industry::class); }
}