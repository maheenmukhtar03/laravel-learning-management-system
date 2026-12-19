<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class Event extends Model
{
    use HasFactory;
    protected $table = 'events';
    public $timestamps = true;
    protected $fillable = [
        'id',
        'trainer',
        'title',
        'selectedColor',
        'file',
        'details',
        'region',
        'type',
        'unit',
        'mode_of_session',
        'audience',
        'max_nomination',
        'expected_nomination',
        'estimated_budget',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public function eventSessions()
    {
        return $this->hasMany(EventSession::class); //'event_id', 'id'
    }

    #get event By id
    function getEventById($eventId = 0, $selectedColumns=array())
    {
        $query = Event::where(['id' => $eventId]);

        if (!empty($selectedColumns)) {
            $query->select($selectedColumns);
        }

        $event = $query->first();

        return $event;
    }

    #insert event
    function insertEvent($data = array())
    {
        $id = Event::insertGetId($data);
        return $id;
    }

   
    #get all events With pagination
    function getAllEvents()
    {
        return $events = Event::paginate(config('constants.per_page'));
    }

    #get events date wise
    function getEventsDateWise($params = array())
    {
        $month  = Arr::get($params, 'month');
        $year   = Arr::get($params, 'year');
        $userId = Arr::get($params, 'user_id');

        if (!Auth::user()->hasRole(config('constants.roles.admin'))) {
            $query =  Event::whereHas('eventSessions.participants', function ($query) use ($userId, $month, $year) {
                $query->where('participants.user_id', $userId);
                $query->whereYear('start_date_time', '=', $year)
                    ->whereMonth('start_date_time', '=', $month);
            })->with(['eventSessions' => function ($query) use ($userId) {
                $query->whereHas('participants', function ($query) use ($userId) {
                    $query->where('participants.user_id', $userId);
                });
            }]);

            $query->orWhereHas('eventSessions.eventSessionDays', function ($query) use ($year, $month) {
                $query->whereYear('start_date_time', '=', $year)
                    ->whereMonth('start_date_time', '=', $month);
            });

            $events = $query->get();

        } else {
            $query = Event::with('eventSessions.eventSessionDays');

            $query->whereHas('eventSessions', function ($query)  use ($month, $year) {
                $query->whereYear('start_date_time', '=', $year)
                    ->whereMonth('start_date_time', '=', $month);
            });

            $query->orWhereHas('eventSessions.eventSessionDays', function ($query) use ($year, $month) {
                $query->whereYear('start_date_time', '=', $year)
                    ->whereMonth('start_date_time', '=', $month);
            });

            $events = $query->get();
        }

        return $events;
    }

    //check user id is valid for event id w.r.t date and time
    function getEventsForOutlookCalendarSync($params = array())
    {
        $month  = Arr::get($params, 'month');
        $year   = Arr::get($params, 'year');
        $userId = Arr::get($params, 'user_id');

        $query = Event::select(
            'events.*',
            'event_sessions.id as eventSessionsId',
            'event_sessions.name as eventSessionName',
            'event_sessions.start_date_time as eventSessionStartDateTime',
            'event_sessions.duration as eventSessionDuration',
            'event_sessions.location_id as eventSessionLocation',
            'event_session_days.id as eventSessionDayId',
            'event_session_days.name as eventSessionDayName',
            'event_session_days.start_date_time as eventSessionDayStartDateTime',
            'event_session_days.duration as eventSessionDayDuration',
            'event_session_days.location_id as eventSessionDayLocation',
            'participants.id as participant_id',
            'participants.user_id',
            //'participants.is_present',
            \DB::raw('CASE WHEN outlook_calendar_sync_logs.event_session_day_id IS NOT NULL THEN outlook_calendar_sync_logs2.outlook_event_id ELSE outlook_calendar_sync_logs.outlook_event_id END as outlook_event_id'),
            'outlook_calendar_sync_logs.is_sync'
        )

            ->Join('event_sessions', function ($join) {
                $join->on('events.id', '=', 'event_sessions.event_id');
            })

            ->leftJoin('event_session_days', function ($join) {
                $join->on('event_sessions.id', '=', 'event_session_days.event_session_id');
            })

            ->Join('participants', function ($join) {
                $join->on('event_sessions.id', '=', 'participants.event_session_id');
            })

            ->leftJoin('outlook_calendar_sync_logs', function ($join) {
                $join->on('event_sessions.id', '=', 'outlook_calendar_sync_logs.event_session_id');
            })

            ->leftJoin('outlook_calendar_sync_logs as outlook_calendar_sync_logs2', function ($join) {
                $join->on('event_session_days.id', '=', 'outlook_calendar_sync_logs2.event_session_day_id');
            });

            // ->whereNull('outlook_calendar_sync_logs.event_session_day_id')
            // ->orWhere('event_session_days.id', '=', 'outlook_calendar_sync_logs.event_session_day_id');

        $query->where(function ($q1) {
            $q1->whereNull('outlook_calendar_sync_logs.id')
                ->orWhere(['outlook_calendar_sync_logs.is_sync' => 0]);
        });

        $query->where(function ($q2) {
            $q2->whereNull('outlook_calendar_sync_logs2.event_session_day_id')
                ->orWhere('event_session_days.id', '=', \DB::raw('outlook_calendar_sync_logs2.event_session_day_id'));
        });

        $query->where(['participants.user_id' => $userId]);

        $query->where(function ($q3) use ($month, $year) {
            $q3->whereYear('event_sessions.start_date_time', '=', $year)
                ->whereMonth('event_sessions.start_date_time', '=', $month);
        });
        
        $query->groupBy('eventSessionDayId','eventSessionsId');
        // echo $query->toSql();
        // exit;


        $events = $query->get();

        return $events;
    }

    function updateEvent($id, $data = array())
    {
        return Event::where(['id' => $id])
            ->update($data);
    }

    function participantData($params=array())
    {
        $eventId            = Arr::get($params, 'event_id');
        $pagination         = Arr::get($params, 'pagination');
        $selectedSession    = Arr::get($params, 'selected_session');
        
        
        $query   = DB::table('events AS e')
            ->select('e.id AS event_id', 'es.id AS event_session_id', 'es.name AS session_name', 'p.id AS participant_id', 'u.name AS user_name', 'u.email AS user_email', 'u.id AS user_id', 'u.employee_id as employee_id')
            ->join('event_sessions AS es', 'es.event_id', '=', 'e.id')
            ->join('participants AS p', 'p.event_session_id', '=', 'es.id')
            ->join('users AS u', 'u.id', '=', 'p.user_id')
            ->where('e.id', $eventId);        //optimize query   

        if(!empty($selectedSession))
        {
            $query->where('es.id', $selectedSession);  
        }
        
        if(!empty($pagination))
        {
            $participants = $query->paginate(config('constants.per_page'));  
        }
        else{
            $participants = $query->get();
        }
        
        return $participants;

    }

    function getEventCount()
    {
        return Event::count();
    }

    function getUpcomingEvents($time)
    {
        $upcomingEvents = DB::table('event_sessions AS es')
        ->select('es.start_date_time', 'es.event_id','es.duration', 'e.title')
        ->join('events AS e', 'es.event_id', '=', 'e.id')
        ->where('es.start_date_time', '>=', now())
        ->where('es.start_date_time', '<=', now()->addDays($time))
        ->groupBy('e.title')
        ->paginate(config('constants.per_page'));

        return $upcomingEvents;
    }

}
