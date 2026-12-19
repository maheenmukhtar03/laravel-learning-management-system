<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class OutlookCalendarSyncLog extends Model
{
    use HasFactory;
    protected $table = 'outlook_calendar_sync_logs';
    protected $fillable = [
        'id',
        'participant_id',
        'outlook_event_id',
        'event_id',
        'user_id',
        'created_at',
        'updated_at'
    ];


    public function getParticipantDeletedEvents($params = array())
    {
        $userId             = Arr::get($params, 'user_id');


        $outlookCalendarSyncLog = OutlookCalendarSyncLog::select('outlook_calendar_sync_logs.id', 'outlook_calendar_sync_logs.outlook_event_id')
        ->leftJoin('participants', function ($join) {
            $join->on('outlook_calendar_sync_logs.participant_id', '=', 'participants.id');
        })
        ->leftJoin('event_sessions', function ($join) {
            $join->on('outlook_calendar_sync_logs.event_session_id', '=', 'event_sessions.id');
        })
        ->leftJoin('event_session_days', function ($join) {
            $join->on('outlook_calendar_sync_logs.event_session_day_id', '=', 'event_session_days.id');
        })
        ->where(function ($query) {
            $query->whereNull('participants.id')
                ->orWhereNull('participants.event_session_id')
                ->orWhere(function ($subquery) {
                    $subquery->whereNotNull('outlook_calendar_sync_logs.event_session_day_id')
                        ->whereNull('event_session_days.id');
                });
        })
        ->where('outlook_calendar_sync_logs.user_id', '=',  $userId)
        //  echo $outlookCalendarSyncLog->toSql();
        // exit;
        ->get();

        return $outlookCalendarSyncLog;
    }


    #insert event
    function insertSyncLog($data = array())
    {
        $id = OutlookCalendarSyncLog::insertGetId($data);
        return $id;
    }

    function updateoutlookCalendarSyncLogviaEvent($params=array())
    {
        $userId              = Arr::get($params, 'user_id');
        $eventId             = Arr::get($params, 'event_id');
        $eventSessionsId     = Arr::get($params, 'event_session_id');
        $eventSessionDayId   = Arr::get($params, 'event_session_day_id');
        $isSync              = Arr::get($params, 'is_sync');

        $whereCondition = array();

        if(!empty($eventId))
        {
            $whereCondition['event_id'] =$eventId;
        }

        if(!empty($userId))
        {
            $whereCondition['user_id'] =$userId;
        }

        if(!empty($eventSessionsId))
        {
            $whereCondition['event_session_id'] =$eventSessionsId;
        }

        if(!empty($eventSessionDayId))
        {
            $whereCondition['event_session_day_id'] =$eventSessionDayId;
        }

        return OutlookCalendarSyncLog::where($whereCondition)->update(['is_sync' => $isSync]);
    }


    function deleteSyncLogViaOutlookEventId($outlookEventId=0)
    {
        return OutlookCalendarSyncLog::where(['outlook_event_id'=>$outlookEventId])->delete();
    }


}
