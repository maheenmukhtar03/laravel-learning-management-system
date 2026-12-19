<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Answer;


class AnswersController extends Controller
{
    public function insertAnswers(Request $request)
    {
        try {
            $feedbackAnswerObject   = new Answer;
            $answers                = $request->input('answers');
            if (!empty($answers)) {
                foreach ($answers as $answer) {
                    // Assuming 'answer' is the column name in your database table
                    $data = [
                        'answer'          => $answer,
                    ];

                    $feedbackAnswerObject->insertAnswer($data);
                }
            }

            return response()->json(['success' => true, 'message' => "Feedback answers have been inserted successfully!"]);

        }
         
        catch (\Exception $e) 
        {
            return response()->json(['success' => false, 'message' => "Failed to insert feedback answers. Error: " . $e->getMessage()]);
        }
    }

    public function index()
    {
        $feedbackAnswerObject           = new Answer;
        $answers                        = $feedbackAnswerObject->getAnswers(); 
        $feedbackAnswerCount            = $feedbackAnswerObject->feedbackAnswerCount();

        $data = [
            'answers'                   => $answers,
            'feedback_answer_count'     => $feedbackAnswerCount,
        ];


        return view('events.feedbackAnswers', $data);

    }

    public function updateAnswerVisibility(Request $request)
    {
        try {
            $selectedAnswerIds      = $request['selectedAnswerIds'];
            $isChecked              = $request['isChecked'];
        
            // Your logic to update visibility flag using $eventDocumentId and $isChecked
            $visibilityFlag = $isChecked == 1 ? 1 : 0;
        
            // Update the user_visible flag in the database
            $feedbackAnswerObject   = new Answer;
            if(!empty($selectedAnswerIds)){

                foreach($selectedAnswerIds as $selectedAnswerId)
                {
                    $feedbackAnswerFlag     = $feedbackAnswerObject->updateAnswerFlag($selectedAnswerId, $visibilityFlag);
                }
                if ($feedbackAnswerFlag) {
                    return response()->json(['success' => true, 'message' => 'Visibility flag updated successfully']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to update visibility flag.']);
                }
            }
            else
            {
                return response()->json(['success' => false, 'message' => 'AnswerIds not found.']);
            }
        }

        catch (\Exception $e) 
        {
            return response()->json(['success' => false, 'message' => "Failed to update visibility flag. Error: " . $e->getMessage()]);
        }

    }

    public function destroy($answerId)
    {
        $feedbackAnswerObject   = new Answer;
        $result = $feedbackAnswerObject->deleteAnswer($answerId);
        if (!$result) {
            return response()->json(['message' => 'Answer not found.'], 404);
        }

        return response()->json(['message' => 'Answer deleted successfully.']);

    }
}
