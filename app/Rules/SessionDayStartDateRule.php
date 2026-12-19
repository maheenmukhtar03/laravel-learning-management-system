<?php

namespace App\Rules;
 
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use App\Models\EventSession;
use App\Models\EventSessionDay;

class SessionDayStartDateRule implements ValidationRule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    
    public function validate($attribute, $value, Closure $fail):void
    {
        $postData = request()->all();

        $sessionObject               = new EventSession;
        $eventSessionDayObject       = new EventSessionDay;

        $eventSessionId             = Arr::get($postData, 'event_session_id'); 
        $sessionDayStartDateTime    = date('Y-m-d H:i:s',strtotime(Arr::get($postData, 'start_date_time')));

        $sessionData = $sessionObject->getEventSessionById($eventSessionId);
        if(!empty($sessionData))
        {
            $sessionStartDateTime             = Arr::get($sessionData, 'start_date_time'); 
            $sessionDuration                  = Arr::get($sessionData, 'duration');
            $hours                            = date('H', strtotime($sessionDuration));
            $minutes                          = date('i', strtotime($sessionDuration));

            $sessionEndDateTime               = date( "Y-m-d H:i:s", strtotime( $sessionStartDateTime." + ".$hours." hours ". $minutes." minutes" ) );

        }

        $checkSessionDaysTimeOverlaps  = $eventSessionDayObject->checkSessionDaysTimeOverlaps($postData);
        
        /*
         * Check Session day date time should be greater than session start date time.
        */  

        if ($sessionDayStartDateTime < $sessionEndDateTime) 
        {
            $fail('Start Date Time should be greater than Session start date time');
            //$this->error ="Start Date Time should be greater than Session start date time";
        }
        elseif($checkSessionDaysTimeOverlaps)
        {
            //The time you’ve selected overlaps with another day in this session. Please select another time.
            $fail('The time you’ve selected overlaps with another day in this session. Please select another time.');
        }
        
       

    }

}
