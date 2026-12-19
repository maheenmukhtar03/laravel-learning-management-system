<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoalFeedback extends Model
{
    use HasFactory;

    protected $table = 'goal_feedbacks';
    
    public function goalApproval()
    {
        return $this->belongsTo(GoalApproval::class, 'goal_approval_id');
    }
}
