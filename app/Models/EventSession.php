<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\Helper;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Http\Traits\Zoom\ZoomTrait;

class EventSession extends Model
{
    use HasFactory;
    use ZoomTrait;
    protected $table = 'event_sessions';
    public $timestamps = true;
    protected $fillable = [
        'id',
        'event_id',
        'name',
        'file',
        'start_date_time',
        'duration',
        'location',
        'trainer',
        'days_exist',
        'zoom_meeting_id',
        'zoom_join_url',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function participants()
    {
        return $this->hasMany(Participant::class); //'event_session_id', 'id'
    }

    //Event session days with locations
    public function eventSessionDays()
    {
        return $this->hasMany(EventSessionDay::class)->with('locations');
    }

    // public function eventSessionDayswithLocations()
    // {
    //     return $this->hasMany(EventSessionDay::class)->with('locations');
    // }

    public function locations()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    function insertSession($sessionData=array(),$zoomMeeting=0)
    {

        $eventSessionId = EventSession::insertGetId($sessionData);

        if(!empty($eventSessionId))
        {
            //generate QRcode
            $params = array();
            $params['event_session_id'] = $eventSessionId;
            $file = Helper::generateQRCode($params);
            if (!empty($file)) {
                $params['file'] = $file;
                //update Qr file in event
                $this->updateFile($params);
            }

            if(!empty($zoomMeeting))
            {
                $this->createZoomMeeting($eventSessionId,$sessionData);
            }
           
            
        }
        
        return $eventSessionId;
    }

    #update Qr file name in event 
    function updateFile($data = array())
    {
        $eventSessionId = Arr::get($data, 'event_session_id');
        $file = Arr::get($data, 'file');
        return EventSession::where(['id' => $eventSessionId])->update(['file' => $file]);
    }


    function getEventSessionById($sessionId=0,$selectedColumns=array())
    {
        $query = EventSession::where(['id' => $sessionId]);

        if (!empty($selectedColumns)) {
            $query->select($selectedColumns);
        }

        $eventSession = $query->first();

        return $eventSession;
    }
    
    function getEventSessionCount($eventId=0)
    {
        if($eventId)
        {
            return EventSession::where(['event_id'=>$eventId])->count();
        }
        else
        {
            return false;
        }
        
    }

    
    function updateSession($sessionId,$data=array(),$zoomMeetingField=0)
    {
        
        EventSession::where(['id' => $sessionId])->update($data);
        $this->UpdateZoomMeeting($sessionId,$zoomMeetingField);
        return true;
    }


    function deleteSession($eventId, $sessionId)
    {
        $session = self::where('event_id', $eventId)
        ->where('id', $sessionId)
        ->first();

        //delete zoom meeting
        $this->deleteZoomMeetingBySession($session);

        if (!empty($session->file)) 
        {
            //file name
            $fileName = Arr::get($session, 'file');

            //folder path
            $uploadFolderPath       = config('constants.files.qrCode');

            //file path
            $filePath               = public_path($uploadFolderPath);

            // file name with path
            $fileNameWithPath = $filePath . '/' . $fileName;

            //remove File
            Helper::removeFile($fileNameWithPath);
        }
        // First, delete the participants associated with the given session
        Participant::where('event_session_id', $sessionId)->delete();

        //Delete the days in the session
        EventSessionDay::where('event_session_id', $sessionId)->delete();

        // Then, delete the session record itself

        if (!$session) {
            return false; // Session not found
        }

        // Delete the session record
        $session->delete();

        // You can also remove related data if needed
        // Example: Remove the is_present value
        // $session->update();

        return true; // Session deleted successfully
    }
    
    function updateDayExist($id, $data = array())
    {
        return EventSession::where(['id' => $id])
            ->update($data);
    }
    
    function sessionData($params=array())
    {   
        $eventId  = Arr::get($params, 'event_id');
        $userId   = Arr::get($params, 'user_id');


        $query = EventSession::select(
            'event_sessions.*'
        )
        ->with('participants')
        ->with('eventSessionDays')
        ->with('locations')
        ->where('event_id', $eventId);

        if (!Auth::user()->hasRole(config('constants.roles.admin'))) {
            $query->whereHas('participants', function ($query) use ($userId) {
                $query->where('participants.user_id', $userId);
            });
        }


        $sessions = $query->paginate(config('constants.per_page'));
        return $sessions;
    }


    function getEventSessionWithDays($eventSessionId=0)
    {

        return EventSession::with('eventSessionDays')->where(['id'=>$eventSessionId])->get();

    }


    #update Qr file name in event 
    function createZoomMeeting($eventSessionId=0,$sessionData = array())
    {
        
        $zoomMeetingId = $zoomJoinUrl = '';
        //generate zoom meeting 
        $meetingDetail = array(
            'topic'         => Arr::get($sessionData, 'name'),
            'host_name'     => Arr::get($sessionData, 'trainer'),
            'type'          => 2, // Scheduled meeting
            "timezone"      => config('constants.zoom_api_time_zone'), // set your timezone
            "start_time"    => date("Y-m-d\TH:i:sP", strtotime(Arr::get($sessionData, 'start_date_time'))), // set your start time
            'duration'      => Helper::timeIntoMinutes(Arr::get($sessionData, 'duration')), // Meeting duration in minutes
        );

        //call Zoomtrait method createMeeting
        $zoomMeetingData = $this->createMeeting($meetingDetail);
        
        if(!empty($zoomMeetingData))
        {
            $zoomMeetingId  = Arr::get($zoomMeetingData, 'id');
            $zoomJoinUrl    = Arr::get($zoomMeetingData, 'join_url');
        }

        return EventSession::where(['id' => $eventSessionId])->update(['zoom_meeting_id' => $zoomMeetingId,'zoom_join_url'=>$zoomJoinUrl]);
    }

    function UpdateZoomMeeting($sessionId=0,$zoomMeetingField=0)
    {
        $eventSessionData = $this->getEventSessionById($sessionId);
        if(!empty($eventSessionData))
        {
            $zoomMeetingId = Arr::get($eventSessionData, 'zoom_meeting_id');
            if(!empty($zoomMeetingId) && $zoomMeetingField ==1)
            {
                $meetingDetail = array(
                    'topic'         => Arr::get($eventSessionData, 'name'),
                    'host_name'     => Arr::get($eventSessionData, 'trainer'),
                );
                
                $result = $this->updateMeeting($meetingDetail, $zoomMeetingId);
         
                //result empty mean meeting not found
                if(!empty($result['httpCode']))
                {
                    if($result['httpCode']==404)
                    {
                        //create meeting
                        $this->createZoomMeeting($sessionId,$eventSessionData);
                    }
                   
                }
            }
            elseif(!empty($zoomMeetingId) && $zoomMeetingField ==0)
            {
                //call Zoomtrait method deleteMeeting
                $deleted = $this->deleteMeeting($zoomMeetingId);
                
                if(!empty($deleted['httpCode']))
                {
                    EventSession::where(['id' => $sessionId])->update(['zoom_meeting_id' => '','zoom_join_url'=>'']);   
                }
                
            }
            elseif($zoomMeetingField ==1 && empty($zoomMeetingId))
            {
                //create meeting
                $this->createZoomMeeting($sessionId,$eventSessionData);
            }
            
        }

        return true;
    }

    #delete zoom meeting
    function deleteZoomMeetingBySession($session=null)
    {
        if (!empty($session->zoom_meeting_id)) 
        {
            //call Zoomtrait method deleteMeeting
            $this->deleteMeeting($session->zoom_meeting_id);

            if(!empty($session->days_exist))
            {
                //remove all days meeting 
                $eventSessionDays = EventSessionDay::where('event_session_id', $session->id)->pluck('zoom_meeting_id')->toArray();
               
                if(!empty($eventSessionDays))
                {   
                    foreach($eventSessionDays as $zoomMeetingId)
                    {
                        if(!empty($zoomMeetingId))
                        {
                            $this->deleteMeeting($zoomMeetingId);
                        }

                    }
                }
                
            }
            
        }
        return true;
    }

    public function getLocation()
    {
        $locationsWithSessions = Location::join('event_sessions', 'event_sessions.location_id', '=', 'locations.id')
        ->select('locations.*', 'event_sessions.*')
        ->get();
    }


    function getEventSessionCountByDates($startDate='', $endDate='')
    {
        if(!empty($startDate) && !empty($endDate))
        {
            return EventSession:: where('start_date_time', '>=', $startDate)
            ->where('start_date_time', '<=', $endDate)->count();
        }
        else
        {
            return false;
        }
        
    }

}
