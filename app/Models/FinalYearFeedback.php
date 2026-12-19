<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinalYearFeedback extends Model
{
    use HasFactory;
    protected $table = 'final_year_feedbacks';

    protected $fillable = [
        'final_year_review_id', 'goal_id', 'self_rating',
        'self_assessment','manager_rating', 'manager_feedback'
    ];

    public function goal()
    {
        return $this->belongsTo(Goal::class, 'goal_id');
    }

    // Define the relationship with FinalYearReview
    public function finalYearReview()
    {
        return $this->belongsTo(FinalYearReview::class, 'final_year_review_id');
    }

}
