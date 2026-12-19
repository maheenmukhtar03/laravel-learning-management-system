<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoalApproval extends Model
{
    use HasFactory;
    protected $table = 'goal_approvals';

    public function user()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    // Define the relationship with GoalApprovalFeedback
    public function goalFeedbacks()
    {
        return $this->hasMany(GoalFeedback::class, 'goal_approval_id');
    }

    public function goalObjectives()
    {
        return $this->belongsTo(GoalObjective::class, 'goal_objective_id');
    }

}
