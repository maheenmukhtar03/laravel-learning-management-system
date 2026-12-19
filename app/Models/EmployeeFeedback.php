<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class EmployeeFeedback extends Model
{
    use HasFactory;
    protected $table = 'employee_feedback';
    protected $fillable = [
        'event_id', 
        'user_id',
        'question_id',
        'answer_id',
        'created_at',
    ];

    public function getEmployeeFeedback($eventId=0)
    {   
        $feedbackData = DB::table('employee_feedback')
        ->select(
            'employee_feedback.event_id',
            'employee_feedback.user_id',
            'employee_feedback.question_id',
            'employee_feedback.answer_id',
            'feedback_questions.id as feedback_question_id',
            'feedback_questions.question as question',
            'answers.id as answer_id',
            'answers.answer as answer',
            'users.name as username',
            'users.employee_id as employeecode'
        )
        ->join('feedback_questions', 'employee_feedback.question_id', '=', 'feedback_questions.id')
        ->join('answers', 'employee_feedback.answer_id', '=', 'answers.id')
        ->join('users','employee_feedback.user_id','=','users.id')
        ->where('employee_feedback.event_id', $eventId)->paginate(config('constants.per_page'));

        return $feedbackData;
    }
    
    public function insertEmployeeFeedback($data = array())
    {
        $feedbackId = EmployeeFeedback::insertGetId($data);
        return $feedbackId;
    }  
    
    public function feedbackSubmittedFlag($userId, $eventId)
    {
        $hasSubmittedFeedback = EmployeeFeedback::where('user_id', $userId)->where('event_id', $eventId)->exists();
        return $hasSubmittedFeedback;
    }
    
}
