<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use App\Models\Event;
use App\Models\Participant;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CreateEventRequest;
use Illuminate\Support\Carbon;
use App\Models\OutlookCalendarSyncLog;
use App\Models\EventSession;
use App\Models\EventSessionDay;
use App\Models\User;
use App\Models\Attendance;
use App\Models\EventDocument;
use App\Http\Requests\EventDocumentRequest;
use Intervention\Image\Facades\Image as Image;
use App\Http\Traits\Zoom\ZoomTrait;
use App\Models\Answer;
use App\Models\FeedbackQuestion;
use App\Models\EmployeeFeedback;
use App\Models\Holiday;

class EventController extends Controller
{
    use ZoomTrait;
    
    public function getForm(Request $request)
    {
        $data['modalId'] = $request->route('modalId');
        $formContent = view('modals.includes.createEventForm')->with($data)->render();

        return response()->json(['formContent' => $formContent]);
    }


    /**
     * Insert event data
     * 
     * @param Event $event
     * 
     * @return \Illuminate\Http\Response
     */
    public function insert(CreateEventRequest $request)
    {        

        $validateValues     = $request->validated();
        
        if (!empty($validateValues)) {
            $userId         = Auth::user()->id;
            $title          = Arr::get($validateValues, 'title');
            $trainer        = Arr::get($validateValues, 'trainer');
            $selectedColor  = $request->input('selectedColor');
            $startDateTime  = date('Y-m-d H:i:s', strtotime(Arr::get($validateValues, 'start_date_time')));
            $hours          = Arr::get($validateValues, 'duration_hours');
            $minutes        = Arr::get($validateValues, 'duration_minutes');
            $totalTime      = ($hours * 60) + $minutes;
  
            $location               = Arr::get($validateValues, 'location');
            $region                 = Arr::get($validateValues, 'region');
            $type                   = Arr::get($validateValues, 'type');
            $unit                   = Arr::get($validateValues, 'unit');
            $mode                   = Arr::get($validateValues, 'mode_of_session');
            $audience               = Arr::get($validateValues, 'audience');
            $maxNomination          = Arr::get($validateValues, 'max_nomination');
            $estimatedBudget        = Arr::get($validateValues, 'estimated_budget');
            $expectedNomination     = Arr::get($validateValues, 'expected_nomination');
            $details                = Arr::get($validateValues, 'details');
            $zoomMeeting            = Arr::get($validateValues, 'zoom_meeting',0);

            //check holiday exist 
            $holidayObject      = new Holiday;
            $holidaysCount      = $holidayObject->checkHolidayAlreadyExist($startDateTime);
            if(!empty($holidaysCount))
            {
                return response()->json(['message' => "There is a holiday on the provided date.", 'status' => false]);
            }
            
            $data           = array(
                "created_by"                    => $userId,
                "title"                         => $title,
                "trainer"                       => $trainer,
                "selectedColor"                 => $selectedColor,
                "region"                        => $region,
                "type"                          => $type,
                "unit"                          => $unit,
                "mode_of_session"               => $mode,
                "audience"                      => $audience,
                "max_nomination"                => $maxNomination,
                "estimated_budget"              => $estimatedBudget,
                "expected_nomination"           => $expectedNomination,
                "details"                       => $details,

            );
            $eventObject = new Event;

            //insert event
            $eventId = $eventObject->insertEvent($data);

            //inserting values in session
            if(!empty($eventId))
            {
                $duration       = gmdate("H:i", $totalTime * 60);
                $sessionData    = array(
                    "event_id"          => $eventId,
                    "name"              => 'Session 1',
                    "start_date_time"   => $startDateTime,
                    "duration"          => $duration,
                    "location_id"       => $location,
                    "trainer"           => $trainer,
                    "created_by"        => $userId,
                );
                $sessionObject = new EventSession;
                $sessionId     = $sessionObject->insertSession($sessionData,$zoomMeeting);
                
            return response()->json(['message' => "Event created successfully", 'status' => true]);
            }
            else
            {
                return response()->json(['message' => "Event could not be created", 'status' => false]);
            }
        }
    }

    //Calender Show
    public function show()
    {
        return view('calendar.index');
    }

    public function calendarEvents(Request $request)
    {
        $month  = $request->input('month');
        $year   = $request->input('year');
        $userId = Auth::user()->id;

        $eventObject = new Event;
        $holidayObject = new Holiday;

        $params             = array();
        $params['month']    = $month;
        $params['year']     = $year;
        $params['user_id']  = $userId;

        $formattedEvents = [];
        $events     = $eventObject->getEventsDateWise($params);
        $holidays   = $holidayObject->getMonthHolidays($params);

        if(!empty($holidays))
        {
           
            foreach ($holidays as $holiday) 
            {
                $allDay = false;
                if(date("Y-m-d", strtotime(Arr::get($holiday,'start_date_time'))) === date("Y-m-d", strtotime(Arr::get($holiday,'end_date_time'))))
                {
                    $allDay = true;
                }
                
                $holidayDetail['holidayId']         = Arr::get($holiday,'id');
                $holidayDetail['allDay']            = $allDay;
                $holidayDetail['type']              = config('constants.holiday');
                $holidayDetail['backgroundColor']   = config('constants.holiday_color_code');
                $holidayDetail['borderColor']       = config('constants.holiday_color_code');
                $holidayDetail['headings']          = Arr::get($holiday,'title');
                $holidayDetail['title']             = Arr::get($holiday,'title');
                $holidayDetail['start']             = Arr::get($holiday,'start_date_time');
                $holidayDetail['end']               = Arr::get($holiday,'end_date_time');

                $formattedEvents[]                  = $holidayDetail; //FFA500
            }
        }

        if(!empty($events))
        {

            foreach ($events as $event) 
            {
                
                $allDay = true;
                if (Auth::user()->hasRole(config('constants.roles.admin'))) 
                {
                    $link = route('events.editForm', ['event' => $event->id]);
                } 
                else 
                {
                    $link = route('events.detail', ['event' => $event->id]);
                }


                $eventDetail['id']                  = Arr::get($event,'id');
                //$eventDetail['title']               = Arr::get($event,'title');
                $eventDetail['backgroundColor']     = Arr::get($event,'selectedColor');
                $eventDetail['borderColor']         = Arr::get($event,'selectedColor');
                $eventDetail['details']             = Arr::get($event,'details');
                $eventDetail['allDay']              = $allDay;
                $eventDetail['link']                = $link;
                $eventDetail['trainer']             = Arr::get($event,'trainer');

                
                if(!empty($event->eventSessions))
                {
                    foreach ($event->eventSessions as $session) 
                    {
                                 
                        $eventSessionDays = Arr::get($session,'eventSessionDays',array());

                        if($eventSessionDays->isNotEmpty())
                        {
                            foreach ($session->eventSessionDays as $day) {
                                
                                $duration           = Arr::get($day,'duration');
                                $startDateTime      = Arr::get($day,'start_date_time');

                                $hours               = date('H', strtotime($duration));
                                $minutes             = date('i', strtotime($duration));
                                $trainingTime        = date('h:i A', strtotime(Arr::get($day,'start_date_time')));

                                $eventDetail['title']           = $trainingTime." ".Arr::get($event,'title');
                                $eventDetail['headings']        = Arr::get($event,'title');
                                $eventDetail['session']         = Arr::get($session,'name');
                                $eventDetail['day']             = Arr::get($day,'name');
                                $eventDetail['start']           = $startDateTime;
                                $eventDetail['end']             = date( "Y-m-d H:i:s", strtotime( $startDateTime." + ".$hours." hours ". $minutes." minutes" ) );
                                $eventDetail['training_time']   = $trainingTime;
                                $eventDetail['location']        = Arr::get($day->locations,'name');
                                $formattedEvents[] = $eventDetail;
                            }
                        }
                        else
                        {
                            $duration           = Arr::get($session,'duration');
                            $startDateTime      = Arr::get($session,'start_date_time');
                            $hours              = date('H', strtotime($duration));
                            $minutes            = date('i', strtotime($duration));
                            $trainingTime       = date('h:i A', strtotime(Arr::get($session,'start_date_time')));
                            $eventDetail['title']           = $trainingTime." ".Arr::get($event,'title');
                           // $eventDetail['headings']        = Arr::get($event,'title')."<br/>Session: ".Arr::get($session,'name');
                            $eventDetail['headings']        = Arr::get($event,'title');
                            $eventDetail['session']         = Arr::get($session,'name');
                            $eventDetail['day']             = '';
                            $eventDetail['start']           = $startDateTime;
                            $eventDetail['end']             = date( "Y-m-d H:i:s", strtotime( $startDateTime." + ".$hours." hours ". $minutes." minutes" ) );
                            $eventDetail['training_time']   = $trainingTime;
                            $eventDetail['location']        = Arr::get($session->locations,'name');
                            $formattedEvents[] = $eventDetail;
                        }
                        
                    }
                }

            }
        }
       

        return response()->json($formattedEvents);
    }


    public function index()
    {
        $eventObject = new Event;
        $events =  $eventObject->getAllEvents();
        return view('events.index', compact('events'));
    }




    /**
     * Delete event data
     * 
     * @param Event $event
     * 
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event)
    {

        if (!empty($event)) {
            if (!empty($event->file)) {
                //file name
                $fileName = Arr::get($event, 'file');

                //folder path
                $uploadFolderPath       = config('constants.files.qrCode');

                //file path
                $filePath               = public_path($uploadFolderPath);

                // file name with path
                $fileNameWithPath = $filePath . '/' . $fileName;

                //remove File
                Helper::removeFile($fileNameWithPath);
            }

            // Retrieve all associated event sessions
            $eventSessions = $event->eventSessions;

            // Loop through each event session and delete participants
            foreach ($eventSessions as $eventSession) 
            {
                
                $sessionZoomMeetingId = $eventSession->zoom_meeting_id;
                
                if($sessionZoomMeetingId)
                {
                     //Call zoom trait method for session delete
                    $this->deleteMeeting($sessionZoomMeetingId);
                }
                
                // Delete participants associated with this session
                $eventSession->participants()->delete();
                
                
                // Delete eventSessionDays associated with this session
                if($eventSession->days_exist)
                {
                    
                     // Get the details of eventSessionDays before deletion
                    $eventSessionDaysInfo = $eventSession->eventSessionDays()->get();
                    foreach($eventSessionDaysInfo as $eventSessionDay )
                    {
                        $sessionDaysZoomMeetingId = $eventSessionDay->zoom_meeting_id;
                        
                        if($sessionDaysZoomMeetingId)
                        {
                            //Call zoom trait method for session days delete
                            $this->deleteMeeting($sessionDaysZoomMeetingId);
                        }
                       
                    }

                    $eventSession->eventSessionDays()->delete();
                }
                
                 
            }

            // Delete all associated event sessions
            $eventSessions->each->delete();
            
            $event->delete();
        }

        return redirect()->route('events')
            ->withSuccess(__('Events deleted successfully.'));
    }

    /**
     * Edit event data
     * 
     * @param Event $event
     * 
     * @return \Illuminate\Http\Response
     */
    public function editForm(Event $event, Request $request)
    {
        $selectedSession                = $request->input('selected_session');
        $eventSessionObject             = new EventSession;
        $eventSessionDayObject          = new EventSessionDay;
        $participantAttendanceObject    = new Attendance;
        $eventDocumentObject            = new EventDocument;
        $eventId                        = $event->id;
        $userId                         = Auth::user()->id;
        $eventDocumentCount             = $eventDocumentObject->documentCount($eventId);
        $eventDocuments                 = $eventDocumentObject->getEventDocuments($eventId);
        $params['eventDocuments']       = $eventDocuments;
        $params['user_id']              = $userId;
        $params['event_id']             = $eventId;
        $params['pagination']           = true;
        $params['selected_session']     = $selectedSession;
        $participants                   = $event->participantData($params); 
        $participantAttendance          = $participantAttendanceObject->participantAttendanceData($params);
        $sessions                       = $eventSessionObject->sessionData($params);
        $sessionCount                   = $eventSessionObject->getEventSessionCount($eventId);
        $eventSessionDays               = $eventSessionDayObject->sessionDayData($params);
        
    
        $data = [
            'event'                     => $event,
            'participants'              => $participants,
            'sessions'                  => $sessions,
            'event_session_days'        => $eventSessionDays,
            'session_count'             => $sessionCount,
            'participant_attendance'    => $participantAttendance,
            'selected_session'          => $selectedSession,
            'eventDocumentCount'        => $eventDocumentCount,
            'eventDocuments'            => $eventDocuments,

        ];

        return view('events.editEventForm', $data);
    }

    /**
     * Edit event data
     * 
     * @param Event $event
     * 
     * @return \Illuminate\Http\Response
     */
    public function updateEvent(Event $event, CreateEventRequest $request)
    {
        $validateValues                     = $request->validated();
        $OutlookCalendarSyncLogObject       = new OutlookCalendarSyncLog;

        if (!empty($validateValues)) {
            $userId         = Auth::user()->id;
            $title          = Arr::get($validateValues, 'title');
            $trainer        = Arr::get($validateValues, 'trainer');
            $selectedColor  = $request->input('selectedColor');
            $details        = Arr::get($validateValues, 'details');
            $eventId        = Arr::get($event, 'id');

            $data = array(
                "updated_by"    => $userId,
                "title"         => $title,
                "trainer"       => $trainer,
                "selectedColor" => $selectedColor,
                "details"       => $details
            );

            $result = $event->updateEvent($eventId, $data);

            $params             = array();
            $params['event_id'] = $eventId;
            $params['is_sync']  = 0;
            $OutlookCalendarSyncLogObject->updateoutlookCalendarSyncLogviaEvent($params);

            if ($result) {
                return redirect(route('calendar.show'))->with('success', "Event Updated Successfully.");
            } else {
                // Handle the case where the event update failed.
                return redirect(route('calendar.show'))->withErrors(['error' => "Event Update Failed."]);
            }
        }
    }

    /**
     * detail event data
     * 
     * @param Event $event
     * 
     * @return \Illuminate\Http\Response
     */
    public function detail(Event $event)
    {
        $eventSessionObject             = new EventSession;
        $eventSessionDayObject          = new EventSessionDay;
        $eventDocumentObject            = new EventDocument;
        $userId                         = Auth::user()->id;
        $eventId                        = $event->id;
        $eventDocument                  = $eventDocumentObject->getEventDocuments($eventId);
        $params['user_id']              = $userId;
        $params['event_id']             = $eventId;
        $params['pagination']           = true;
        $sessions                       = $eventSessionObject->sessionData($params);

        #event Feedback
        $feedbackQuestionObject         = new FeedbackQuestion;
        $feedbackAnswerObject           = new Answer;
        $employeeFeedbackObject         = new EmployeeFeedback;
        $columnQuestions                = array('id','question','employee_display');
        $columnAnswers                  = array('id','answer','employee_display');
        $questions                      = $feedbackQuestionObject->getEmployeeQuestions($columnQuestions);
        $answers                        = $feedbackAnswerObject->getEmployeeAnswers($columnAnswers);
        $hasSubmittedFeedback           = $employeeFeedbackObject->feedbackSubmittedFlag($userId,$eventId);

        $data = [
            'event'                     => $event,
            'sessions'                  => $sessions,
            'eventDocuments'            => $eventDocument,
            'questions'                 => $questions,
            'answers'                   => $answers,
            'hasSubmittedFeedback'      => $hasSubmittedFeedback,
        ];

        return view('events.eventDetail', $data);
    }


    public function store(EventDocumentRequest $request)
    {
        try
		{
            $validateValues = $request->validated();

            if (!empty($validateValues))
            {
                $savedFilePath = array();
                $allFilesData = array();
                $eventId = $request->event_id;
                $userId = Auth::user()->id;
                $uploadFolderPath = config('constants.files.event_documents'); //CHANGE
                $filetypesIconPath = config('constants.files.filetypes');
                $fileExtensionForIcon = config('constants.file_extension_for_icon');
                $fileExtensionForResize = config('constants.file_extension_for_resize');
                $filePath = public_path($uploadFolderPath);
                $eventDocumentObject            = new EventDocument;
                $eventDocumentCount             = $eventDocumentObject->documentCount($eventId);
                $files = Arr::get($validateValues,'attachment');
                $eventDocument = array(); 
                if ($eventDocumentCount + count($files) > config('constants.max_files')) 
                {
                    $errors[0]  = "More than ".config('constants.max_files')." files cannot be uploaded";
                    return response()->json(['errors'=>$errors]);
                }
                else{

                    if(!empty($files))
                {
                    foreach ($files as $file) 
                    {   
                        //insert document
                        $eventDocuments = array(
                                            'event_id'          => $eventId,
                                            'original_file'     => $file->getClientOriginalName(),
                                            'file'              => '',
                                            'created_by'        => $userId,
                        );

                        $eventDocumentAttachment = EventDocument::create($eventDocuments);
                        if(!empty($eventDocumentAttachment)){

                            $id = Arr::get($eventDocumentAttachment,'id');
                            $url = route('attachment.delete',$id);

                            //$fileExtension = strtolower($file->getClientOriginalExtension());
                            $fileExtension = strtolower($file->guessExtension()?$file->guessExtension():$file->getClientOriginalExtension());
                            $newName = rand().'-'.time().'-'.$userId.'-'.$id.'.' .$fileExtension; 
                            $file->move(public_path($uploadFolderPath), $newName);

                                
                            $savedFilePath['id'] = $id;
                            $savedFilePath['url'] = $url;
                            $savedFilePath['file_path'] = asset($uploadFolderPath.$newName);
                            if(in_array($fileExtension,$fileExtensionForIcon))
                            {
                                $savedFilePath['display_image_path'] = asset($filetypesIconPath).'/'.$fileExtension.'.png';

                            }else{
                                if(in_array($fileExtension,$fileExtensionForResize))
                                {
                                    Image::make(public_path($uploadFolderPath).'/'.$newName)->resize(84, 84)->save(public_path($uploadFolderPath.'thumbnail/' . $newName));
                                    $savedFilePath['display_image_path'] = asset($uploadFolderPath.'thumbnail/' . $newName);
                                }
                                else
                                {
                                    $savedFilePath['display_image_path'] = asset($filetypesIconPath).'/file.png';
                                }
                            }

                            EventDocument::where(['created_by'=> $userId, 'id' => $id])->update(['file'=>$newName]);
                        }

                        $allFilesData[] = $savedFilePath;
                    }
                }

                return response()->json($allFilesData);
                }
                
                

                
                
            }else{
                return false;
            }





        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }
    }

    public function eventDocumentRemove(Request $request, $eventDocumentId=0)
    {
        try
		{
            $eventDocumentId        = $request->route('id');
            $eventDocumentObject    = new EventDocument;
            $deleted = $eventDocumentObject->removeEventDocuments($eventDocumentId);
            if($deleted)
            {
                return redirect()->back()->with('success', "Attachment deleted successfully.");
                
            }else
            {
                return redirect()->back()
                ->withErrors(['error' =>"Unable to remove attachment. Please try again!"]);
            }
        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }	
    }

    public function updateVisibilityFlag(Request $request)
    {
        $requestData = json_decode($request->getContent(), true);
    
        $eventDocumentId = $requestData['fileId'];
        $isChecked = $requestData['isChecked'];
    
        // Your logic to update visibility flag using $eventDocumentId and $isChecked
        $visibilityFlag = $isChecked == 1 ? 1 : 0;
    
        // Update the user_visible flag in the database
        $eventDocumentObject = new EventDocument;
        $eventDocumentFlag = $eventDocumentObject->updateUserVisibleFlag($eventDocumentId, $visibilityFlag);
    
        return response()->json(['success' => true, 'message' => 'Visibility flag updated successfully']);
    }
}
