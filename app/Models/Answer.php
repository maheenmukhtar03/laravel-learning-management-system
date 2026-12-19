<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Answer extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'answers';
    protected $softDelete = true;
    protected $fillable = [
        'answer',
        'employee_display',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted_at',
    ];

    public function getAnswers()
    {
        return Answer::select('id','answer','employee_display')->paginate(config('constants.per_page'));
    }

    public function insertAnswer($data=array())
    {
        $feedbackAnswerId = Answer::insertGetId($data);
        return $feedbackAnswerId;
    }

    public function updateAnswerFlag($answerId, $visibilityFlag)
    {
        return Answer::where('id', $answerId)->update(['employee_display' => $visibilityFlag]);
    }

    public function getVisibleAnswers($columns=array())
    {
        return Answer::select($columns)->where(['employee_display'=>1])->get();
    }

    public function deleteAnswer($answerId)
    {
        $answer = self::where('id', $answerId)->first();

        if (!$answer) {
            return false; // Question not found
        }
        else
        {
            $answer->delete();
            return true; // Question deleted successfully
        }        
    }

    public function feedbackAnswerCount()
    {
        $feedbackAnswerCount = self::count();
        return $feedbackAnswerCount;
    }

    public function getEmployeeAnswers($columns)
    {
        return self::select($columns)->where(['employee_display'=>1])->get();
    }

}
