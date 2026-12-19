<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\FeedbackQuestion;
use App\Models\FeedbackType;
use Illuminate\Http\Request;
use App\Http\Requests\FeedbackQuestionRequest;
use Illuminate\Support\Facades\Auth;


class FeedbackQuestionsController extends Controller
{

    public function index()
    {
        $feedbackQuestionObject         = new FeedbackQuestion;
        $feedbackAnswerObject           = new Answer;
        $questions                      = $feedbackQuestionObject->getQuestions(); 
        $feedbackQuestionCount          = $feedbackQuestionObject->feedbackQuestionCount();
        $columns                        = array('id','answer','employee_display');
        $answers                        = $feedbackAnswerObject->getVisibleAnswers($columns);

        $data = [
            'questions'                 => $questions,
            'feedback_question_count'   => $feedbackQuestionCount,
            'answers'                   => $answers,
        ];


        return view('events.feedbackTab', $data);

    }



    public function insertQuestion(Request $request)
    {
        try {
            $feedbackQuestionObject = new FeedbackQuestion;
            $questions              = $request->input('questions');
            $userId                 = Auth::user()->id;
            if (!empty($questions)) {
                foreach ($questions as $question) {
                    // Assuming 'question' is the column name in your database table
                    $data = [
                        'question'      => $question,
                        'created_by'    => $userId,
                    ];

                    $feedbackQuestionObject->insertQuestion($data);
                }
            }

            return response()->json(['success' => true, 'message' => "Feedback questions have been inserted successfully!"]);

        }
         
        catch (\Exception $e) 
        {
            return response()->json(['success' => false, 'message' => "Failed to insert feedback questions. Error: " . $e->getMessage()]);
        }
    }

    public function updateQuestionVisibility(Request $request)
    {

        try {
            $selectedQuestionIds        = $request['selectedQuestionIds'];
            $isChecked                  = $request['isChecked'];
        
            // Your logic to update visibility flag using $eventDocumentId and $isChecked
            $visibilityFlag = $isChecked == 1 ? 1 : 0;
        
            // Update the user_visible flag in the database
            $employeeFeedbackObject = new FeedbackQuestion;
            if(!empty($selectedQuestionIds)){
                foreach($selectedQuestionIds as $selectedQuestionId)
                {
                    $feedbackQuestionFlag   = $employeeFeedbackObject->updateQuestionVisibleFlag($selectedQuestionId, $visibilityFlag);
                }
                if ($feedbackQuestionFlag) {
                    return response()->json(['success' => true, 'message' => 'Visibility flag updated successfully']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to update visibility flag.']);
                }
            }
            else
            {
                return response()->json(['success' => false, 'message' => 'QuestionIds not found!']);
            }
            
        }

        catch (\Exception $e) 
        {
            return response()->json(['success' => false, 'message' => "Failed to update visibility flag. Error: " . $e->getMessage()]);
        }
    }

    public function destroy($questionId)
    {
        $feedbackQuestionObject = new FeedbackQuestion();
        $result = $feedbackQuestionObject->deleteQuestion($questionId);
        if (!$result) {
            return response()->json(['message' => 'Question not found.'], 404);
        }

        return response()->json(['message' => 'Question deleted successfully.']);

    }

}
