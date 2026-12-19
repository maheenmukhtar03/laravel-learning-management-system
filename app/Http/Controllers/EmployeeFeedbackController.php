<?php

namespace App\Http\Controllers;

use App\Models\EmployeeFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\EmployeeFeedbackRequest;

class EmployeeFeedbackController extends Controller
{
    public function submitFeedback(EmployeeFeedbackRequest $request)
    {
        $EmployeeFeedbackObject = new EmployeeFeedback;
        $userId                 = Auth::user()->id;
        $eventId                = $request->input('event_id');
        if(!empty($request->input('question')))
            {
                foreach ($request->input('question') as $questionId => $answerId) {
                    $data = [
                        'event_id'      => $eventId,
                        'user_id'       => $userId,
                        'question_id'   => $questionId,
                        'answer_id'     => $answerId,
                    ];
                    
                    $feedbackId         = $EmployeeFeedbackObject->insertEmployeeFeedback($data);
                }
                if($feedbackId)
                {
                    return response()->json(['success' => true , 'message' => "Feedback has been submitted successfully!" ]);
                }
        }
    }

    public function index(Request $request)
    {
        
        $employeeFeedbackObject     = new EmployeeFeedback;

        $eventId                    = $request->route('eventId');
        $employeeFeedback           = $employeeFeedbackObject->getEmployeeFeedback($eventId);
        
        $data = [
            'employee_feedback' => $employeeFeedback,
        ];
        
        return view('events.employeeFeedback',$data);
    }
}
