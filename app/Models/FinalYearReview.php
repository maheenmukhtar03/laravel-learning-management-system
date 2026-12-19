<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinalYearReview extends Model
{
    use HasFactory;
    protected $table = 'final_year_reviews';

    protected $fillable = [
        'employee_id', 'manager_id', 'review_status_id'
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    // Define the relationship with MidYearFeedback
    public function finalYearFeedbacks()
    {
         return $this->hasMany(FinalYearFeedback::class, 'final_year_review_id');
    }

    public function checkFinalReviewSubmitted($params=array())
    {
        $user               = Arr::get($params,'user');
        $userId             = Arr::get($user,'id');
        $employeeId         = Arr::get($params,'employeeId');
        $isLineManager      = Arr::get($params,'isLineManager');
        $isHod              = Arr::get($params,'isHod');
        $isHr               = Arr::get($params,'isHr');
        $isEmployeeRoleTypeSet  = Arr::get($params,'isEmployeeRoleTypeSet');

        $currentDate = now();
        $count = 0;
        //if role is employee and is_line_manager
       if (Auth::user()->hasRole(config('constants.roles.employee')) && $isEmployeeRoleTypeSet)   //
       {
            $reviewStatusId             = Helper::getReviewIdByEmployeeRoleType($params);

            $count = FinalYearReview::whereHas('finalYearFeedbacks.goal.goalObjective', function ($query) use ($currentDate,$employeeId,$reviewStatusId) {
                $query->where('employee_id', '=', $employeeId)
                ->where('review_status_id', '>=', $reviewStatusId)
                ->where('start_date', '<=', $currentDate)
                    ->where('end_date', '>=', $currentDate);
            })->count();
       }
       else
       {
            $count = FinalYearReview::whereHas('finalYearFeedbacks.goal.goalObjective', function ($query) use ($currentDate,$userId) {
                $query->where('employee_id', '=', $userId)
                ->where('start_date', '<=', $currentDate)
                    ->where('end_date', '>=', $currentDate);
            })->count();

       }
        
        return $count;
    }

    public function getFinalYearReviewStatusCount($params=array())
    {
        $finalYearReviewCounts = FinalYearReview::selectRaw("
            SUM(CASE WHEN review_status_id = 1 THEN 1 ELSE 0 END) AS employee_review_submitted,
                SUM(CASE WHEN review_status_id = 2 THEN 1 ELSE 0 END) AS manager_review_submitted,
                SUM(CASE WHEN review_status_id = 3 THEN 1 ELSE 0 END) AS hod_review_submitted,
                SUM(CASE WHEN review_status_id = 4 THEN 1 ELSE 0 END) AS hr_review_submitted
        ");

        if (!empty($params['startDate']) && !empty($params['endDate'])) {
            $finalYearReviewCounts->whereBetween('created_at', [$params['startDate'], $params['endDate']]);
        }

        if (!empty($params['customStartDate']) && !empty($params['customEndDate'])) {
            $finalYearReviewCounts->whereBetween('created_at', [$params['customStartDate'], $params['customEndDate']]);
        }

        $finalYearReviewCounts = $finalYearReviewCounts->first();

        return $finalYearReviewCounts;
    }

    public function finalYearReviewByGoalObjectiveId($params)
    {
        $assignedBy = isset($params['assignedBy']) ? $params['assignedBy'] : null;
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
            'fyr.review_status_id as review_status_id'
        )
        ->join('goal_objective_users as gou', 'gou.goal_objective_id', '=', 'go.id')
        ->join('final_year_reviews as fyr', 'fyr.employee_id', '=', 'gou.user_id')
        ->join('users', 'gou.user_id', '=', 'users.id')
        ->where('go.start_date', '<=', $currentDate)
        ->where('go.end_date', '>=', $currentDate)
        ->where('go.id', '=', $goalObjectiveId)
        ->where('fyr.review_status_id', '>=', $reviewStatusId);
        
        if ($assignedBy !== null) {
            $query->where('gou.assigned_by', '=', $assignedBy);
        }

        $result = $query->get();
        return $result;
    }
}
