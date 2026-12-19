<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Model\Event;
use App\Model\EventSession;
use App\Model\Participant;
use App\Model\User;
use App\Model\EventSessionDay;
use Illuminate\Support\Arr;


class Attendance extends Model
{
    use HasFactory;
    protected $table = 'attendances';
    protected $fillable = [
        'id',
        'participant_id',
        'event_session_id',
        'event_session_day_id',
        'is_present',
        'remarks',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    function participantAttendanceData($params=array())
    {
        $eventId            = Arr::get($params, 'event_id');
        $pagination         = Arr::get($params, 'pagination');
        $selectedSession    = Arr::get($params, 'selected_session');

        $query = DB::table('events as e')
        ->select(
            DB::raw('(SELECT COUNT(*) FROM `attendances` WHERE is_present=1 AND  participant_id =a.participant_id) as present'),
            DB::raw('(SELECT COUNT(*) FROM event_session_days WHERE event_session_id = p.event_session_id) as session_days_count'),
            'e.id as event_id',
            'es.id as event_session_id',
            'es.name as session_name',
            'p.id as participant_id',
            'a.is_present',
            'u.name as user_name',
            'u.email as user_email',
            'a.event_session_day_id',
            'u.employee_id as employee_id',
        )
        ->join('event_sessions as es', 'es.event_id', '=', 'e.id')
        ->join('participants as p', 'p.event_session_id', '=', 'es.id')
        ->join('users as u', 'u.id', '=', 'p.user_id')
        ->leftJoin('attendances as a', 'a.participant_id', '=', 'p.id')
        ->where('e.id', $eventId);

        if(!empty($selectedSession))
        {
            $query->where('es.id', $selectedSession);  
        }

        $query->groupBy('employee_id');
        //->paginate(config('constants.per_page'));  
        
        if(!empty($pagination))
        {
            $participantAttendance = $query->paginate(config('constants.per_page'));  
        }
        else{
            $participantAttendance = $query->get();
        }

        
      
        return $participantAttendance;
    }

    function getAttendanceByParticipantId($participantId=0)
    {
        return Attendance::where(['participant_id'=>$participantId])->get();
    }
}
