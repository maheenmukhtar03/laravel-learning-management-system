<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeedbackQuestion extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'feedback_questions';
    protected $softDelete = true;
    protected $fillable = [
        'question', 
        'employee_display',
        'feedback_type',
        'deleted_at',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];

    public function insertQuestion($data = array())
    {
        $feedbackQuestionId = FeedbackQuestion::insertGetId($data);
        return $feedbackQuestionId;
    }

    public function getQuestions()
    {
        return FeedbackQuestion::select('id','question','employee_display')->paginate(config('constants.per_page'));
    }

    public function updateQuestionVisibleFlag($questionId, $visibilityFlag)
    {
        return FeedbackQuestion::where('id', $questionId)->update(['employee_display' => $visibilityFlag]);
    }

    public function getEmployeeQuestions($columns=array())
    {
        return FeedbackQuestion::select($columns)->where(['employee_display'=>1])->get();
    }

    public function deleteQuestion($questionId)
    {
        $question = self::where('id', $questionId)->first();

        if (!$question) {
            return false; // Question not found
        }
        else
        {
            $question->delete();
            return true; // Question deleted successfully
        }        
    }

    public function feedbackQuestionCount()
    {
        $feedbackQuestionCount = self::count();
        return $feedbackQuestionCount;
    }
}
