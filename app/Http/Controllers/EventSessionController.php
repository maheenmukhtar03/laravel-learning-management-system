<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventSession;
use App\Models\Event;
use App\Http\Requests\AddSessionRequest;
use App\Http\Requests\UpdateSessionRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use App\Models\OutlookCalendarSyncLog;
use App\Models\Holiday;

class EventSessionController extends Controller
{
    public function addSessionForm(Request $request)
    {

        try {
            $eventObject       = new Event;

            $eventId           = $request->route('eventId');

            $data['eventId']   = $eventId;
            
            $sessions          = view('modals.includes.addSessionForm')->with($data)->render();
            
            return response()->json(['formContent' => $sessions]);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function addSessionPerform(AddSessionRequest $request)
    {   

        $validateValues = $request->validated();
        if(!empty($validateValues))
        {

            $eventSessionObject       = new EventSession;
            
            $userId         = Auth::user()->id;
            $eventId        = $request->input('event_id');
            $name           = Arr::get($validateValues, 'name');
            $trainer        = Arr::get($validateValues, 'trainer');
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


            $sessionData    = array(
                'event_id'          => $eventId,
                'name'              => $name,
                'start_date_time'   => $startDateTime,
                'duration'          => $duration,
                'location_id'       => $location,
                'trainer'           => $trainer,
                'created_by'        => $userId,
            );

            $inserted = $eventSessionObject->insertSession($sessionData,$zoomMeeting);
            
            if($inserted)
            {
                return response()->json(['message' => 'Session added successfully','status'=>true]);
            }else{
                return response()->json(['message' => "Session could not be added",'status'=>false]);
            }
        }
    }


    public function updateSessionForm(Request $request)
    {

        try {

            $sessionObject          = new EventSession;

            $sessionId              = $request->route('sessionId');

            $data['session']        = $sessionObject->getEventSessionById($sessionId);
            
            $sessions               = view('modals.includes.updateSessionForm')->with($data)->render();

            return response()->json(['formContent' => $sessions]);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }


    public function updateSessionPerform(EventSession $session,UpdateSessionRequest $request)
    {
        $validateValues = $request->validated();
        if (!empty($validateValues)) {
            
            $sessionId      = $request->route('sessionId');
            $userId         = Auth::user()->id;
            $name           = Arr::get($validateValues, 'name');
            $trainer        = Arr::get($validateValues, 'trainer');
            $zoomMeeting    = Arr::get($validateValues, 'zoom_meeting',0);

            $data = array(
                "updated_by"        => $userId,
                "name"              => $name,
                "trainer"           => $trainer,

            );

            $result = $session->updateSession($sessionId, $data,$zoomMeeting);

            $params = array();
            $params['event_session_id'] = $sessionId;
            $params['is_sync']  = 0;

            $OutlookCalendarSyncLogObject = new OutlookCalendarSyncLog;
            $OutlookCalendarSyncLogObject->updateoutlookCalendarSyncLogviaEvent($params);


            if($result)
                {
                    return response()->json(['message' => 'Session updated successfully','status'=>true]);
                }else{
                    return response()->json(['message' => "Session could not be updated",'status'=>false]);
                }
        }
            
    }

    public function destroy($eventId, $sessionId)
    {
        $sessionObject = new EventSession;
        $result = $sessionObject->deleteSession($eventId, $sessionId);

    if (!$result) {
        return response()->json(['message' => 'Session not found.'], 404);
    }

    return response()->json(['message' => 'Session deleted successfully.']);
    }


    /**
     * View Qr Code
     * 
     * @param Request $request
     * 
     * @return \Illuminate\Http\Response
     */
    public function viewQrCode(Request $request)
    {
        try {
            $qrCodeFile = '';
            $sessionObject = new EventSession;

            $eventSessionId         = $request->route('eventSessionId');

            $eventSession           = $sessionObject->getEventSessionById($eventSessionId);

            $data['eventSession']   = $eventSession;

            $qrcode = view('modals.viewQrCode')->with($data)->render();

            return response()->json(['formContent' => $qrcode]);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    
}
