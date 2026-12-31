<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HseContentTranslation extends Model
{
    protected $fillable = ['hse_content_id','language_code','title','slug','description','content','seo_title','seo_description'];

    public function hseContent() { return $this->belongsTo(HseContent::class); }
}