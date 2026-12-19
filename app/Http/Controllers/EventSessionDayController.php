<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventSession;
use App\Models\EventSessionDay;
use App\Http\Requests\AddDayRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use App\Models\OutlookCalendarSyncLog;
use App\Models\Holiday;

class EventSessionDayController extends Controller
{
    public function addDaysForm(Request $request)
    {

        try {
            $eventSessionObject       = new EventSession;

            $eventSessionId           = $request->route('eventSessionId');

            $eventSession             = $eventSessionObject->getEventSessionById($eventSessionId);

            $data['event_session']    = $eventSession;

            $days                     = view('modals.includes.addDaysForm')->with($data)->render();

            return response()->json(['formContent' => $days]);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }


    public function addDaysPerform(AddDayRequest $request)
    {   

        $validateValues = $request->validated();
        if(!empty($validateValues))
        {

            $eventSessionDayObject       = new EventSessionDay;
            $eventSessionObject                = new EventSession;

            $userId         = Auth::user()->id;
            $eventSessionId = $request->input('event_session_id');
            $name           = Arr::get($validateValues, 'name');
            $startDateTime  = date('Y-m-d H:i:s', strtotime(Arr::get($validateValues, 'start_date_time')));
            $hours          = Arr::get($validateValues, 'duration_hours');
            $minutes        = Arr::get($validateValues, 'duration_minutes');
            $totalTime      = ($hours * 60) + $minutes;
            $duration       = gmdate("H:i", $totalTime * 60);
            $location       = Arr::get($validateValues, 'location');
            $zoomMeeting    = Arr::get($validateValues, 'zoom_meeting',0);

            //check holiday exist
            $holidayObject      = new Holiday;
            $holidaysCount      = $holidayObject->checkHolidayAlreadyExist($startDateTime);
            if(!empty($holidaysCount))
            {
                return response()->json(['message' => "There is a holiday on the provided date.", 'status' => false]);
            }
            //check attendance exists
            $attendanceCount = $eventSessionDayObject->checkAttendanceExistForSession($eventSessionId);
            if($attendanceCount > 0)
            {
                return response()->json(['message' => "Attendance for some participants is marked in this session. Please create a new session to add days", 'status' => false]);
            }

            $sessionDayData = array(
                'event_session_id'  => $eventSessionId,
                'name'              => $name,
                'start_date_time'   => $startDateTime,
                'duration'          => $duration,
                'location_id'       => $location,
                'created_by'        => $userId,
            );

            $inserted = 0;

            if(!empty($sessionDayData))
            {
                $inserted = $eventSessionDayObject->insertSessionDay($sessionDayData,$zoomMeeting);
            }

            if($inserted)
            {
                $dayExistFlagData = array('days_exist' => 1);
                $eventSessionObject->updateDayExist($eventSessionId, $dayExistFlagData);
                return response()->json(['message' => 'Day added successfully','status'=>true]);
            }else{
                return response()->json(['message' => "Day could not be added",'status'=>false]);
            }
        }
    }

    public function viewDays(Request $request)
    {
        try {

            $eventSessionDayObject          = new EventSessionDay;

            $eventSessionDayId              = $request->route('eventSessionId');

            $data['eventSessionDays']       = $eventSessionDayObject->getEventSessionDayCount($eventSessionDayId);

            $eventSessionDayCount           = view('modals.includes.sessionDays')->with($data)->render();

            return response()->json(['formContent' => $eventSessionDayCount]);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function editDaysForm(Request $request)
    {

        try {
            $eventSessionDayObject          = new EventSessionDay;

            $eventSessionId                 = $request->route('eventSessionId');
            $eventSessionDayId              = $request->route('eventSessionDayId');

            $data['eventSessionId']         = $eventSessionId;
            $data['eventSessionDay']        = $eventSessionDayObject->getEventSessionDaysById($eventSessionDayId);

            $days                           = view('modals.includes.editDaysForm')->with($data)->render();

            return response()->json(['formContent' => $days]);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }


    public function editDaysPerform(AddDayRequest $request)
    {   

        $validateValues = $request->validated();
        if(!empty($validateValues))
        {

            $eventSessionDayObject       = new EventSessionDay;
            
            $userId         = Auth::user()->id;
            $sessionDayId   = $request->input('event_session_day_id');
            $name           = Arr::get($validateValues, 'name');
            $startDateTime  = date('Y-m-d H:i:s', strtotime(Arr::get($validateValues, 'start_date_time')));
            $hours          = Arr::get($validateValues, 'duration_hours');
            $minutes        = Arr::get($validateValues, 'duration_minutes');
            $totalTime      = ($hours * 60) + $minutes;
            $duration       = gmdate("H:i", $totalTime * 60);
            $location       = Arr::get($validateValues, 'location');
            $zoomMeeting    = Arr::get($validateValues, 'zoom_meeting',0);

            //check holiday exist
            $holidayObject      = new Holiday;
            $holidaysCount      = $holidayObject->checkHolidayAlreadyExist($startDateTime);
            if(!empty($holidaysCount))
            {
                return response()->json(['message' => "There is a holiday on the provided date.", 'status' => false]);
            }
            
            $sessionDayData = array(
                'name'              => $name,
                'start_date_time'   => $startDateTime,
                'duration'          => $duration,
                'location_id'       => $location,
                'updated_by'        => $userId,
            );

            $updated = 0;

            if(!empty($sessionDayData))
            {
                $updated = $eventSessionDayObject->updateSessionDay($sessionDayId,$sessionDayData,$zoomMeeting);
            }

            $params = array();
            $params['event_session_day_id'] = $sessionDayId;
            $params['is_sync']  = 0;

            $OutlookCalendarSyncLogObject = new OutlookCalendarSyncLog;
            $OutlookCalendarSyncLogObject->updateoutlookCalendarSyncLogviaEvent($params);

            if($updated)
            {
                return response()->json(['message' => 'Day updated successfully','status'=>true]);
            }else{
                return response()->json(['message' => "Day could not be updated",'status'=>false]);
            }
        }
    }

    public function destroy($sessionDayId)
    {
        $sessionDayObject = new EventSessionDay();
        $result = $sessionDayObject->deleteSessionDay($sessionDayId);

    if (!$result) 
    {
        return response()->json(['message' => 'Day not found.'], 404);
    }

    return response()->json(['message' => 'Day deleted successfully.']);
    }


    /**
     * View Qr Code
     * 
     * @param Request $request
     * 
     * @return \Illuminate\Http\Response
     */
    public function viewDayQrCode(Request $request)
    {
        try {
            $qrCodeFile = '';
            $sessionDayObject           = new EventSessionDay;

            $eventSessionDayId          = $request->route('eventSessionDayId');

            $eventSessionDay            = $sessionDayObject->getEventSessionDaysById($eventSessionDayId);

            $data['eventSessionDay']    = $eventSessionDay;

            $qrcode = view('modals.viewDayQrCode')->with($data)->render();

            return response()->json(['formContent' => $qrcode]);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }
}
