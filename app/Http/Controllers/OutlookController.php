<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Microsoft\Graph\Graph;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use App\Models\Participant;
use App\Models\OutlookCalendarSyncLog;
use Illuminate\Support\Facades\Cache;
use App\Helpers\Helper;

class OutlookController extends Controller
{
    
    protected $apiType; 
    protected $apiBaseUrl;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        ini_set('memory_limit', '4G'); // Set to the desired limit, e.g., 4 gigabytes
        ini_set('max_execution_time', 900); //15 minutes
        ini_set('max_input_time',120);
        $this->apiType              = config('constants.content_type.json');
        $this->apiBaseUrl           = env('AZURE_API_BASE_URL');
    }
    
    
    
    #redirect to Azure 
    public function redirectToAzure(Request $request)
    {
        try { 
            
            //echo env('AZURE_API_BASE_URL'); exit;
            $scopes = env('AZURE_SCOPES');
            //$parameters = ['access_type' => 'offline'];
            return \Socialite::driver('azure')->scopes($scopes)->redirect();
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    #call back from azure
    public function handleAzureCallback()
    {
        try 
        {
            $socialiteUser  = \Socialite::driver('azure')->stateless()->user();
            if (!empty($socialiteUser)) 
            {

                \Session::put('socialiteUser', $socialiteUser);
                
                return redirect()->route('outlook.calendar.creating.event');
            } else 
            {
                //calendar.show
                $route = $this->redirectRoute();
                return redirect()->route($route)->withErrors(['error' => "Unable to find User. Please try again!"]);
            }
        } catch (\Exception $e) 
        {
            $route = $this->redirectRoute();
            return redirect()->route($route)->withErrors(['error' => "You do not have permission"]);
            //return $this->getCustomExceptionMessage($e);
        }
    }

    public function outlookCalendarCreatingEvent()
    {
        // Retrieve the JSON response from the session
        $socialiteUser = \Session::get('socialiteUser');

        //check if user is not logged in 
        $route = $this->redirectRoute();

        if (!empty($socialiteUser)) 
        {
            $response = $this->createEventonOutlook($socialiteUser);
            \Cache::put('outlook_token' , ''); 

            if (!empty($response)) 
            {
                #if response success    
                if (!Arr::get($response, 'error')) 
                {
                    return redirect(route($route))->with('success', "Sync Calendar Successfully.");
                } else 
                {
                    //calendar.show
                    return redirect()->route($route)->withErrors(['error' => "Unable to Sync Calendar. Please try again!"]);
                }
            } else 
            {
                //calendar.show
                return redirect()->route($route)->withErrors(['error' => "Unable to find a response from Outlook Calendar. Please try again!"]);
            }
        } else 
        {
            //calendar.show
            return redirect()->route($route)->withErrors(['error' => "Unable to find User. Please try again!"]);
        }
    }

    #get calender Id to sync data
    public function getCalenderId($user = null)
    {
        try {
            $calendarId = '';
          
            $headers = $this->getHeader($user);

            $params                             = array();
            $params['apiType']                  = $this->apiType;
            $params['apiUrl']                   = $this->apiBaseUrl . "me/calendars";
            $params['httpMethod']               = config('constants.http_methods.get');
            $params['headerParams']             = $headers;

            $apiResponse                        = Helper::sendRequestToGateway($params);

            if (!empty($apiResponse)) 
            {
                // Loop through the calendars and extract the calendar ID of the desired calendar
                foreach ($apiResponse['value'] as $calendar) {
                    // You can add additional logic here to identify the desired calendar
                    $calendarId = $calendar['id'];
                    break; // Assuming you want the first calendar found
                }
            }

            return $calendarId;
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }


    public function createEventonOutlook($user = null)
    {
        try {


            $response = '';

            $userId     = $this->getUserId();
            $calendarId = $this->getCalenderId($user);

            if (!empty($calendarId)) {
                $eventObject = new Event;
                $participantObject = new Participant;
                $OutlookCalendarSyncLogObject = new OutlookCalendarSyncLog;

                //delete event from calendar
                $this->deleteOutlookCalendarEvent($user);

                $headers = $this->getHeader($user);

                $events = $this->getCurrentMonthEvents();

                if (!empty($events)) {
                    $errorCounter = 0;
                    $successCounter = 0;
                    foreach ($events as $event) {

                        //Adding New event
                        $eventId                = Arr::get($event, 'id');
                        $subject                = Arr::get($event, 'title');
                        $outlookEventId         = Arr::get($event, 'outlook_event_id'); 
                        $eventSessionsId        = Arr::get($event, 'eventSessionsId'); 
                        $eventSessionDayId      = Arr::get($event, 'eventSessionDayId'); 
                        
                        if(!empty($eventSessionDayId))
                        {
                            $duration           = Arr::get($event,'eventSessionDayDuration');
                            $startDateTime      = Arr::get($event,'eventSessionDayStartDateTime');
  
                        }
                        else
                        {
                            $duration           = Arr::get($event,'eventSessionDuration');
                            $startDateTime      = Arr::get($event,'eventSessionStartDateTime');
                        }
                        
                        $hours                  = date('H', strtotime($duration));
                        $minutes                = date('i', strtotime($duration));

                        $startDateTime          = date("Y-m-d\TH:i:sP", strtotime($startDateTime));
                        $endDateTime            = date( "Y-m-d\TH:i:sP", strtotime( $startDateTime." + ".$hours." hours ". $minutes." minutes" ) );

                        $eventData['subject']   =  $subject;
                        $eventData['start']     =  ['dateTime' => $startDateTime, 'timeZone' => config('constants.timeZone')];
                        $eventData['end']       =  ['dateTime' => $endDateTime, 'timeZone' => config('constants.timeZone')];
 
                        $notFound = false;
                        if(!empty($outlookEventId))
                        {
                            $params                             = array();
                            $params['apiType']                  = $this->apiType;
                            $params['input']                    = $eventData;
                            $params['apiUrl']                   = $this->apiBaseUrl . 'me/events/'. $outlookEventId;
                            $params['httpMethod']               = config('constants.http_methods.patch');
                            $params['headerParams']             = $headers;

                            try
                            {
                                $apiResponse                        = Helper::sendRequestToGateway($params);
                            
                                if (!empty($apiResponse)) 
                                {
                                    $successCounter++;

                                    $params = array();
                                    $params['event_id'] = $eventId;
                                    $params['user_id']  = $userId;
                                    $params['event_session_id'] = $eventSessionsId;
                                    $params['event_session_day_id'] = $eventSessionDayId;
                                    $params['is_sync']  = 0;

                                    $OutlookCalendarSyncLogObject->updateoutlookCalendarSyncLogviaEvent($params);


                                } else {
                                    $errorCounter++;
                                }
                            }
                            catch (\Exception $e) 
                            {
                                if(!empty($e->getCode()))
                                {
                                    if($e->getCode() == 404)
                                    {
                                        //delete from outlook_calendar_sync_logs w.r.t outlookEventId
                                        $OutlookCalendarSyncLogObject->deleteSyncLogViaOutlookEventId($outlookEventId);
                                        $notFound = true;
                                    }
                                    else
                                    {
                                        $errorCounter++;
                                    }
                                } 
                            }

                        }
                        //else
                        if(empty($outlookEventId) || !empty($notFound))
                        {

                            $params                             = array();
                            $params['apiType']                  = $this->apiType;
                            $params['input']                    = $eventData;
                            $params['apiUrl']                   = $this->apiBaseUrl . 'me/calendars/' . $calendarId . '/events';
                            $params['httpMethod']               = config('constants.http_methods.post');
                            $params['headerParams']             = $headers;

                            $apiResponse                        = Helper::sendRequestToGateway($params);

                            if (!empty($apiResponse)) 
                            {
                                $successCounter++;

                                $outlookNewEventId              = Arr::get($apiResponse, 'id'); // Retrieve the event ID

                                //insert data in logs
                                $logData = array();
                                $logData['participant_id']      = Arr::get($event, 'participant_id');
                                $logData['is_sync']             = 0;
                                $logData['outlook_event_id']    = $outlookNewEventId;
                                $logData['event_id']            = Arr::get($event, 'id');
                                $logData['event_session_id']    = $eventSessionsId;;
                                $logData['event_session_day_id']= $eventSessionDayId;
                                $logData['user_id']             = Arr::get($event, 'user_id');

                                $OutlookCalendarSyncLogObject->insertSyncLog($logData);
                            }
                            else 
                            {
                                $errorCounter++;
                            }

                        }
                        
                    }

                    $response = array('success' => $successCounter, 'error' => $errorCounter, 'total' => count($events));
                }
            }

            return $response;
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    //get current month event from database
    public function getCurrentMonthEvents()
    {
        $month  = date("m");
        $year   = date("Y");

        $userId = $this->getUserId();

        $params = array();
        $params['month']            = $month;
        $params['year']             = $year;
        $params['user_id']           = $userId;


        $eventObject = new Event;

        $events = $eventObject->getEventsForOutlookCalendarSync($params);

        return $events;
    }

    //delete outlook calender event

    public function deleteOutlookCalendarEvent($user = null)
    {

        try {

            $OutlookCalendarSyncLogObject = new OutlookCalendarSyncLog;
            $userId = $this->getUserId();

            $params = array();
            $params['user_id']    = $userId;

            $participantDeletedEvents = $OutlookCalendarSyncLogObject->getParticipantDeletedEvents($params);
           
            if(!$participantDeletedEvents->isEmpty()) 
            {
                $headers = $this->getHeader($user);

                foreach ($participantDeletedEvents as $participantDeletedEvent) 
                {
                    $OutlookCalendarSyncLogId   = Arr::get($participantDeletedEvent, 'id');
                    $outlookEventId             = Arr::get($participantDeletedEvent, 'outlook_event_id'); // Retrieve the event ID
                    //You can loop through $eventsData to delete the events
                    if (!empty($outlookEventId)) 
                    {
                        try
                        {
                            $params                             = array();
                            $params['apiType']                  = $this->apiType;
                            $params['apiUrl']                   = $this->apiBaseUrl . 'me/events/' . $outlookEventId;
                            $params['httpMethod']               = config('constants.http_methods.delete');
                            $params['headerParams']             = $headers;

                            $apiResponse                        = Helper::sendRequestToGateway($params);
                        }
                        catch (\Exception $e) 
                        {
                            if(!empty($e->getCode()))
                            {
                                if($e->getCode() == 404)
                                {
                                    //delete from outlook_calendar_sync_logs w.r.t outlookEventId
                                    $OutlookCalendarSyncLogObject->deleteSyncLogViaOutlookEventId($outlookEventId);
                                }
                            } 
                        }
                    }
                    //delete this event from log table as well
                    $participantDeletedEvent->delete();
                }
            }

            return true;
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function getUserId()
    {
        //validate token
        $userId  = 0;
        if(!empty(Auth::user()))
        {
            $userId = Auth::user()->id;
        }
        else
        {
            $customToken = Cache::get('outlook_token');
            $explodedToken =explode('.',$customToken);
            $userId = end($explodedToken);
        }

        return $userId; 
       
    }

    public function redirectRoute()
    {

        $route = 'login.show';
        if(!empty(Auth::user()))
        {
            $route = 'calendar.show';
        }

        return $route;

    }

    public function getHeader($user=null)
    {
        $headers = null;
        if(!empty($user))
        {
            // Access the access token
            $accessToken = $user->token;

            $headers = [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ];
        }
  
        return $headers;
    }
}
