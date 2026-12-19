<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Attendance;
use App\Models\EventSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;



class AttendanceController extends Controller
{
    public function recordAttendance(Request $request, $participantId)
    {
        try {

            $participantIds= $request->segment(2);
            $count = count(str_getcsv($participantIds));
            $eventSessionId = $request->segment(3);   
            $data = array();        
            $eventSessionData       = array();
            $participantData        = array();
            $sessionAttendance      = array();
            $eventSessionObject     = new EventSession; 
            $participantObject      = new Participant; 
            $attedanceObject        = new Attendance;

            $eventSessionsData  = $eventSessionObject->getEventSessionWithDays($eventSessionId);
            if(!empty($count) && $count == 1){
                $participantData    = $participantObject->getParticipantDataById($participantIds);
                $attendanceData     = $attedanceObject->getAttendanceByParticipantId($participantIds);
               
                $sessionAttendance = array();
           
                if(!empty($attendanceData))
                {
                    foreach($attendanceData as $attendanceRow)
                    {
                        $eventSessionDayId  = Arr::get($attendanceRow ,'event_session_day_id');
                        $isPresent          = Arr::get($attendanceRow ,'is_present');

                        if(!empty($eventSessionDayId))
                        {
                            $sessionAttendance[$eventSessionDayId] = $isPresent;
                        }
                        else
                        {
                            $sessionAttendance[$eventSessionId]    = $isPresent;
                        }
                    }
                }
               
            }

            if(!empty($eventSessionsData[0]))
            {
                $eventSessionData = $eventSessionsData[0];
            } 

            $data['eventSessionData']   = $eventSessionData; 
            $data['participantData']    = $participantData;   
            $data['sessionAttendance']  = $sessionAttendance;
            $data['eventSessionId']     = $eventSessionId;
            $data['participantIds']     = $participantIds;
            $data['participantCount']   = $count;
            $participants = view('modals.recordAttendanceModal')->with($data)->render();
            return response()->json(['formContent' => $participants]);
            
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function manualAttendance(AttendanceRequest $request)
    {
        try {

            $participantObject              = new Participant;
            $participantIds                 = explode(',', $request->input('participant_id'));
            $eventSessionId                 = $request->input('event_session_id');
            $eventSessionDayId              = $request->input('event_session_day_id');
            $userId                         = Auth::user()->id;
            $isPresent                      = $request->input('is_present');
            $updated                        = "" ;

            if(!empty($participantIds))
            {   
                foreach ($participantIds as $participantId) {
                    $params = [
                        'user_id'               => $userId,
                        'event_session_id'      => $eventSessionId,
                        'event_session_day_id'  => $eventSessionDayId,
                        'participant_id'        => $participantId,
                        'is_present'            => $isPresent,
                    ];
        
                    $updated = $participantObject->markAttendanceByAdmin($params);
                }
            }
            
            if($updated)
            {
                return response()->json(['success' => true , 'message' => "Attendance marked successfully !" ]);
            }else{
                return response()->json(['errors' => false , 'message' => "Unable to mark attendance. Please try again !"]);
            }
        }

      
        catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
      
    }

}
