<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GoalObjective;
use App\Models\MidYearReview;
use App\Models\MidYearFeedback;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;
use App\Http\Traits\Configuration\ConfigurationTrait;
use App\Models\Configuration;
use App\Models\GoalObjectiveUser;

class MidYearReviewController extends Controller
{
    use ConfigurationTrait;
    public function create(Request $request)
    {
        $data                   = array();
        $behavioural            = array();
        $functional             = array();
        $employeeData           = array();
        $assignedByData         = array();
        $midYearReviewId        = $midYearReviewStatusId = 0;
        $hodFinalAssessment     = '';
        $user                   = Auth::user();
        $employeeId             = $request->segment(2); //employee who submited the review

        $userId                 = $user->id;
        $assignedByData         = GoalObjectiveUser::where(['user_id'=>$userId])->first();
        $configurations         = $this->getConfigurations();
        $midYearEndDate         = Arr::get($configurations,'mid_year_review_end');
        $midYearEnd             = date('M, d, Y',strtotime(date('Y') . '-' . $midYearEndDate));
        
        $isLineManager =$isHod = $isHr =  $isEmployeeRoleTypeSet = false;
        
        if(!empty($employeeId)) // check review page for other users/employees
        {
            $hasAccess              = Helper::employeeHasAccess();
            $isLineManager          = in_array('manager', $hasAccess);
            $isHod                  = in_array('hod', $hasAccess);
            $isHr                   = in_array('hr', $hasAccess);
            $employeeData    = User::where(['id' => $employeeId])->first();
            $assignedByData  = GoalObjectiveUser::where(['user_id'=>$employeeId])->first();            
        }
        
        if($isLineManager || $isHod || $isHr )
        {
            $isEmployeeRoleTypeSet = true;
        }
       
        $params = array(
            'user'              => $user,
            'employeeId'        => $employeeId,
            'isLineManager'     => $isLineManager,
            'isHod'             => $isHod,
            'isHr'              => $isHr,
            'isEmployeeRoleTypeSet' => $isEmployeeRoleTypeSet,
            'isSubmitted'     => true, //becuase I want the pre submission condition
        );

       $midYearReviewObject                 = new MidYearReview; 
       //check review submitted
       $isReviewSubmitted                   = $midYearReviewObject->checkReviewSubmitted($params);
       if($isReviewSubmitted>0)
       {
            $reviewedMessage                    = "The review has already been submitted and in review process.";
            $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
            $data['isReviewSubmitted']          = $isReviewSubmitted;
            $data['reviewedMessage']            = $reviewedMessage;
            $data['user']                       = $user;
            $data['employeeData']               = $employeeData;
            $data['assignedByData']             = $assignedByData;
            $data['goalObjectivesDates']        = GoalObjective::all()->first();

            return view('midYearReview.reviewedMessage')->with($data);
       }
       else
       {
            $goalObjectiveObject                = new GoalObjective;
            $hodReviewsSignsOff                 = config('constants.hod_reviews_signs_off');
            $hrReviewStatuses                   = config('constants.hr_review');
            $params['isSubmitted']              = false;
       
            $goalObjectives                      = $goalObjectiveObject->getGoalObjectiveWithFeedback($params);
            
            if (!empty($goalObjectives->goals)) {
                foreach ($goalObjectives->goals as $row) {
                    // Loop through the midYearFeedbacks because it’s now a collection (array)
                    if (!empty($row['midYearFeedbacks'])) {
                        foreach ($row['midYearFeedbacks'] as $feedback) {
                            // Access the midYearReviewId from the feedback
                            $midYearReviewId = Arr::get($feedback, 'mid_year_review_id');
            
                            // Access the related midYearReview if it exists
                            if (!empty($feedback['midYearReview'])) {
                                $midYearReviewStatusId = Arr::get($feedback['midYearReview'], 'review_status_id');
                                $hodFinalAssessment = Arr::get($feedback['midYearReview'], 'hod_final_assessment');
                            }
                            
                            // Add logic to store or display feedback data if needed
                            $feedbackData[] = [
                                'midYearReviewId' => $midYearReviewId,
                                'midYearReviewStatusId' => $midYearReviewStatusId,
                                'hodFinalAssessment' => $hodFinalAssessment,
                            ];
                        }
                    }
            
                    // Check goal type and categorize into functional or behavioral
                    if (Arr::get($row, 'type') == config('constants.goal_type_key.functional_objectives_and_goals')) {
                        $functional[] = $row;
                    } else {
                        $behavioural[] = $row;
                    }
                }
            }       

            $data['goalObjectives']             = $goalObjectives;
            $data['functional']                 = $functional;
            $data['behavioural']                = $behavioural;
            $data['midYearReviewId']            = $midYearReviewId; 
            $data['midYearReviewStatusId']      = $midYearReviewStatusId;
            $data['hodFinalAssessment']         = $hodFinalAssessment;    
            $data['trackRemarks']               = config('constants.track_remarks');
            $data['hodReviewsSignsOff']         = $hodReviewsSignsOff;
            $data['hrReviewStatuses']           = $hrReviewStatuses;  
            $data['isLineManager']              = $isLineManager;
            $data['isHod']                      = $isHod;
            $data['isHr']                       = $isHr; 
            $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
            $data['user']                       = $user;
            $data['employeeData']               = $employeeData;
            $data['assignedByData']             = $assignedByData;
            $data['midYearEndDate']             = $midYearEnd;

            return view('midYearReview.create')->with($data);
       }
            
        
    }

    public function midYearSelfAssessmentReview(Request $request)
    {
       
        try 
        {
            $midYearFeedbackData              = array();
            $midYearFeedbackDatas             = array();
            
            $userId=0;
            if(!empty(Auth::user()->id))
            {
                $userId                    = Auth::user()->id;
            }

            $midYearReviewData['employee_id']             = $userId;
            $midYearReviewData['review_status_id']        = config('constants.review_status_id.employee_review_sumitted'); //1
            $midYearReviewId = MidYearReview::insertGetId($midYearReviewData);

            $selfRemarks                   = $request->input('self_remarks');
            
            if(!empty($selfRemarks))
            {
                foreach ($selfRemarks as $remark) 
                {
                    $goalId                                     = $remark['key'];
                    $selfRemark                                 = $remark['value'];

                    $midYearFeedbackData['mid_year_review_id']  = $midYearReviewId;
                    $midYearFeedbackData['goal_id']             = $goalId;
                    $midYearFeedbackData['self_assessment']     = $selfRemark;

                    $midYearFeedbackDatas[]                     = $midYearFeedbackData;
                }

                MidYearFeedback::insert($midYearFeedbackDatas);
            }

            return response()->json(['status' => true, 'message' => "Mid Year Review Submitted successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to Submit Mid Year Review. Error: " . $e->getMessage()]);
        }

        
    }

    public function midYearManagerReview(Request $request)
    {
        try 
        {
            $midYearFeedbackData              = array();

            $managerFeedbacks                 = $request->input('manager_feedback');
            $midYearReviewId                  = $request->input('mid_year_review_id');
            
            $userId=0;
            if(!empty(Auth::user()->id))
            {
                    $userId                   = Auth::user()->id;
            }

            $midYearReviewData['manager_id']              = $userId;
            $midYearReviewData['review_status_id']        = config('constants.review_status_id.manager_review_sumitted');;
           
            MidYearReview::where('id', $midYearReviewId)->update($midYearReviewData);

            if(!empty($managerFeedbacks))
            {
                foreach ($managerFeedbacks as $remark) 
                {
                    $goalId                                     = $remark['key'];
                    $managerFeedback                            = $remark['value'];

                    $midYearFeedbackData['mid_year_review_id']  = $midYearReviewId;
                    $midYearFeedbackData['goal_id']             = $goalId;
                    $midYearFeedbackData['manager_feedback']    = $managerFeedback;

                    MidYearFeedback::where(['mid_year_review_id'=> $midYearReviewId, 'goal_id'=>$goalId ])->update($midYearFeedbackData);   

                }

            }

            return response()->json(['status' => true, 'message' => "Mid Year Review Submitted successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to Submit Mid Year Review. Error: " . $e->getMessage()]);
        }
    }

    public function midYearHodReview(Request $request)
    {
       
        try 
        {
            $hodSignsOff                      = $request->input('hod_signs_off');
            $hodFinalAssessment               = $request->input('hod_final_assessment');
            $midYearReviewId                  = $request->input('mid_year_review_id');

            MidYearReview::where('id', $midYearReviewId)->update(['review_status_id' => $hodSignsOff,'hod_final_assessment'=>$hodFinalAssessment]);

            return response()->json(['status' => true, 'message' => "Mid Year Review Submitted successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to Submit Mid Year Review. Error: " . $e->getMessage()]);
        }
    }


    public function midYearHrReview(Request $request)
    {
       
        try 
        {
            $hrAssessment               = $request->input('hr_assessment');
            $midYearReviewId            = $request->input('mid_year_review_id');
            
            MidYearReview::where('id', $midYearReviewId)->update(['review_status_id' => $hrAssessment]);

            return response()->json(['status' => true, 'message' => "Mid Year Review Submitted successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to Submit Mid Year Review. Error: " . $e->getMessage()]);
        }
    }

}
