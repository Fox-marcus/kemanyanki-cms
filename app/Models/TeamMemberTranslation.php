<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMemberTranslation extends Model
{
    protected $fillable = ['team_member_id','language_code','position','bio','seo_title','seo_description'];

    public function teamMember() { return $this->belongsTo(TeamMember::class); }
}