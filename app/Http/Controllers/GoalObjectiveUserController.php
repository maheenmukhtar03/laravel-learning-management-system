<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\GoalObjective;
use App\Models\GoalObjectiveUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class GoalObjectiveUserController extends Controller
{
    public function assignGoalsForm(Request $request)
    {
        $goalObjectiveId            = $request->route('id');
        $goalObjectiveObject        = new GoalObjective;
        $goalObjective              = $goalObjectiveObject->goalObjectivesById($goalObjectiveId);
        $goalStatusId               = GoalObjective::where('id',$goalObjectiveId)->value('goal_status_id');
        $goalObjectiveUserObject    = new GoalObjectiveUser;
        $assignedEmployees          = $goalObjectiveUserObject->assignedEmployees($goalObjectiveId);
        $user                       = Auth::user();
        //Managers can assign/search only their own team members to goal objectives created by only them
        $managerId                  = GoalObjective::where(['id'=>$goalObjectiveId])->value('created_by');
        $userId                     = $user->id;
        $managerEmployeeId          = User::where(['id'=>$managerId])->value('employee_id');
        $assignVisible              = false;

        if($managerId == $userId)
        {
            $assignVisible = true;
        }

        $hasAccess              = Helper::employeeHasAccess();
        $isLineManager          = in_array('manager', $hasAccess);
        $isHod                  = in_array('hod', $hasAccess);

        $data = [
            'goalObjectiveId'       => $goalObjectiveId,
            'goalObjective'         => $goalObjective,
            'assignedEmployees'     => $assignedEmployees,
            'goalStatusId'          => $goalStatusId,
            'isLineManager'         => $isLineManager,
            'managerEmployeeId'     => $managerEmployeeId,
            'assignVisible'         => $assignVisible,
            'isHod'                 => $isHod,
        ];
        return view('goals.assign-goals')->with($data);
    }

    public function assignGoalsPerform(Request $request)
    {
        $goalObjectiveUserObject = new GoalObjectiveUser;
        $goalObjectiveId = $request->input('goal_objective_id');
        $assignedTo      = $request->input('assignedTo');
        $assignedBy      = Auth::user()->id;
        $user            = Auth::user();
        $hasAccess              = Helper::employeeHasAccess();
        $isLineManager          = in_array('manager', $hasAccess);
        $isHod                  = in_array('hod', $hasAccess);
        
        if (!empty($goalObjectiveId) && !empty($assignedTo)) {
            $data = [];

            foreach ($assignedTo as $employee) {

                if (!empty($employee)) {
                    $exists = $goalObjectiveUserObject->checkEmployeeExist($employee);

                    if (!$exists) {
                        $data[] = [
                            'goal_objective_id' => $goalObjectiveId,
                            'user_id'           => $employee,
                            'assigned_by'       => $assignedBy,
                        ];
                    }
                }
            }
            
            // $goalStatusId           = config('constants.goal_status_id.employee_approved');
            // $goalObjectiveObject    = new GoalObjective;
            // $goalObjectiveStatusId  = $goalObjectiveObject::where(['id'=>$goalObjectiveId])->value('goal_status_id');

            // if($goalObjectiveStatusId < $goalStatusId)
            // {

            //     $params['goal_objective_id'] = $goalObjectiveId;
            //     $params['goal_status_id']    = $goalStatusId;
            //     $goalStatusIdUpdate          = $goalObjectiveObject->updateGoalStatus($params);
            // }

            if (!empty($data)) {

                $inserted = $goalObjectiveUserObject->insert($data); 

                if ($inserted) {
                    return response()->json(['success' => true, 'message' => "Goals assigned successfully!"]);
                } else {
                    return response()->json(['error' => false, 'message' => "Goals could not be assigned!"]);
                }
            } else {
                return response()->json(['success' => true, 'message' => "Goals assigned but some employees already have assigned goals!"]);
            }
        }

        return response()->json(['error' => false, 'message' => "Invalid request."]);
    }

}
