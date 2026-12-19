<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Goal extends Model
{
    use HasFactory;
    protected $table = 'goals';
    protected $fillable = [
        'id',
        'goal_objective_id',
        'title',
        'description',
        'created_at',
        'updated_at'
    ];

    public function goalObjective()
    {
        return $this->belongsTo(GoalObjective::class, 'goal_objective_id');
    }

    public function midYearFeedbacks()
    {
        return $this->hasMany(MidYearFeedback::class, 'goal_id');
    }

    public function finalYearFeedbacks()
    {
        return $this->hasMany(FinalYearFeedback::class, 'goal_id');
    }

    public function allGoals()
    {
        $goals = self::select('*')->get();
        return $goals;
    }

    public function show($goalObjectiveId)
    { 
        return self::where(['goal_objective_id'=>$goalObjectiveId])->get();
    }

    public function getGoalById($goalId)
    {
        return self::where(['id'=>$goalId])->get();
    }

    public function goalStatus()
    {
        return $this->hasnMany(GoalStatus::class,'goal_status_id');
    }

    public function updateGoal($goalId , $data)
    {
        $updated = self::where(['id'=>$goalId])->update($data);
        if($updated)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function getGoalsWithApprovals($params=array())
    {
        $goalStatusId       = Arr::get($params,'goalStatusId');
        $user               = Arr::get($params,'user');
        $userId             = Arr::get($user,'id');
        $employeeId         = Arr::get($params,'employeeId');
        $isEmployeeRoleTypeSet  = Arr::get($params,'isEmployeeRoleTypeSet');
       
        $currentDate = now();

        $goalStatusId       = Arr::get($params,'goalStatusId');

        if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet)  //for HOD/HR
        {
            $query = Goal::select(
                'goals.title as goalTitle',
                'goals.id as goalId',
                'goals.type',
                'goals.weightage',
                'goals.description',
                'goal_objectives.id as goalObjectiveId',
                'goal_objectives.title as goalObjectiveTitle',
                'goal_objectives.start_date',
                'goal_objectives.end_date',
                'goal_objectives.goal_status_id',
                'goal_objective_users.id as gouId',
                'goal_objective_users.user_id',
                'goal_objective_users.goal_objective_id',
                'goal_objective_users.assigned_by',
                'goal_approvals.id as goalApprovalId',)
                        ->join('goal_objective_users', 'goals.goal_objective_id', '=', 'goal_objective_users.goal_objective_id')
                        ->join('goal_objectives', 'goals.goal_objective_id', '=', 'goal_objectives.id')
                        ->join('goal_feedbacks', 'goals.id', '=', 'goal_feedbacks.goal_id')
                        ->join('goal_approvals', 'goal_feedbacks.goal_approval_id', '=', 'goal_approvals.id') // Join goal_approvals through goal_feedbacks
                        ->where('goal_objectives.goal_status_id', $goalStatusId)
                        ->where('goal_objectives.start_date', '<=', $currentDate)
                        ->where('goal_objectives.end_date', '>=', $currentDate)
                        ->where('goal_objective_users.user_id', $employeeId);
        }
        else  //for employee
        {
            $query = Goal::select(
                'goals.title as goalTitle',
                'goals.id as goalId',
                'goals.type',
                'goals.weightage',
                'goals.description',
                'goal_objectives.id as goalObjectiveId',
                'goal_objectives.title as goalObjectiveTitle',
                'goal_objectives.start_date',
                'goal_objectives.end_date',
                'goal_objectives.goal_status_id',
                'goal_objective_users.id as gouId',
                'goal_objective_users.user_id',
                'goal_objective_users.goal_objective_id',
                'goal_objective_users.assigned_by',)
                        ->join('goal_objective_users', 'goals.goal_objective_id', '=', 'goal_objective_users.goal_objective_id')
                        ->join('goal_objectives', 'goals.goal_objective_id', '=', 'goal_objectives.id')
                        ->where('goal_objectives.goal_status_id', $goalStatusId)
                        ->where('goal_objectives.start_date', '<=', $currentDate)
                        ->where('goal_objectives.end_date', '>=', $currentDate)
                        ->where('goal_objective_users.user_id', $userId);// For Employee himself
        }
        
        $goalData = $query->get();

        return $goalData;
    }

    // public function getGoalsWithApprovals($params=array())
    // {
    //     $user               = Arr::get($params,'user');
    //     $userId             = Arr::get($user,'id');
    //     $employeeId         = Arr::get($params,'employeeId');
    //     $isHod              = Arr::get($params,'isHod');
    //     $isHr               = Arr::get($params,'isHr');
    //     $isEmployeeRoleTypeSet  = Arr::get($params,'isEmployeeRoleTypeSet');
       
    //     $currentDate = now();
       
    //     //if role is employee and is_line_manager
    //    if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet)   //
    //    {    
    //         $goalStatusId             = Helper::getGoalStatusIdByEmployeeRoleType($params);

    //         $goalFeedbackData = GoalObjective::with(['goals','goals.goalFeedback.goalApproval']) //'goalObjectiveUsers', 
    //             ->whereHas('goals.goalFeedback.goalApproval', function ($query) use ($employeeId,$goalStatusId) {
    //                 $query->where([
    //                         'employee_id'       => $employeeId,  //employee who submited the review
    //                         'goal_status_id'    => $goalStatusId
    //                     ]);
    //             })
    //             ->where('start_date', '<=', $currentDate)
    //             ->where('end_date', '>=', $currentDate)
    //             ->first();
    //    }
    //    else
    //    {
    //         $goalFeedbackData = GoalObjective::with(['goals', 'goals.goalFeedback.goalApproval'])
    //         ->whereHas('goalObjectiveUsers', function ($query) use ($userId) {
    //             $query->where('user_id', $userId);
    //         })
    //         ->where('start_date', '<=', $currentDate)
    //         ->where('end_date', '>=', $currentDate)
    //         ->first();
    //    }
    //    return $goalFeedbackData;
    // }

    // public function checkGoalApproved($params = [])
    // {
    //     $user               = Arr::get($params, 'user');
    //     $userId             = Arr::get($user, 'id');
    //     $employeeId         = Arr::get($params, 'employeeId');
    //     $isHod              = Arr::get($params, 'isHod');
    //     $isHr               = Arr::get($params, 'isHr');
    //     $isEmployeeRoleTypeSet = Arr::get($params, 'isEmployeeRoleTypeSet');
    //     $reviewStatusId     = '';
    
    //     $currentDate = now();
    //     $count = 0;
    
    //     // If role is employee and is_line_manager
    //     if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet) 
    //     {
    //         $goalStatusId = Helper::getGoalStatusIdByEmployeeRoleType($params);

    //         // Refactor to use joins
    //         $count = Goal::join('goal_feedbacks', 'goals.id', '=', 'goal_feedbacks.goal_id')
    //             ->join('goal_objectives', 'goals.goal_objective_id', '=', 'goal_objectives.id')
    //             ->join('goal_objective_users', 'goal_objective_users.goal_objective_id', '=', 'goal_objectives.id')
    //             ->where('goal_objective_users.user_id', '=', $employeeId) // Using employee_id
    //             ->where('goal_objectives.goal_status_id', '>=', $goalStatusId)
    //             ->where('goal_objectives.start_date', '<=', $currentDate)
    //             ->where('goal_objectives.end_date', '>=', $currentDate)
    //             ->count();
    //     } 
    //     else 
    //     {
    //         $goalStatusId = Arr::get($params, 'goalStatusId');
    
    //         // Refactor to use joins
    //         $count = Goal::join('goal_feedbacks', 'goals.id', '=', 'goal_feedbacks.goal_id')
    //             ->join('goal_objectives', 'goals.goal_objective_id', '=', 'goal_objectives.id')
    //             ->join('goal_objective_users', 'goal_objective_users.goal_objective_id', '=', 'goal_objectives.id')
    //             ->where('goal_objective_users.user_id', '=', $userId) // Using user_id
    //             ->where('goal_objectives.start_date', '<=', $currentDate)
    //             ->where('goal_objectives.end_date', '>=', $currentDate)
    //             ->when(!empty($goalStatusId), function($query) use ($goalStatusId) {
    //                 $query->where('goal_objectives.goal_status_id', '=', $goalStatusId);
    //             })
    //             ->count();
    //     }

    //     return $count;
    // }

    public function checkGoalApproved($params=array())
    {
        $user               = Arr::get($params,'user');
        $userId             = Arr::get($user,'id');
        $employeeId         = Arr::get($params,'employeeId');
        $isHod              = Arr::get($params,'isHod');
        $isHr               = Arr::get($params,'isHr');
        $isEmployeeRoleTypeSet  = Arr::get($params,'isEmployeeRoleTypeSet');
        $goalStatusId     = '';

        $currentDate = now();
        $count = 0;
        //if role is employee and is_line_manager
       if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet)   //
       {
            $goalStatusId             = Helper::getReviewIdByEmployeeRoleType($params);

            $count = GoalApproval::whereHas('goalFeedbacks', function ($query) use ($currentDate, $employeeId, $goalStatusId) {
            $query->where('employee_id', '=', $employeeId)
                ->where('goal_status_id', '>=', $goalStatusId);
                })
                ->whereHas('goalObjectives', function ($query) use ($currentDate) {
                    $query->where('start_date', '<=', $currentDate)
                        ->where('end_date', '>=', $currentDate);
                })
                ->count();
       }
       else
       {    
            $goalStatusId = Arr::get($params,'goalStatusId');

            $query = MidYearReview::whereHas('goalFeedbacks.goalObjectives', function ($query) use ($currentDate,$userId,$goalStatusId) {
                $query->where('employee_id', '=', $userId)
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate);
                if(!empty($goalStatusId))
                {
                    $query->where('goal_status_id','=',$goalStatusId);
                }
            });
           
            $count = $query->count();
       }
        
        return $count;
    }
    

    public function GoalApprovalsByGoalObjectiveId($params)
    {
        $assignedBy = isset($params['assignedBy']) ? $params['assignedBy'] : null;
        //$startYear  = $params['startYear'];
        //$endYear    = $params['endYear'];
        $goalStatusId = $params['goalStatusId'];

        $currentDate = date('Y-m-d');
        $goalObjectiveId = $params['goalObjectiveId'];
        $query = DB::table('goal_objectives as go')
        ->select(
            'go.title',
            'gou.user_id',
            'users.name as employee_name',
            'users.employee_id as employee_code'
        )
        ->join('goal_objective_users as gou', 'gou.goal_objective_id', '=', 'go.id')
        ->join('goal_approvals as ga', 'ga.employee_id', '=', 'gou.user_id')
        ->join('users', 'gou.user_id', '=', 'users.id')
        ->where('go.start_date', '<=', $currentDate)
        ->where('go.end_date', '>=', $currentDate)
        ->where('go.id', '=', $goalObjectiveId)
        ->where('go.goal_status_id', '>=', $goalStatusId);
        
        if ($assignedBy !== null) {
            $query->where('gou.assigned_by', '=', $assignedBy);
        }

        $result = $query->get();
        return $result;
    }
    
}
