<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\ReminderMail;
use Mail;
use App\Mail\SampleMail;
use App\Models\EventSession;
use Illuminate\Support\Facades\DB;

class EventReminderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'event:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    // protected $description = 'Command description';
    protected $description = 'Send reminder emails to participants x minutes before the session starts.';


    /**
     * Execute the console command.
     */
    public function handle()
    {
        try 
        {
            #cache clear
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');

            $reminderTime = config('constants.event_reminder_time');

            $systemTime = now();
            $currentTime = now(); //$systemTime->addHours(5);
            $endTime = $currentTime->copy()->addMinutes($reminderTime);

            $eventSessionQuery = DB::table('event_sessions as es')
                ->select('e.id', 'e.title as event_name', 'es.name as event_session_name', 'es.start_date_time', DB::raw("'' as event_session_day_name"), 'u.name', 'u.email', DB::raw("'' as event_session_day_location"), DB::raw("'' as event_session_day_duration"), 'es.duration as event_session_duration', 'es.location as event_session_location', 'es.days_exist as event_session_days_exist')
                ->join('events as e', 'es.event_id', '=', 'e.id')
                ->join('participants as p', 'es.id', '=', 'p.event_session_id')
                ->join('users as u', 'p.user_id', '=', 'u.id')
                ->where('days_exist', 0)
            ->where('es.start_date_time', '>=', $currentTime)
            ->where('es.start_date_time', '<=', $endTime);

            $eventSessionDaysQuery = DB::table('event_sessions as es')
                ->select('e.id', 'e.title as event_name', 'es.name as event_session_name', 'esd.start_date_time', 'esd.name as event_session_day_name', 'u.name', 'u.email', 'esd.location as event_session_day_location', 'esd.duration as event_session_day_duration', 'es.duration as event_session_duration', 'es.location as event_session_location', 'es.days_exist as event_session_days_exist')
                ->join('events as e', 'es.event_id', '=', 'e.id')
                ->join('participants as p', 'es.id', '=', 'p.event_session_id')
                ->join('users as u', 'p.user_id', '=', 'u.id')
                ->join('event_session_days as esd', 'es.id', '=', 'esd.event_session_id')
                ->where('days_exist', 1)
            ->where('esd.start_date_time', '>=', $currentTime)
            ->where('esd.start_date_time', '<=', $endTime);
            $resultSet = $eventSessionQuery->union($eventSessionDaysQuery)->get();
          
            if (!$resultSet->isEmpty()) 
            {

                foreach ($resultSet as $row) {
                    if (!empty($row->email)) {
                        $dataArray = [
                            'eventName' => $row->event_name,
                            'eventSessionName' => $row->event_session_name,
                            'startDateTime' => $row->start_date_time,
                            'eventSessionDayName' => $row->event_session_day_name,
                            'eventSessionDayLocation' => $row->event_session_day_location,
                            'eventSessionDayDuration' => $row->event_session_day_duration,
                            'name' => $row->name,
                            'eventSessionDuration' => $row->event_session_duration,
                            'eventSessionLocation' => $row->event_session_location,
                            'eventSessionDaysExist' => $row->event_session_days_exist,
                        ];
                
                        $this->sendReminderEmail($row->email, $dataArray);
                        
                    }
                }
                
            } else 
            {
                \Log::info("There are no events starting in the next $reminderTime minutes.");
            }

        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }


    public function sendReminderEmail($email, $dataArray)
    {
        try 
        {
            // Create a new instance of the ReminderMail Mailable class and pass the data array
            $mail = new ReminderMail($dataArray);
    
            // Send the reminder email to the specified email address
            Mail::to($email)->send($mail);
    
        } catch (\Exception $e)
        {
            \Log::error($e->getMessage());
            return false;
        }
    }
}
