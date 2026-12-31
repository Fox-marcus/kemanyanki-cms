<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectImage extends Model
{
    protected $fillable = ['project_id','media_id','caption','display_order'];
    protected function casts(): array { return ['display_order'=>'integer']; }

    public function project() { return $this->belongsTo(Project::class); }
    public function media()   { return $this->belongsTo(Media::class); }
}