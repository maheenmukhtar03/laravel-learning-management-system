<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class GoalObjectiveUser extends Model
{
    use HasFactory;
    // Specify the table name if it's not the default plural of the model name
    protected $table = 'goal_objective_users';

    // Define fillable fields (assuming the table has these fields)
    protected $fillable = [
        'goal_objective_id',
        'user_id',
        'assigned_by'
    ];

    // Define relationships
    public function goalObjective()
    {
        return $this->belongsTo(GoalObjective::class, 'goal_objective_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    function checkEmployeeExist($employeeId)
    {
        // $currentYear = Carbon::now()->year;
        //  $nextYear = $currentYear + 1;
        // $nextYear = $currentYear - 1;

        // $results = DB::table('goal_objective_users')
        // ->join('goal_objectives', 'goal_objective_users.goal_objective_id', '=', 'goal_objectives.id')
        // ->select(
        //     'goal_objective_users.user_id',
        //     'goal_objective_users.goal_objective_id',
        //     'goal_objectives.id',
        //     'goal_objectives.start_date',
        //     'goal_objectives.end_date'
        // )
        // ->where('goal_objective_users.user_id', $employeeId)
        // ->whereBetween('goal_objectives.start_date', [$nextYear.'-01-01', $nextYear.'-12-31'])
        // ->whereBetween('goal_objectives.end_date', [$currentYear.'-01-01', $currentYear.'-12-31'])
        // ->exists();

        // dd($results);

        return self::where('user_id', $employeeId)->exists();
    }

    function assignedEmployees($goalObjectiveId)
    {
        return self::where(['goal_objective_id'=>$goalObjectiveId])->get();
    }
}
