<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\Helper;
use Illuminate\Support\Arr;
use App\Http\Traits\Zoom\ZoomTrait;

class EventSessionDay extends Model
{
    use HasFactory;
    use ZoomTrait;
    protected $table = 'event_session_days';
    public $timestamps = true;
    protected $fillable = [
        'id',
        'event_session_id',
        'name',
        'start_date_time',
        'duration',
        'location',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];


    public function eventSession()
    {
        return $this->belongsTo(EventSession::class);
    }

    public function locations()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    function insertSessionDay($sessionDayData = array(),$zoomMeeting=0)
    {
        $eventSessionDayId = EventSessionDay::insertGetId($sessionDayData);

        if(!empty($eventSessionDayId))
        {
            //generate QRcode
            $params = array();
            $params['event_session_id']     = Arr::get($sessionDayData,'event_session_id');
            $params['event_session_day_id'] = $eventSessionDayId;
            $file = Helper::generateQRCode($params);
            if (!empty($file)) {
                $params['file'] = $file;
                //update Qr file in event
                $this->updateDayFile($params);
            }

            if(!empty($zoomMeeting))
            {
                $this->createZoomMeeting($eventSessionDayId,$sessionDayData);
            }
            
        }
        
        return $eventSessionDayId;
    }

    function updateDayFile($data = array())
     {
        $eventSessionDayId = Arr::get($data, 'event_session_day_id');
        $file = Arr::get($data, 'file');
        return EventSessionDay::where(['id' => $eventSessionDayId])->update(['file' => $file]);
     }

    function getEventSessionDaysById($sessionDayId=0)
    {
        return  EventSessionDay::where(['id'=>$sessionDayId])->first();
    }

    function getEventSessionDayCount($sessionId=0)
    {
        if($sessionId)
        {
            return EventSessionDay::where(['event_session_id'=>$sessionId])->count();
        }
        else
        {
            return -1;
        }
        
    }

    function updateSessionDay($sessionDayId,$sessionDayData=array(),$zoomMeetingField=0)
    {
        EventSessionDay::where(['id' => $sessionDayId])->update($sessionDayData);

        $this->UpdateZoomMeeting($sessionDayId,$sessionDayData,$zoomMeetingField);
        return true;
    }


    function deleteSessionDay($sessionDayId)
    {

        $sessionDay = self::where('id', $sessionDayId)
            ->first();

        if(!empty($sessionDay))
        {
            if (!empty($sessionDay->file)) 
            {
                //file name
                $fileName = Arr::get($sessionDay, 'file');

                //folder path
                $uploadFolderPath       = config('constants.files.qrCode');

                //file path
                $filePath               = public_path($uploadFolderPath);

                // file name with path
                $fileNameWithPath = $filePath . '/' . $fileName;

                //remove File
                Helper::removeFile($fileNameWithPath);
            }
            

            // Delete the session record
            $sessionDay->delete();
            //session id get by day id

            $sessionId = Arr::get($sessionDay,'event_session_id'); 
             
            // count w.r.t session id
            $countDays = $this->getEventSessionDayCount($sessionId);
           
            if($countDays==0)
            {
                //update days_exist in session table
                $eventSessionObject = new EventSession;
                $data               = array('days_exist' => 0);
                $eventSessionObject->updateDayExist($sessionId, $data);

            }
            
            $this->deleteZoomMeetingBySession($sessionDay);

        }else{
            return false; // Session not found
        }    
            
        // You can also remove related data if needed
        // Example: Remove the is_present value
        // $session->update();

        return true; // Session deleted successfully
    }

    function sessionDayData($params=array())
    {
        $eventId            = Arr::get($params, 'event_id');

        $eventSessionDays   = EventSessionDay::select('event_session_days.name', 'event_session_days.start_date_time', 'event_session_days.location_id')
            ->join('event_sessions', 'event_session_days.event_session_id', '=', 'event_sessions.id')
            ->where('event_sessions.event_id', $eventId)
            ->paginate(config('constants.per_page'));

        return $eventSessionDays;
    }


    function checkSessionDaysTimeOverlaps($param=array())
    {
        $eventSessionId             = Arr::get($param, 'event_session_id'); 
        $eventSessionDayId          = Arr::get($param, 'event_session_day_id'); 
        $sessionDayStartDateTime    = date('Y-m-d H:i:s',strtotime(Arr::get($param, 'start_date_time')));
        
        $query = EventSessionDay::where(['event_session_id'=>$eventSessionId])
        ->where('start_date_time', '<=', $sessionDayStartDateTime)
        ->whereRaw('DATE_ADD(start_date_time, INTERVAL TIME_TO_SEC(duration) SECOND) >= ?', [$sessionDayStartDateTime]);

        if(!empty($eventSessionDayId ))
        {
            $query->where('id','!=',$eventSessionDayId);
        }
        
        $eventSessionDay = $query->count();

        return $eventSessionDay;
    }


    #update Qr file name in event 
    function createZoomMeeting($eventSessionDayId=0,$sessionDayData = array())
    {
        
        $zoomMeetingId = $zoomJoinUrl = '';
        //generate zoom meeting 
        $meetingDetail = array(
            'topic'         => Arr::get($sessionDayData, 'name'),
            'host_name'     => Arr::get($sessionDayData, 'trainer'),
            'type'          => 2, // Scheduled meeting
            "timezone"      => config('constants.zoom_api_time_zone'), // set your timezone
            "start_time"    => date("Y-m-d\TH:i:sP", strtotime(Arr::get($sessionDayData, 'start_date_time'))), // set your start time
            'duration'      => Helper::timeIntoMinutes(Arr::get($sessionDayData, 'duration')), // Meeting duration in minutes
        );

        //call Zoomtrait method createMeeting
        $zoomMeetingData = $this->createMeeting($meetingDetail);
        
        if(!empty($zoomMeetingData))
        {
            $zoomMeetingId  = Arr::get($zoomMeetingData, 'id');
            $zoomJoinUrl    = Arr::get($zoomMeetingData, 'join_url');
        }

        return EventSessionDay::where(['id' => $eventSessionDayId])->update(['zoom_meeting_id' => $zoomMeetingId,'zoom_join_url'=>$zoomJoinUrl]);
    }


    function UpdateZoomMeeting($eventSessionDayId=0,$sessionDayData=array(),$zoomMeetingField=0)
    {
        $eventSessionDayData = $this->getEventSessionDaysById($eventSessionDayId);
        if(!empty($eventSessionDayData))
        {
            $zoomMeetingId = Arr::get($eventSessionDayData, 'zoom_meeting_id');
            if(!empty($zoomMeetingId) && $zoomMeetingField==1)
            {
                $meetingDetail = array(
                    'topic'         => Arr::get($sessionDayData, 'name'),
                    'host_name'     => Arr::get($sessionDayData, 'trainer'),
                    'type'          => 2, // Scheduled meeting
                    "timezone"      => config('constants.zoom_api_time_zone'), // set your timezone
                    "start_time"    => date("Y-m-d\TH:i:sP", strtotime(Arr::get($sessionDayData, 'start_date_time'))), // set your start time
                    'duration'      => Helper::timeIntoMinutes(Arr::get($sessionDayData, 'duration')), // Meeting duration in minutes
                );
                
                $result = $this->updateMeeting($meetingDetail, $zoomMeetingId);
                
                //result empty mean meeting not found
                if(!empty($result['httpCode']))
                {
                    if($result['httpCode']==404)
                    {
                        //create meeting
                        $this->createZoomMeeting($eventSessionDayId,$eventSessionDayData);
                    }
                   
                }
                
            }
            elseif(!empty($zoomMeetingId) && $zoomMeetingField==0)
            {
                $deleted = $this->deleteMeeting($zoomMeetingId);
                
                if(!empty($deleted['httpCode']))
                {
                    EventSessionDay::where(['id' => $eventSessionDayId])->update(['zoom_meeting_id' => '','zoom_join_url'=>'']);   
                }
                
            }
            elseif($zoomMeetingField ==1 && empty($zoomMeetingId))
            {
                //create meeting
                $this->createZoomMeeting($eventSessionDayId,$eventSessionDayData);
            }
            
        }

        return true;
    }


    #Delete zoom meeting
    function deleteZoomMeetingBySession($sessionDay=null)
    {
        if (!empty($sessionDay->zoom_meeting_id)) 
        {
            $this->deleteMeeting($sessionDay->zoom_meeting_id);
        }

        return true;
    }


    function getEventSessionDayCountByDates($startDate='', $endDate='')
    {
        if(!empty($startDate) && !empty($endDate))
        {
            return EventSessionDay::
            where('start_date_time', '>=', $startDate)
            ->where('start_date_time', '<=', $endDate)->count();
        }
        else
        {
            return false;
        }
        
    }

    function checkAttendanceExistForSession($eventSessionId)
    {
        $count = Attendance::join('participants as p', 'p.id', '=', 'attendances.participant_id')
        ->where('p.event_session_id', $eventSessionId)
        ->whereNull('attendances.event_session_day_id')
        ->where('is_present','=','1')
        ->count();
        return $count;
    }
    

  
}
