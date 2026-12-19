<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\FinalYearReview;
use Illuminate\Http\Request;
use App\Models\Goal;
use App\Models\GoalApproval;
use App\Models\GoalFeedback;
use App\Models\GoalObjective;
use App\Models\GoalObjectiveUser;
use App\Models\MidYearReview;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class GoalController extends Controller
{
    public function index(Request $request)
    {
        $goalsObject                = new Goal;
        $goalObjectiveId            = $request->route('goal');
        $goals                      = $goalsObject->show($goalObjectiveId);
        $goalObjectiveObject        = new GoalObjective;
        $goalObjectivesById         = $goalObjectiveObject->goalObjectivesById($goalObjectiveId);
        $params['goalObjectiveId']  = $goalObjectiveId;
        $midYearReviewObject        = new MidYearReview;
        $user                       = Auth::user();
        $hasAccess                  = Helper::employeeHasAccess();
        $isLineManager              = in_array('manager', $hasAccess);
        $isHod                      = in_array('hod', $hasAccess);
        $isHr                       = in_array('hr', $hasAccess);

        $createdBy                  = GoalObjective::where(['id'=>$goalObjectiveId])->value('created_by');
        $userId                     = $user->id;
        $tabVisible                 = false;
        if($userId == $createdBy)
        {
            $tabVisible = true;
        }
        
        $params['assignedBy']       = null;

        if($isLineManager)
        {
            $params['assignedBy']       = Auth::user()->id;
        }

        $params['isLineManager']    = $isLineManager ;
        $params['isHod']            = $isHod ;
        $params['isHr']             = $isHr ;
        $params['isSubmitted']      = false; //becuase I want the pre submission condition
        $reviewStatusId             = Helper::getReviewIdByEmployeeRoleType($params);
        $params['reviewStatusId']   = $reviewStatusId;
        $midYearReviews             = $midYearReviewObject->midYearReviewByGoalObjectiveId($params);
        $finalYearReviewObject      = new FinalYearReview;
        $finalYearReviews           = $finalYearReviewObject->finalYearReviewByGoalObjectiveId($params);
        $goalStatusId               = Helper::getGoalStatusIdByEmployeeRoleType($params);
        $params['goalStatusId']     = $goalStatusId;
        $goalStatus                 = GoalObjective::where(['id'=>$goalObjectiveId])->value('goal_status_id');        

        $hasAccess = Helper::employeeHasAccess();
        $hodManager  = [
            0 => "hod",
            1 => "manager"
        ];

        $approvalTabVisible = false;

        if (count($hasAccess) === 1 && in_array('manager', $hasAccess)) 
        {
            $approvalTabVisible = false; 
        } 
        else if ($hasAccess == $hodManager)
        {
            $approvalTabVisible = true; 
        }
        else
        {
            $approvalTabVisible = true;
        }

        $goalObjectives             = $goalObjectiveObject->allGoalObjectives();

        $data = 
        [
            'allGoals'          => $goals,
            'goalObjectiveId'   => $goalObjectiveId,
            'goalObjectives'    => $goalObjectives,
            'midYearReviews'    => $midYearReviews,
            'isLineManager'     => $isLineManager,
            'isHod'             => $isHod,
            'isHr'              => $isHr,
            'finalYearReviews'  => $finalYearReviews,
            'goalObjectives'    => $goalObjectives,
            'goalObjectivesById'=> $goalObjectivesById,
            'tabVisible'        => $tabVisible,
            'approvalTabVisible'=> $approvalTabVisible,
        ];
        return view('goals.edit-goals')->with($data);
    }

    public function goalsForm(Request $request)
    {
        $goalObjectiveId = $request->route('goal');
        $data = [
            'goalObjectiveId' => $goalObjectiveId,
        ];
        return view('goals.add-goals')->with($data);
    }

    public function goalsPerform(Request $request)
    {
        $goalObjectiveId        = $request->input('goal_objective_id');
        $goalTitles             = $request->input('goalTitle');
        $goalTypes              = $request->input('goalType');
        $goalWeightages         = $request->input('goalWeightage');
        $goals                  = $request->input('goalDetails');

        if (!empty($goalObjectiveId) && !empty($goals)) {
            foreach ($goals as $key => $goalDetail) {
                if (!empty($goalDetail) && !empty($goalTitles[$key]) && !empty($goalTypes[$key]) && !empty($goalWeightages[$key])) {
                    $goalData[] = [
                        'goal_objective_id' => $goalObjectiveId,
                        'title'             => $goalTitles[$key],
                        'type'              => $goalTypes[$key],
                        'weightage'         => $goalWeightages[$key],
                        'description'       => $goalDetail,
                    ];
                }
            }
            
            if (!empty($goalData)) {
                $goalObject = new Goal;
                $inserted   = $goalObject->insert($goalData); 

                if ($inserted) {
                    return response()->json(['success' => true, 'message' => "Goals set successfully!"]);
                } else {
                    return response()->json(['error' => false, 'message' => "Goals could not be set!"]);
                }
            }
        }    
    }

    public function destroy(Request $request)
    {
        $goalId = $request->route('id');
        $deleted = Goal::where(['id'=>$goalId])->delete();
        if($deleted)
        {
            return redirect()->back()->with('success', 'Goal deleted successfully');
        }
        else
        {
            return redirect()->back()->with(['error' =>"Unable to delete goal. Please try again!"]);
        }
    }

    public function editGoalForm(Request $request)
    {
        $goalId = $request->route('id');
        $goalObject = new Goal;
        $goal = $goalObject->getGoalById($goalId);
        $data = [
            'goalId'    => $goalId,
            'goal'      => $goal,
        ];
        return view('goals.edit-task')->with($data);
    }

    public function editGoalPerform(Request $request)
    {
        $goalObject     = new Goal;
        $title          = $request->input('goal_title');
        $goalType       = $request->input('goal_type');
        $goalWeightage  = $request->input('goal_weightage');
        $details        = $request->input('details');
        $goalId         = $request->input('goal_id');

        $data = [
            'title'        => $title,
            'type'         => $goalType,
            'weightage'    => $goalWeightage,
            'description'  => $details,
        ];

        $updated = $goalObject->updateGoal($goalId,$data);
        if($updated)
        {
            return redirect()->route('goals.edit', $goalId)->with('success', 'Goal updated successfully');
        }
        else
        {
            return redirect()->route('goals.edit', $goalId)->with(['error' =>"Unable to update goal. Please try again!"]);
        }
    }

    public function goalApprovalForm(Request $request)
    {
        $data                   = array();
        $behavioural            = array();
        $functional             = array();
        $employeeData           = array();
        $assignedByData         = array();
        $goalId                 = '';
        $goalStatusId           = $goalApprovalId = 0;
        $hodFeedback            = '';
        $employeeFeedback       = '';
        $employeeId             = $request->segment(2); //employee who submited the review
        
        $user                   = Auth::user();
        $userId                 = $user->id;
        $assignedByData         = GoalObjectiveUser::where(['user_id'=>$userId])->first();

        $isLineManager = $isHod = $isHr =  $isEmployeeRoleTypeSet = false;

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
            'isHod'             => $isHod,
            'isHr'              => $isHr,
            'isEmployeeRoleTypeSet' => $isEmployeeRoleTypeSet,
            'isSubmitted'     => true, //becuase I want the pre submission condition
        );

        $goalObjectivesObject = new GoalObjective;

        $isGoalObjectiveApproved  = $goalObjectivesObject->checkGoalObjectiveApproved($params);

        if($isGoalObjectiveApproved>0 || $isLineManager)
        {
            $approvedMessage                    = "The goal approval has already been submitted and in review process.";
            $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
            $data['isGoalObjectiveApproved']    = $isGoalObjectiveApproved;
            $data['approvedMessage']            = $approvedMessage;
            $data['user']                       = $user;
            $data['employeeData']               = $employeeData;
            $data['assignedByData']             = $assignedByData;
            $data['goalObjectivesDates']        = GoalObjective::select('start_date','end_date')->first();

            return view('goals.goalApproved')->with($data);
        }
        else
        {

            $params['isSubmitted']              = false;
            $goalObjectives = $goalObjectivesObject->getGoalObjectivesWithApprovals($params);

            if(!empty($goalObjectives->goals))
            {
                foreach($goalObjectives->goals as $row)
                {   
                    if(Arr::get($row,'type') == config('constants.goal_type_key.functional_objectives_and_goals')) //f
                    {
                        $functional[] = $row;
                    }
                    else{
                        $behavioural[] = $row;
                    }
                }           
            }

            if (!empty($goalObjectives->goalApprovals)) {
                $goalApprovals = $goalObjectives->goalApprovals;

                // Loop through goal approvals (if you have multiple)
                foreach ($goalApprovals as $goalApproval) {
                    // Access the goal approval ID
                    $goalApprovalId = $goalApproval->id;

                    // Loop through associated goal feedbacks
                    if (!empty($goalApproval->goalFeedbacks)) {
                        foreach ($goalApproval->goalFeedbacks as $goalFeedback) {
                            // Access the feedback data
                            $employeeFeedback = $goalFeedback->employee_feedback;
                            $hodFeedback = $goalFeedback->hod_feedback;

                            // You can use these variables for whatever logic you need
                            // For example, you can store the feedback data in arrays or perform some other actions
                        }
                    }
                }
            }

            $goalStatusId                       = Arr::get($goalObjectives,'goal_status_id');
            $hodReviewsSignsOff                 = config('constants.hod_approvals_signs_off');
            $hrReviewStatuses                   = config('constants.hr_approval');
            $data['hodReviewsSignsOff']         = $hodReviewsSignsOff;
            $data['hrReviewStatuses']           = $hrReviewStatuses;  
            $data['goalApprovalRemarks']        = config('constants.employee_approval_remarks');
            $data['functional']                 = $functional;
            $data['behavioural']                = $behavioural;
            $data['isHod']                      = $isHod;
            $data['isHr']                       = $isHr; 
            $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
            $data['user']                       = $user;
            $data['assignedByData']             = $assignedByData;
            $data['employeeData']               = $employeeData;
            $data['goalObjectives']             = $goalObjectives;
            $data['goalApprovalId']             = $goalApprovalId;
            $data['hodFeedback']                = $hodFeedback;
            $data['employeeFeedback']           = $employeeFeedback;
            $data['goalStatusId']               = $goalStatusId;

            return view('goals.approve-goals')->with($data);
        }
    }

    public function employeeGoalApprove(Request $request)
    {
       
        try 
        {
            $goalData              = array();
            $feedbackData          = array();
            
            $userId=0;
            if(!empty(Auth::user()->id))
            {
                $userId                    = Auth::user()->id;
            }

            $goalData['employee_id']             = $userId;
            $goalData['goal_objective_id']       = $request->input('goal_objective_id');
            $goalApprovalId                      = GoalApproval::insertGetId($goalData);

            $employeeFeedback                    = $request->input('employee_remarks');
            $feedbackData['employee_feedback']   = $employeeFeedback;
            $feedbackData['goal_approval_id']    = $goalApprovalId;
            
            GoalFeedback::insert($feedbackData);

            $goalApproval   = $request->input('goal_approval');
            $goalObjectiveData['goal_status_id']    = config('constants.goal_status_id.employee_approved'); //2
            $goalObjectiveObject                    = new GoalObjective;
            $goalObjectiveId                        = $request->input('goal_objective_id');
            $goalObjectiveData['goal_objective_id'] = $goalObjectiveId;
            $goalObjectiveUserCount                 = GoalObjectiveUser::where(['goal_objective_id'=>$goalObjectiveId])->count();
            $goalApprovalCount                      = GoalApproval::where(['goal_objective_id'=>$goalObjectiveId])->count();

            if($goalObjectiveUserCount === $goalApprovalCount)
            {
                $updatedGoalStatus                      = $goalObjectiveObject->updateGoalStatus($goalObjectiveData);
            }
            
            return response()->json(['status' => true, 'message' => "Goals Approved successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to approve goals. Error: " . $e->getMessage()]);
        }

        
    }

    public function hodGoalApprove(Request $request)
    {
       
        try 
        {
            $hodSignsOff                     = $request->input('hod_signs_off');
            $hod_feedback                    = $request->input('hod_feedback');
            $goalApprovalId                  = $request->input('goal_approval_id');
            $goalObjectiveId                 = $request->input('goal_objective_id');

            $feedbackData['hod_feedback']    = $hod_feedback;
            // $feedbackData['goal_approval_id'] = $goalApprovalId;

            $feedbackInserted = GoalObjective::where('id', $goalObjectiveId)->update(['hod_feedback'=>$hod_feedback]);
            
            $goalStatusId    = config('constants.goal_status_id.hod_approved'); //3
            $goalObjectiveObject         = new GoalObjective;
            $params['goal_objective_id'] = $goalObjectiveId;
            $params['goal_status_id']    = $goalStatusId;
            $goalStatusIdUpdate          = $goalObjectiveObject->updateGoalStatus($params);

            return response()->json(['status' => true, 'message' => "Goals Approved successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to approve goals. Error: " . $e->getMessage()]);
        }
    }


    public function hrGoalApprove(Request $request)
    {
       
        try 
        {
            $goalStatusId                    = $request->input('hr_assessment');
            $goalApprovalId                  = $request->input('goal_approval_id');
            $goalObjectiveId                 = $request->input('goal_objective_id');

            $goalObjectiveObject         = new GoalObjective;
            $params['goal_objective_id'] = $goalObjectiveId;
            $params['goal_status_id']    = $goalStatusId;
            $goalStatusIdUpdate          = $goalObjectiveObject->updateGoalStatus($params);
            
            return response()->json(['status' => true, 'message' => "Goals Approved successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to approve goals. Error: " . $e->getMessage()]);
        }
    }

    public function goalApprovalIndex()
    {
        return view('goals.goalApprovalIndex');
    }

    public function hodGoalApprovalForm(Request $request)
    {
        $data                   = array();
        $behavioural            = array();
        $functional             = array();
        $employeeData           = array();
        $assignedByData         = array();
        $goalId                 = '';
        $goalStatusId           = 0;
        $hodFeedback            = '';
        $goalObjectiveId        = $request->segment(2);
        $user                   = Auth::user();
        $userId                 = $user->id;
        $assignedByData         = GoalObjectiveUser::where(['user_id'=>$userId])->first();

        $isHod = $isHr =  $isEmployeeRoleTypeSet = false;
        $hasAccess              = Helper::employeeHasAccess();
        $isHod                  = in_array('hod', $hasAccess);
        $isHr                   = in_array('hr', $hasAccess);

        if($isHod || $isHr )
        {
            $isEmployeeRoleTypeSet = true;
        }
        
        $params = array(
            'user'              => $user,
            'isHod'             => $isHod,
            'isHr'              => $isHr,
            'isEmployeeRoleTypeSet' => $isEmployeeRoleTypeSet,
            'isSubmitted'     => true, //becuase I want the pre submission condition
            'goalObjectiveId' => $goalObjectiveId,
        );

        $goalObjectivesObject = new GoalObjective;

        $isGoalObjectiveApproved  = $goalObjectivesObject->checkGoalObjectiveApproved($params);

        if($isGoalObjectiveApproved>0)
        {
            $approvedMessage                    = "The goal approval has already been submitted and in review process.";
            $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
            $data['isGoalObjectiveApproved']    = $isGoalObjectiveApproved;
            $data['approvedMessage']            = $approvedMessage;
            $data['user']                       = $user;
            $data['employeeData']               = $employeeData;
            $data['assignedByData']             = $assignedByData;
            $data['goalObjectivesDates']        = GoalObjective::select('start_date','end_date')->first();

            return view('goals.goalApproved')->with($data);
        }
        else
        {

            $params['isSubmitted']              = false;
            $goalObjectives = $goalObjectivesObject->getGoalObjectivesWithApprovals($params);

            if(!empty($goalObjectives))
            {
                if(!empty($goalObjectives->goals))
                {
                    foreach($goalObjectives->goals as $row)
                    {   
                        if(Arr::get($row,'type') == config('constants.goal_type_key.functional_objectives_and_goals')) //f
                        {
                            $functional[] = $row;
                        }
                        else{
                            $behavioural[] = $row;
                        }
                    }           
                }
                $hodFeedback = $goalObjectives->hod_feedback;
            }
            else
            {
                $approvedMessage                    = "The goal is not yet available.";
                $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
                $data['isGoalObjectiveApproved']    = $isGoalObjectiveApproved;
                $data['approvedMessage']            = $approvedMessage;
                $data['user']                       = $user;
                $data['employeeData']               = $employeeData;
                $data['assignedByData']             = $assignedByData;
                $data['goalObjectivesDates']        = GoalObjective::select('start_date','end_date')->first();

                return view('goals.goalApproved')->with($data);
            }
            

            $goalStatusId                       = Arr::get($goalObjectives,'goal_status_id');
            $hodReviewsSignsOff                 = config('constants.hod_approvals_signs_off');
            $hrReviewStatuses                   = config('constants.hr_approval');
            $data['hodReviewsSignsOff']         = $hodReviewsSignsOff;
            $data['hrReviewStatuses']           = $hrReviewStatuses;  
            $data['goalApprovalRemarks']        = config('constants.employee_approval_remarks');
            $data['functional']                 = $functional;
            $data['behavioural']                = $behavioural;
            $data['isHod']                      = $isHod;
            $data['isHr']                       = $isHr; 
            $data['isEmployeeRoleTypeSet']      = $isEmployeeRoleTypeSet;
            $data['user']                       = $user;
            $data['assignedByData']             = $assignedByData;
            $data['employeeData']               = $employeeData;
            $data['goalObjectives']             = $goalObjectives;
            $data['hodFeedback']                = $hodFeedback;
            $data['goalStatusId']               = $goalStatusId;

            return view('goals.hod-goal-approval')->with($data);
        }
    }

    public function sendToHOD(Request $request)
    {
        try 
        {
            $goalStatusId                    = config('constants.goal_status_id.employee_approved');
            $goalObjectiveId                 = $request->input('goal_objective_id');

            $goalObjectiveObject         = new GoalObjective;
            $params['goal_objective_id'] = $goalObjectiveId;
            $params['goal_status_id']    = $goalStatusId;
            $goalStatusIdUpdate          = $goalObjectiveObject->updateGoalStatus($params);
            
            return response()->json(['status' => true, 'message' => "Goals sent to HOD Successfully!"]);

        }
        catch (\Exception $e) 
        {
            return response()->json(['status' => false, 'message' => "Failed to send goals to HOD. Error: " . $e->getMessage()]);
        }
    }
}
