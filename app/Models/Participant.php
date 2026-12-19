<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Participant extends Model
{
    use HasFactory;
    protected $table = 'participants';
    protected $fillable = [
        'id',
        'event_session_id',
        'user_id',
        'outlook_token',
        'created_at',
        'updated_at'
    ];

    // public function event()
    // {
    //     return $this->belongsTo(Event::class);
    // }

    public function eventSession()
    {
        return $this->belongsToMany(EventSession::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getParticipantId($userId=0,$eventSessionId=0)
    {
        $participantData = Participant::select('id')->where(['user_id'=>$userId,'event_session_id'=>$eventSessionId])->first();
        $participantId = Arr::get($participantData, 'id',0);

        return $participantId;
    }

    function insertParticipant($participantData=array())
    {
        $participantId = Participant::insertGetId($participantData);
        return $participantId;
    }

    //check already mark attendance
    function checkAttendanceExist($params=array())
    {
        $userId             = Arr::get($params, 'user_id');
        $eventSessionId     = Arr::get($params, 'event_session_id');
        $eventSessionDayId  = Arr::get($params, 'event_session_day_id');
        $participantId      = Arr::get($params, 'participant_id');

        $query = Attendance::where(['participant_id'=>$participantId,'is_present'=>1]);

        //check for event_session_day is not null
        if ($eventSessionDayId !== null) {
            $query->where('event_session_day_id', '=', $eventSessionDayId);
        } else {
            $query->where('event_session_day_id', '=', 0);
        }

        return $query->count();
    }

    function checkIsUserValid($params=array())
    {
        $userId             = Arr::get($params, 'user_id');
        $eventSessionId     = Arr::get($params, 'event_session_id');
        $eventSessionDayId  = Arr::get($params, 'event_session_day_id');
        $requestDateTime    = date('Y-m-d H:i:s',strtotime(Arr::get($params, 'request_date_time')));
        $participantId      = Arr::get($params, 'participant_id');

        //check for event_session_day is not null
        if (!empty($eventSessionDayId)) 
        {
            return Participant::
             join('event_sessions as es', 'es.id', '=', 'event_session_id')
            ->leftJoin('event_session_days as esd', 'esd.event_session_id', '=', 'es.id')
            ->where('user_id', '=', $userId)
            ->where('esd.event_session_id', '=', $eventSessionId)
            ->where('esd.id', '=', $eventSessionDayId)
            ->where('esd.start_date_time', '<=', $requestDateTime)
            ->whereRaw('DATE_ADD(esd.start_date_time, INTERVAL TIME_TO_SEC(esd.duration) SECOND) >= ?', [$requestDateTime])
            ->count();
        } 
        else 
        {
            return Participant::
            join('event_sessions as es', 'es.id', '=', 'event_session_id')
            ->where(['user_id'=>$userId,'event_session_id'=>$eventSessionId])
            ->where('start_date_time', '<=', $requestDateTime)
            //sum of start_date_time column with  duration column
            ->whereRaw('(DATE_ADD(start_date_time, INTERVAL TIME_TO_SEC(duration) SECOND) >= ?)', [$requestDateTime]) 
            ->count();
        }

        
        
        // return Participant::with('eventSession')
        // ->where(['user_id'=>$userId,'event_session_id'=>$eventSessionId])
        // ->where('start_date_time', '>=', $requestDateTime)  
        // //->where('end_date_time', '<=', $requestDateTime)  
        // ->count();
    }


    function markAttendance($params=array())
    {
        $userId             = Arr::get($params, 'user_id');
        $eventSessionId     = Arr::get($params, 'event_session_id');
        $eventSessionDayId  = Arr::get($params, 'event_session_day_id');
        $participantId      = Arr::get($params, 'participant_id');

        $attendanceData = array(
            'participant_id' =>$participantId,
            'event_session_day_id'=>$eventSessionDayId,
            'is_present' =>config('constants.attendance_code.present'),
            'remarks'=>'',
            'created_by' =>$userId,
        );
        return Attendance::insertGetId($attendanceData);
    }

    function deleteParticipant($eventSessionId, $userId)
    {
        $participant = self::where('event_session_id', $eventSessionId)
                        ->where('user_id', $userId)
                        ->first();

        if (!$participant) {
            return false; // Participant not found
        }

        // Delete the participant record
        $participant->delete();

        // You can also remove related data if needed
        // Example: Remove the is_present value
        // $participant->update(['is_present' => null]);

        return true; // Participant deleted successfully
    }

    function checkParticipantExist($params=array())
    {
        $userIds            = Arr::get($params, 'user_id');
        $eventId            = Arr::get($params, 'event_id');
        
        $participants = User::select('users.id', 'users.name', 'users.email', 'users.employee_id')
        ->join('participants', 'users.id', '=', 'participants.user_id')
        ->join('event_sessions', 'participants.event_session_id', '=', 'event_sessions.id')
        ->join('events', 'event_sessions.event_id', '=', 'events.id')
        ->where('events.id', $eventId)
        ->whereIn('participants.user_id', $userIds)
        ->get();
      
        return $participants;
    }

    function updateOutlookEventId($params=array())
    {
        $participantId             = Arr::get($params, 'participant_id');
        $outlookEventId            = Arr::get($params, 'outlook_event_id');

        return Participant::where(['id'=>$participantId])->update(['outlook_event_id' => $outlookEventId]);
    }


    function getParticipantDataById($participantId=0)
    {
        return Participant::with('user')->where(['id'=>$participantId])->first();
    }


    function markAttendanceByAdmin($params=array())
    {
        $userId             = Arr::get($params, 'user_id');
        $eventSessionId     = Arr::get($params, 'event_session_id');
        $eventSessionDayId  = Arr::get($params, 'event_session_day_id');
        $participantId      = Arr::get($params, 'participant_id');
        $isPresent          = Arr::get($params, 'is_present');

        
        
        $attendanceData = array();

        if(!empty($eventSessionDayId))
        {
            
            $explodedEventSessionDayId  = explode(',',$eventSessionDayId);
            $explodedIsPresent          = explode(',',$isPresent);

        

            if(!empty($explodedEventSessionDayId))
            {
                foreach($explodedEventSessionDayId as $key =>$value)
                {
                    $isPresentIndex = 0;
                    if(!empty($explodedIsPresent[$key]))
                    {
                        $isPresentIndex =  $explodedIsPresent[$key];
                    }
                    
                    $attendanceData = array(
                        'participant_id' =>$participantId,
                        'event_session_day_id'=>$value,
                        'is_present' =>$isPresentIndex, //string
                        'remarks'=>'',
                        'created_by' =>$userId,

                    );
                    $attendanceSavedData = Attendance::where(['participant_id' => $participantId, 'event_session_day_id' => $value])->first(); 


                    if(!empty($attendanceSavedData->participant_id) && ($attendanceSavedData->event_session_day_id) )
                    {

                        Attendance::where(['participant_id' =>$participantId, 'event_session_day_id' => $value])->update(['is_present' =>$isPresentIndex]);
                        
                    }else{

                        Attendance::insertGetId($attendanceData);
                    }
                }
            }
                
            return true;
        }
        else
        {
            $attendanceData = array(
                'participant_id' =>$participantId,
                'event_session_day_id'=>$eventSessionDayId,
                'is_present' =>$isPresent, //string
                'remarks'=>'',
                'created_by' =>$userId,
            );
            $attendanceSavedData = Attendance::where(['participant_id' =>$participantId])->first();
        
            if(!empty($attendanceSavedData->participant_id))
            {

                return Attendance::where(['participant_id' =>$participantId])->update(['is_present' =>$isPresent]);
                
            }else{

                return Attendance::insertGetId($attendanceData);
            }
        }
    }

    public function participantTokenValidate($token='')
    {
        return Participant::where(['outlook_token'=>$token])->count();
    }


}
