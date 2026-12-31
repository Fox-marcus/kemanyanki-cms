<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceTranslation extends Model
{
    protected $fillable = ['service_id','language_code','title','slug','overview','description','scope','capabilities','seo_title','seo_description'];

    protected function casts(): array
    {
        return ['scope'=>'array','capabilities'=>'array'];
    }

    public function service() { return $this->belongsTo(Service::class); }
}