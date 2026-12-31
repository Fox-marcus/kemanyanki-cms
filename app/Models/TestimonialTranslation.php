<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialTranslation extends Model
{
    protected $fillable = ['testimonial_id','language_code','content','seo_title','seo_description'];

    public function testimonial() { return $this->belongsTo(Testimonial::class); }
}