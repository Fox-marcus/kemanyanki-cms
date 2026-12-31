<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inquiry extends Model
{
    use SoftDeletes;

    protected $fillable = ['full_name','company_name','email','phone','category','subject','message','status','assigned_to','responded_at','ip_address','user_agent'];
    protected function casts(): array { return ['responded_at'=>'datetime']; }

    public function notes()      { return $this->hasMany(InquiryNote::class)->latest(); }
    public function assignee()   { return $this->belongsTo(User::class, 'assigned_to'); }

    public function scopeByStatus($q, string $s) { return $q->where('status', $s); }
    public function scopeNew($q) { return $q->where('status', 'new'); }
    public function scopeRecent($q) { return $q->orderByDesc('created_at'); }
}