<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflow extends Model
{
    protected $fillable = [
        'workflowable_type', 'workflowable_id', 'status',
        'submitted_by', 'submitted_at',
        'reviewed_by', 'reviewed_at', 'review_comments',
        'approved_by', 'approved_at',
        'published_by', 'published_at',
        'rejected_by', 'rejected_at', 'rejection_reason',
        'scheduled_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'published_at' => 'datetime',
            'rejected_at' => 'datetime',
            'scheduled_at' => 'datetime',
        ];
    }

    public function workflowable()
    {
        return $this->morphTo();
    }

    public function submitter() { return $this->belongsTo(User::class, 'submitted_by'); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
    public function publisher() { return $this->belongsTo(User::class, 'published_by'); }
    public function rejecter() { return $this->belongsTo(User::class, 'rejected_by'); }
}
