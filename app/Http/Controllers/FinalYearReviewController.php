<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GoalObjective;
use App\Models\FinalYearReview;
use App\Models\FinalYearFeedback;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;
use App\Http\Traits\Configuration\ConfigurationTrait;
use App\Models\Configuration;
use App\Models\GoalObjectiveUser;
use App\Models\MidYearReview;

class FinalYearReviewController extends Controller
{
    use ConfigurationTrait;
    public function create(Request $request)
    {
        $data                   = array();
        $behavioural            = array();
        $functional             = array();
        $employeeData           = array();
        $assignedByData         = array();
        $finalYearReviewId      = $finalYearReviewStatusId = 0;
        $hodFinalAssessment     = '';
        $user                   = Auth::user();
        $employeeId             = $request->segment(2); //employee who submited the review

        $userId                 = $user->id;
        $assignedByData         = GoalObjectiveUser::where(['user_id'=>$userId])->first();
        $configurations         = $this->getConfigurations();
        $finalYearEndDate       = Arr::get($configurations,'final_year_review_end');
        $finalYearEnd           = date('M, d, Y',strtotime(date('Y') . '-' . $finalYearEndDate));
        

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
            //'isSubmitted'     => false, //becuase I want the post submission condition
            'reviewStatusId'  => config('constants.review_status_id.hr_review_sumitted'),

        );

        //check mid year review submitted Todo in middleware
        $midYearReviewObject = new MidYearReview;
        $isMidYearReviewSubmittied       = $midYearReviewObject->checkReviewSubmitted($params);
        if($isMidYearReviewSubmittied === 0)
        {
            $reviewedMessage                    = "Mid-year review must be submitted to access the final year review.";
            $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
            $data['isMidYearReviewSubmittied']  = $isMidYearReviewSubmittied;
            $data['reviewedMessage']            = $reviewedMessage;
            $data['user']                       = $user;
            $data['employeeData']               = $employeeData;
            $data['assignedByData']             = $assignedByData;
            $data['goalObjectivesDates']        = GoalObjective::all()->first();

           return view('finalYearReview.incompleteMessage')->with($data);
        }
        
       $finalYearReviewObject                  = new FinalYearReview; 
       $params['isSubmitted']                  = true;
       //check review submitted
       $isReviewSubmitted                      = $finalYearReviewObject->checkFinalReviewSubmitted($params);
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

           return view('finalYearReview.reviewedMessage')->with($data);
       }
       
       else
       {
            $goalObjectiveObject                = new GoalObjective;
            $hodReviewsSignsOff                 = config('constants.hod_reviews_signs_off');
            $hrReviewStatuses                   = config('constants.hr_review');
            $params['isSubmitted']              = false; //becuase I want the pre submission condition
            $goalObjectives                      = $goalObjectiveObject->getGoalObjectiveWithFeedbackForFinalYear($params);
            
            if (!empty($goalObjectives->goals)) {
                foreach ($goalObjectives->goals as $row) {
                    if (!empty($row['finalYearFeedbacks'])) {
                        foreach ($row['finalYearFeedbacks'] as $feedback) {

                            $finalYearReviewId = Arr::get($feedback, 'final_year_review_id');
            

                            if (!empty($feedback['finalYearReview'])) {
                                $finalYearReviewStatusId = Arr::get($feedback['finalYearReview'], 'review_status_id');
                                $hodFinalAssessment = Arr::get($feedback['finalYearReview'], 'hod_final_assessment');
                            }
                            
                            // Add logic to store or display feedback data if needed
                            $feedbackData[] = [
                                'finalYearReviewId' => $finalYearReviewId,
                                'finalYearReviewStatusId' => $finalYearReviewStatusId,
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
            else
            {
                $reviewedMessage                    = "The review is not yet available.";
                $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
                $data['reviewedMessage']            = $reviewedMessage;
                $data['user']                       = $user;
                $data['employeeData']               = $employeeData;
                $data['assignedByData']             = $assignedByData;
                $data['goalObjectivesDates']        = GoalObjective::all()->first();
                return view('finalYearReview.reviewedMessage')->with($data);
            }

        
            $data['goalObjectives']             = $goalObjectives;
            $data['functional']                 = $functional;
            $data['behavioural']                = $behavioural;
            $data['finalYearReviewId']          = $finalYearReviewId;
            $data['hodFinalAssessment']         = $hodFinalAssessment; 
            $data['finalYearReviewStatusId']    = $finalYearReviewStatusId;
            $data['hodReviewsSignsOff']         = $hodReviewsSignsOff;
            $data['hrReviewStatuses']           = $hrReviewStatuses;  
            $data['isLineManager']              = $isLineManager;
            $data['isHod']                      = $isHod;
            $data['isHr']                       = $isHr; 
            $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
            $data['user']                       = $user;
            $data['employeeData']               = $employeeData;
            $data['assignedByData']             = $assignedByData;
            $data['finalYearEndDate']           = $finalYearEnd;


            return view('finalYearReview.create')->with($data);
       }
            
        
    }

    public function finalYearSelfAssessmentReview(Request $request)
    {
       
        try 
        {
            $finalYearFeedbackData              = array();
            $finalYearFeedbackDatas             = array();
            
            $userId=0;
            if(!empty(Auth::user()->id))
            {
                $userId                         = Auth::user()->id;
            }

            $finalYearReviewData['employee_id']             = $userId;
            $finalYearReviewData['review_status_id']        = config('constants.review_status_id.employee_review_sumitted'); //1
            $finalYearReviewId = FinalYearReview::insertGetId($finalYearReviewData);

            $selfAssessment                        = $request->input('self_assessment');
            $selfRating                            = $request->input('self_rating');

            // Index self_rating by key for quicker lookup
            $selfRatingIndexed = [];
            if(!empty($selfRating))
            {
                foreach ($selfRating as $rating) 
                {
                    $selfRatingIndexed[$rating['key']] = $rating['value'];
                }
            }
            
            if(!empty($selfAssessment))
            {
                foreach ($selfAssessment as $remark) 
                {
                    $goalId                                     = $remark['key'];
                    $selfRemark                                 = $remark['value'];

                    $finalYearSelfRating =0;
                    if(!empty($selfRatingIndexed[$goalId]))
                    {
                        $finalYearSelfRating = $selfRatingIndexed[$goalId];
                    }

                    $finalYearFeedbackData['final_year_review_id']  = $finalYearReviewId;
                    $finalYearFeedbackData['goal_id']             = $goalId;
                    $finalYearFeedbackData['self_assessment']     = $selfRemark;

                     // Get the corresponding rating from indexed array
                     $finalYearFeedbackData['self_rating']        = $finalYearSelfRating;

                    $finalYearFeedbackDatas[]                     = $finalYearFeedbackData;
                }

                FinalYearFeedback::insert($finalYearFeedbackDatas);
            }

            return response()->json(['status' => true, 'message' => "Final Year Review Submitted successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to Submit Final Year Review. Error: " . $e->getMessage()]);
        }

        
    }

    public function finalYearManagerReview(Request $request)
    {
        try 
        {
            $finalYearFeedbackData              = array();

            $managerFeedbacks                   = $request->input('manager_feedback');
            $managerRating                      = $request->input('manager_rating');
            $finalYearReviewId                  = $request->input('final_year_review_id');
            
            $userId=0;
            if(!empty(Auth::user()->id))
            {
                    $userId                   = Auth::user()->id;
            }

            $finalYearReviewData['manager_id']              = $userId;
            $finalYearReviewData['review_status_id']        = config('constants.review_status_id.manager_review_sumitted');;
           
            FinalYearReview::where('id', $finalYearReviewId)->update($finalYearReviewData);

            if(!empty($managerFeedbacks))
            {
                 // Index self_rating by key for quicker lookup
                $managerRatingIndexed = [];
                if(!empty($managerRating))
                {
                    foreach ($managerRating as $rating) 
                    {
                        $managerRatingIndexed[$rating['key']] = $rating['value'];
                    }
                }
                
                foreach ($managerFeedbacks as $remark) 
                {
                    $goalId                                         = $remark['key'];
                    $managerFeedback                                = $remark['value'];

                    $finalYearManagerRating =0;
                    if(!empty($managerRatingIndexed[$goalId]))
                    {
                        $finalYearManagerRating = $managerRatingIndexed[$goalId];
                    }

                    $finalYearFeedbackData['final_year_review_id']  = $finalYearReviewId;
                    $finalYearFeedbackData['goal_id']               = $goalId;
                    $finalYearFeedbackData['manager_rating']        = $finalYearManagerRating;
                    $finalYearFeedbackData['manager_feedback']      = $managerFeedback;

                    FinalYearFeedback::where(['final_year_review_id'=> $finalYearReviewId, 'goal_id'=>$goalId ])->update($finalYearFeedbackData);   
                }

            }

            return response()->json(['status' => true, 'message' => "Final Year Review Submitted successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to Submit Final Year Review. Error: " . $e->getMessage()]);
        }
    }

    public function finalYearHodReview(Request $request)
    {
       
        try 
        {
            $hodSignsOff                      = $request->input('hod_signs_off');
            $hodFinalAssessment               = $request->input('hod_final_assessment');
            $finalYearReviewId                = $request->input('final_year_review_id');

            FinalYearReview::where('id', $finalYearReviewId)->update(['review_status_id' => $hodSignsOff,'hod_final_assessment'=>$hodFinalAssessment]);

            return response()->json(['status' => true, 'message' => "Final Year Review Submitted successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to Submit Final Year Review. Error: " . $e->getMessage()]);
        }
    }


    public function finalYearHrReview(Request $request)
    {
       
        try 
        {
            $hrAssessment               = $request->input('hr_assessment');
            $finalYearReviewId          = $request->input('final_year_review_id');
            
            FinalYearReview::where('id', $finalYearReviewId)->update(['review_status_id' => $hrAssessment]);

            return response()->json(['status' => true, 'message' => "Final Year Review Submitted successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to Submit Final Year Review. Error: " . $e->getMessage()]);
        }
    }
}
