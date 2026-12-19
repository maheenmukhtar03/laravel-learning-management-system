<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MidYearFeedback extends Model
{
    use HasFactory;
    protected $table = 'mid_year_feedbacks';

    protected $fillable = [
        'mid_year_review_id', 'goal_id', 
        'self_assessment', 'manager_feedback'
    ];

    public function goal()
    {
        return $this->belongsTo(Goal::class, 'goal_id');
    }

    // Define the relationship with MidYearReview
    public function midYearReview()
    {
        return $this->belongsTo(MidYearReview::class, 'mid_year_review_id');
    }

    

}
