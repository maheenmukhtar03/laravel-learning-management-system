<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;

class GoalObjective extends Model
{
    use HasFactory;
    protected $table = 'goal_objectives';
    protected $fillable = [
        'id',
        'title',
        'start_date',
        'end_date',
        'goal_status_id',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    public function goals()
    {
        return $this->hasMany(Goal::class, 'goal_objective_id');
    }

    public function goalStatus()
    {
        return $this->belongsTo(GoalStatus::class, 'goal_status_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function goalObjectiveUsers()
    {
        return $this->hasMany(GoalObjectiveUser::class, 'goal_objective_id');
    }

    
    public function goalApprovals()
    {
        return $this->hasMany(GoalApproval::class, 'goal_objective_id');
    }
    
    public function insertGoalsObjectives($goalData)
    {
        $inserted = self::insert($goalData);
        if($inserted)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function allGoalObjectives()
    {
        return self::all();
    }

    public function getGoalObjectiveWithFeedback($params=array())
    {
        $user               = Arr::get($params,'user');
        $userId             = Arr::get($user,'id');
        $employeeId         = Arr::get($params,'employeeId');
        $isLineManager      = Arr::get($params,'isLineManager');
        $isHod              = Arr::get($params,'isHod');
        $isHr               = Arr::get($params,'isHr');
        $isEmployeeRoleTypeSet  = Arr::get($params,'isEmployeeRoleTypeSet');
       
        $currentDate = now();
       
        //if role is employee and is_line_manager
       if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet)   //
       {    
            $reviewStatusId             = Helper::getReviewIdByEmployeeRoleType($params);

            $midYearReviewData = GoalObjective::with([
                'goals' => function ($goalQuery) use ($employeeId, $reviewStatusId) {
                    $goalQuery->with(['midYearFeedbacks' => function ($feedbackQuery) use ($employeeId, $reviewStatusId) {
                        // Filter midYearFeedbacks where employee_id and review_status_id match
                        $feedbackQuery->whereHas('midYearReview', function ($reviewQuery) use ($employeeId, $reviewStatusId) {
                            $reviewQuery->where('employee_id', $employeeId)
                                        ->where('review_status_id', $reviewStatusId);
                        });
                    }]);
                },
                'goals.midYearFeedbacks.midYearReview' // Include midYearReview for filtered feedbacks
            ])
                ->where('goal_status_id',(config('constants.goal_status_id.hr_approved')))
                ->whereHas('goalObjectiveUsers', function ($query) use ($userId, $isLineManager) {
                    if ($isLineManager) {
                        $query->where('assigned_by', $userId);
                    }
                })
                ->whereHas('goals.midYearFeedbacks.midYearReview', function ($query) use ($employeeId, $reviewStatusId) {
                    $query->where('employee_id', $employeeId)
                          ->where('review_status_id', $reviewStatusId);
                })
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate)
                ->first();            
       }
       else
       {
            $midYearReviewData = GoalObjective::with(['goals', 'goals.midYearFeedbacks.midYearReview'])
            ->where('goal_status_id',(config('constants.goal_status_id.hr_approved')))
            ->whereHas('goalObjectiveUsers', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('start_date', '<=', $currentDate)
            ->where('end_date', '>=', $currentDate)
            ->first();
       }

       return $midYearReviewData;
    }

    public function goalObjectivesByUserId($userId)
    {
        return self::where(['created_by'=>$userId])->get();
    }

    
    public function goalObjectivesById($goalObjectiveId)
    {
        $goalObjectives = self::where(['id'=>$goalObjectiveId])->get();
        return $goalObjectives;
    }

    public function updateGoalObjectives($goalObjectiveId, $data)
    {
        $updated = self::where(['id'=>$goalObjectiveId])->update($data);
        if($updated)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function getGoalStatusCount($params=array())
    {
        $goalCountsQuery = GoalObjective::selectRaw("
            SUM(CASE WHEN goal_status_id = 1 THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN goal_status_id = 2 THEN 1 ELSE 0 END) AS reviewed,
            SUM(CASE WHEN goal_status_id = 3 THEN 1 ELSE 0 END) AS approved,
            SUM(CASE WHEN goal_status_id = 4 THEN 1 ELSE 0 END) AS locked
        ");

        if (!empty($params['startDate']) && !empty($params['endDate'])) {
            $goalCountsQuery->whereBetween('created_at', [$params['startDate'], $params['endDate']]);
        }

        if (!empty($params['customStartDate']) && !empty($params['customEndDate'])) {
            $goalCountsQuery->whereBetween('created_at', [$params['customStartDate'], $params['customEndDate']]);
        }

        $goalCounts = $goalCountsQuery->first();

        return $goalCounts;

    }
    
    public function getGoalObjectiveWithFeedbackForFinalYear($params=array())
    {
        $user               = Arr::get($params,'user');
        $userId             = Arr::get($user,'id');
        $employeeId         = Arr::get($params,'employeeId');
        $isLineManager      = Arr::get($params,'isLineManager');
        $isHod              = Arr::get($params,'isHod');
        $isHr               = Arr::get($params,'isHr');
        $isEmployeeRoleTypeSet  = Arr::get($params,'isEmployeeRoleTypeSet');
             
        $currentDate = now();
       
        //if role is employee and is_line_manager
       if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet)   //
       {    
            $reviewStatusId             = Helper::getReviewIdByEmployeeRoleType($params);
            $finalYearReviewData = GoalObjective::with([
                'goals' => function ($goalQuery) use ($employeeId, $reviewStatusId) {
                    $goalQuery->with(['finalYearFeedbacks' => function ($feedbackQuery) use ($employeeId, $reviewStatusId) {
                        // Filter midYearFeedbacks where employee_id and review_status_id match
                        $feedbackQuery->whereHas('finalYearReview', function ($reviewQuery) use ($employeeId, $reviewStatusId) {
                            $reviewQuery->where('employee_id', $employeeId)
                                        ->where('review_status_id', $reviewStatusId);
                        });
                    }]);
                },
                'goals.finalYearFeedbacks.finalYearReview' 
            ])
                ->where('goal_status_id',(config('constants.goal_status_id.hr_approved')))
                ->whereHas('goalObjectiveUsers', function ($query) use ($userId, $isLineManager) {
                    if ($isLineManager) {
                        $query->where('assigned_by', $userId);
                    }
                })
                ->whereHas('goals.finalYearFeedbacks.finalYearReview', function ($query) use ($employeeId, $reviewStatusId) {
                    $query->where('employee_id', $employeeId)
                          ->where('review_status_id', $reviewStatusId);
                })
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate)
                ->first();
       }
       else
       {
            $finalYearReviewData = GoalObjective::with([
                'goals' => function ($goalQuery) use ($userId) {
                    $goalQuery->with(['finalYearFeedbacks' => function ($feedbackQuery) use ($userId) {
                        $feedbackQuery->whereHas('finalYearReview', function ($reviewQuery) use ($userId) {
                            $reviewQuery->where('employee_id', $userId);  // Ensure we filter based on the correct employee_id
                        });
                    }]);
                }
            ])
            ->where('goal_status_id',(config('constants.goal_status_id.hr_approved')))
            ->whereHas('goalObjectiveUsers', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('start_date', '<=', $currentDate)
            ->where('end_date', '>=', $currentDate)
            ->first();
        
       }
        
        return $finalYearReviewData;
    }

    public function goalCount()
    {
        $goalCounts = GoalObjective::count();
        return $goalCounts;
    }

    public function updateGoalStatus($params=array())
    {
        $goalObjectiveId  = $params['goal_objective_id'];
        $goalStatusId     = $params['goal_status_id'];
        $updateGoalStatus = self::where(['id'=>$goalObjectiveId])->update(['goal_status_id'=>$goalStatusId]);
        if($updateGoalStatus)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function getGoalObjectivesWithApprovals($params = array())
    {
        $user               = Arr::get($params, 'user');
        $userId             = Arr::get($user, 'id');
        $employeeId         = Arr::get($params, 'employeeId');
        $isHod              = Arr::get($params, 'isHod');
        $isHr               = Arr::get($params, 'isHr');
        $isEmployeeRoleTypeSet  = Arr::get($params, 'isEmployeeRoleTypeSet');
        $currentDate = now();
        $goalObjectiveId    = Arr::get($params,'goalObjectiveId');

        // For employee or HR/HOD
        if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet) 
        {
            // Get the goal status for the employee role type
            $goalStatusId = Helper::getGoalStatusIdByEmployeeRoleType($params);

            // Load only goals, without goalApprovals and goalFeedbacks
            $goalData = GoalObjective::where(['id'=>$goalObjectiveId])->with(['goals'])
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate)
                ->where('goal_status_id', '=', $goalStatusId) // Filter by goal_status_id in GoalObjective table
                ->first();
        } 
        else 
        {
            // For other users (like HR/HOD)
            $goalData = GoalObjective::where(['id'=>$goalObjectiveId])->with(['goals'])
                ->whereHas('goalObjectiveUsers', function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate)
                ->first();
        }

        return $goalData;
    }




    public function checkGoalObjectiveApproved($params = array())
    {

        $user               = Arr::get($params, 'user');
        $userId             = Arr::get($user, 'id');
        $employeeId         = Arr::get($params, 'employeeId');
        $isHod              = Arr::get($params, 'isHod');
        $isHr               = Arr::get($params, 'isHr');
        $isEmployeeRoleTypeSet  = Arr::get($params, 'isEmployeeRoleTypeSet');
        $goalStatusId     = '';
        $goalObjectiveId    = Arr::get($params,'goalObjectiveId');

        $currentDate = now();
        $count = 0;

        // For other roles like HR/HOD
        if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet) {
            $goalStatusId = Helper::getGoalStatusIdByEmployeeRoleType($params);
            
            $count = GoalObjective::where(['id'=>$goalObjectiveId])->where(function ($query) use ($currentDate, $goalStatusId) {
                $query->where('start_date', '<=', $currentDate)
                    ->where('end_date', '>=', $currentDate)
                    ->where('goal_status_id', '>=', $goalStatusId);  // Ensure the goal_status_id is checked
            })
            ->count();

        }

        return $count;
    }

    public function getReviewReportData($params = [])
    {
        $employeeId     = Arr::get($params, 'employeeId');
        $isLineManager  = Arr::get($params, 'isLineManager');
        $reviewStatusId = Helper::getReviewIdByEmployeeRoleType($params);
        $currentDate    = now();

        $reviewReportData = GoalObjective::join('goals as g', 'goal_objectives.id', '=', 'g.goal_objective_id')
        ->leftJoin('mid_year_feedbacks as myf', 'g.id', '=', 'myf.goal_id')
        ->leftJoin('mid_year_reviews as myr', 'myr.id', '=', 'myf.mid_year_review_id')
        ->leftJoin('final_year_feedbacks as fyf', 'g.id', '=', 'fyf.goal_id')
        ->leftJoin('final_year_reviews as fyr', 'fyf.final_year_review_id', '=', 'fyr.id')
        ->join('goal_objective_users as gou', 'goal_objectives.id', '=', 'gou.goal_objective_id')
        ->where('goal_objectives.start_date', '<=', $currentDate)
        ->where('goal_objectives.end_date', '>=', $currentDate)
        ->where(function ($query) use($employeeId,$reviewStatusId) {
            $query->where('myr.employee_id', $employeeId)
                  ->where('myr.review_status_id', $reviewStatusId)
                  ->where('fyr.employee_id',  $employeeId)
                  ->where('fyr.review_status_id', $reviewStatusId);
        })
        ->where(function ($query) use($employeeId,$isLineManager) {
            $query->where('gou.user_id',  $employeeId)
                  ->orWhere('gou.assigned_by', $isLineManager);
        })
        ->select(
            //Goals
            'g.id','g.goal_objective_id','g.title','g.type','g.weightage','g.description',
            //Goal Objectives
            'goal_objectives.start_date','goal_objectives.end_date','goal_objectives.goal_status_id','goal_objectives.created_by',
            //Mid Year Review
            'myr.id as myrId','myr.employee_id','myr.manager_id','myr.review_status_id as myrStatusId',
            //Mid Year Feedback
            'myf.id as myfId','myf.mid_year_review_id as myfrId','myf.goal_id','myf.self_assessment as myfSelfAssessment','myf.manager_feedback as myfManagerFeedback',
            //Final Year Review
            'fyr.id as fyrId','fyr.employee_id','fyr.manager_id','fyr.review_status_id as fyrStatusId',
            //Final Year Feedback
            'fyf.id as fyfId','fyf.final_year_review_id as fyfrId','fyf.goal_id','fyf.self_assessment as fyfSelfAssessment','fyf.manager_feedback as fyfManagerFeedback',
            'fyf.self_rating as fyfSelfRating','fyf.manager_rating as fyfManagerRating'
        )
        ->get();

        return $reviewReportData;
    }


}
