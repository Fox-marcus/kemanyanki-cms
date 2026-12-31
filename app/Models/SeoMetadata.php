<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMetadata extends Model
{
    protected $table = 'seo_metadata';

    protected $fillable = [
        'seoable_type', 'seoable_id', 'language_code',
        'meta_title', 'meta_description', 'meta_keywords',
        'canonical_url', 'og_title', 'og_description', 'og_image',
        'twitter_card', 'robots', 'structured_data',
    ];

    protected function casts(): array
    {
        return ['structured_data' => 'array'];
    }

    public function seoable()
    {
        return $this->morphTo();
    }
}
