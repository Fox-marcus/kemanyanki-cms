<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectTranslation extends Model
{
    protected $fillable = ['project_id','language_code','title','slug','short_description','description','client_name_display','seo_title','seo_description'];

    public function project() { return $this->belongsTo(Project::class); }
}