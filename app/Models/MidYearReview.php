<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MidYearReview extends Model
{
    use HasFactory;
    protected $table = 'mid_year_reviews';

    protected $fillable = [
        'employee_id', 'manager_id', 'review_status_id'
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    // Define the relationship with MidYearFeedback
    public function feedbacks()
    {
         return $this->hasMany(MidYearFeedback::class, 'mid_year_review_id');
    }

   
    public function midYearReviewByGoalObjectiveId($params)
    {
        // $assignedBy = isset($params['assignedBy']) ? $params['assignedBy'] : null;
        //$startYear  = $params['startYear'];
        //$endYear    = $params['endYear'];
        $reviewStatusId = $params['reviewStatusId'];

        $currentDate = date('Y-m-d');
        $goalObjectiveId = $params['goalObjectiveId'];
        $query = DB::table('goal_objectives as go')
        ->select(
            'go.title',
            'gou.user_id',
            'users.name as employee_name',
            'users.employee_id as employee_code',
            'myr.review_status_id as review_status_id'
        )
        ->join('goal_objective_users as gou', 'gou.goal_objective_id', '=', 'go.id')
        ->join('mid_year_reviews as myr', 'myr.employee_id', '=', 'gou.user_id')
        ->join('users', 'gou.user_id', '=', 'users.id')
        ->where('go.start_date', '<=', $currentDate)
        ->where('go.end_date', '>=', $currentDate)
        ->where('go.id', '=', $goalObjectiveId)
        ->where('myr.review_status_id', '>=', $reviewStatusId);
        
        // if ($assignedBy !== null) {
        //     $query->where('gou.assigned_by', '=', $assignedBy);
        // 

        $result = $query->get();
        return $result;
    }

    public function getMidYearReviewStatusCount($params=array())
    {
        $midYearReviewCounts = MidYearReview::selectRaw("
            SUM(CASE WHEN review_status_id = 1 THEN 1 ELSE 0 END) AS employee_review_submitted,
                SUM(CASE WHEN review_status_id = 2 THEN 1 ELSE 0 END) AS manager_review_submitted,
                SUM(CASE WHEN review_status_id = 3 THEN 1 ELSE 0 END) AS hod_review_submitted,
                SUM(CASE WHEN review_status_id = 4 THEN 1 ELSE 0 END) AS hr_review_submitted
        ");
        
        if (!empty($params['startDate']) && !empty($params['endDate'])) {
            $midYearReviewCounts->whereBetween('created_at', [$params['startDate'], $params['endDate']]);
        }

        if (!empty($params['customStartDate']) && !empty($params['customEndDate'])) {
            $midYearReviewCounts->whereBetween('created_at', [$params['customStartDate'], $params['customEndDate']]);
        }

        $midYearReviewCounts = $midYearReviewCounts->first();

        return $midYearReviewCounts;
    }
    
    public function checkReviewSubmitted($params=array())
    {
        $user               = Arr::get($params,'user');
        $userId             = Arr::get($user,'id');
        $employeeId         = Arr::get($params,'employeeId');
        $isLineManager      = Arr::get($params,'isLineManager');
        $isHod              = Arr::get($params,'isHod');
        $isHr               = Arr::get($params,'isHr');
        $isEmployeeRoleTypeSet  = Arr::get($params,'isEmployeeRoleTypeSet');
        $reviewStatusId     = '';

        $currentDate = now();
        $count = 0;
        //if role is employee and is_line_manager
       if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet)   //
       {
            
            $reviewStatusId             = Helper::getReviewIdByEmployeeRoleType($params);
            $count = MidYearReview::whereHas('feedbacks.goal.goalObjective', function ($query) use ($currentDate,$employeeId,$reviewStatusId) {
                $query->where('employee_id', '=', $employeeId)
                ->where('review_status_id', '>=', $reviewStatusId)
                ->where('start_date', '<=', $currentDate)
                    ->where('end_date', '>=', $currentDate);
            })->count();
       }
       else
       {    
            $reviewStatusId = Arr::get($params,'reviewStatusId');

            $query = MidYearReview::whereHas('feedbacks.goal.goalObjective', function ($query) use ($currentDate,$userId,$reviewStatusId) {
                $query->where('employee_id', '=', $userId)
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate);
                if(!empty($reviewStatusId))
                {
                    $query->where('review_status_id','=',$reviewStatusId);
                }
            });
           
            $count = $query->count();
       }
        
        return $count;
    }
}
