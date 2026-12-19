<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Http\Requests\AddGoalObjectiveRequest;
use App\Models\Goal;
use Illuminate\Http\Request;
use App\Models\GoalObjective;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use PHPUnit\TextUI\Help;

class GoalObjectiveController extends Controller
{
    public function index()
    {
        $goalObjectiveObject    = new GoalObjective;
        $userId                 = Auth::user()->id;
        $user                   = Auth::user();
        
        $hasAccess              = Helper::employeeHasAccess();
        $isLineManager          = in_array('manager', $hasAccess);
        $isHod                  = in_array('hod', $hasAccess);
        $isHr                   = in_array('hr', $hasAccess);

        if (Auth::user()->hasRole(config('constants.roles.admin')) || $isHod || $isHr) 
        {
            $goalObjectives = $goalObjectiveObject->allGoalObjectives();
        }
        else if($isLineManager)
        {
            $goalObjectives = $goalObjectiveObject->goalObjectivesByUserId($userId);
        }
        $data = 
        [
            'goalObjectives'    => $goalObjectives,
            'isLineManager'     => $isLineManager,
            'userId'            => $userId,
        ];
        
        return view('goals.index')->with($data);
    }

    public function goalObjectivesForm()
    {
        return view('goals.goals-form');
    }

    public function goalObjectivesPerform(AddGoalObjectiveRequest $request ,GoalObjective $goalObjective)
    {
        $validateValues     = $request->validated();
        
        if (!empty($validateValues))
        {
            $goalObjectiveTitle     = Arr::get($validateValues,'title');
            $startMonth             = Arr::get($validateValues,'start_month');
            $endMonth               = Arr::get($validateValues,'end_month');
            $startYear              = Arr::get($validateValues,'start_year');
            $endYear                = Arr::get($validateValues,'end_year'); 
            $startDate              = Carbon::createFromDate($startYear, $startMonth, 1)->startOfMonth()->format('Y-m-d');
            $endDate                = Carbon::createFromDate($endYear, $endMonth, 1)->endOfMonth()->format('Y-m-d');     
            $userId                 = Auth::user()->id;
            $goalStatusId           = config('constants.goal_status_id.goals_assigned');

            $goalObjectiveData = [ 
                'title'             => $goalObjectiveTitle,
                'start_date'        => $startDate,
                'end_date'          => $endDate,
                'created_by'        => $userId,
                'goal_status_id'    => $goalStatusId,
            ];

            $inserted = $goalObjective->insertGoalsObjectives($goalObjectiveData);

            if ($inserted) {
                return response()->json(['success' => true, 'message' => "Goals set successfully!"]);
            } else {
                return response()->json(['error' => false, 'message' => "Goals could not be set!"]);
            }
        }
    }

    public function destroy($id)
    {
        $goalObjective = GoalObjective::find($id);
        $goalDeleted = Goal::where('goal_objective_id', $id)->get()->each->delete();
        if($goalDeleted)
        {
            $deleted = $goalObjective->delete();
            if($deleted)
            {
                return redirect()->back()->with('success', 'Goal deleted successfully');
            }
            else
            {
                return redirect()->back()->with(['error' =>"Unable to delete goal. Please try again!"]);
            }
        }     
    }
    
    public function updateObjectivePerform(AddGoalObjectiveRequest $request, GoalObjective $goalObjective)
    {
        $validateValues     = $request->validated();
        if (!empty($validateValues))
        {
            $goalObjectiveId = $request->input('goal_objective_id');
            $title           = Arr::get($validateValues,'title');
            $startMonth             = Arr::get($validateValues,'start_month');
            $endMonth               = Arr::get($validateValues,'end_month');
            $startYear              = Arr::get($validateValues,'start_year');
            $endYear                = Arr::get($validateValues,'end_year'); 
            $startDate              = Carbon::createFromDate($startYear, $startMonth, 1)->endOfMonth()->format('Y-m-d');
            $endDate                = Carbon::createFromDate($endYear, $endMonth, 1)->endOfMonth()->format('Y-m-d');     
            $data = [
                'title'             => $title,
                'start_date'        => $startDate,
                'end_date'          => $endDate,
            ];
    
            $updated = $goalObjective->updateGoalObjectives($goalObjectiveId, $data);
    
            if($updated)
            {
                return redirect()->route('goals.index')->with('success', 'Goal Objective Updated successfully');
            }
            else
            {
                return redirect()->route('goals.index')->with(['error' =>"Unable to update goal objective. Please try again!"]);
            }
        }
    }
}
