<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsTranslation extends Model
{
    protected $fillable = ['news_id','language_code','title','slug','excerpt','content','seo_title','seo_description'];

    public function news() { return $this->belongsTo(News::class); }
}