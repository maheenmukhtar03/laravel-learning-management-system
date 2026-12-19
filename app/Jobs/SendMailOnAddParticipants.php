<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use App\Models\EventSession;
use App\Models\EventSessionDay;
use App\Mail\EventInvitation;
use Illuminate\Support\Facades\Mail;

class SendMailOnAddParticipants implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $participantEmailParams;
    public function __construct($participantEmailParams)
    {
        $this->participantEmailParams = $participantEmailParams;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if(!empty($this->participantEmailParams))
        {
            foreach ($this->participantEmailParams as $participantEmailParams) 
            { 
                $eventSessionId             = Arr::get($participantEmailParams, 'eventSessionId'); 
                $outlookToken               = Arr::get($participantEmailParams, 'outlookToken'); 
                $employeeDataObject         = Arr::get($participantEmailParams, 'employeeDataObject');

                $userEmail                  = Arr::get($employeeDataObject, 'email');
                $username                   = Arr::get($employeeDataObject, 'username');

                if(!empty($userEmail))
                {
                    // Fetch the event session data using the provided event session ID
                    $eventSession = EventSession::with('locations')->find($eventSessionId);

                    if(!empty($eventSession))
                    {
                        // Fetch the event session days
                        $eventSessionDays = EventSessionDay::with('locations')->where('event_session_id', $eventSessionId)->get();
                        
                        // Create a new instance of your Mailable class and pass the event session data, username, and event session days
                        $mail = new EventInvitation($eventSession, $username, $eventSessionDays,$outlookToken);

                        // Specify the recipient using the 'to()' method and send the email
                        Mail::to($userEmail)->send($mail);
                    }
                }
            }    
        }
    }
}
