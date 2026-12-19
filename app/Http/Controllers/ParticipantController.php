<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Participant;
use App\Models\Event;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Arr;
use App\Http\Requests\AddParticipantRequest;
use App\Models\EventSession;
use App\Models\EventSessionDay;
use App\Models\Attendance;
use Illuminate\Support\Facades\Mail;
use App\Mail\EventInvitation;
use App\Helpers\Helper;
use App\Jobs\SendMailOnAddParticipants as SendMailOnAddParticipants;
use App\Models\Department;
use App\Models\User;






use Illuminate\Support\Facades\Session;


class ParticipantController extends Controller
{
    /**
     * scan QR Code
     * 
     * @param Request $request
     * 
     * @return \Illuminate\Http\Response
     */
    public function scanQrCode(Request $request)
    {
        try {
            $data = array();
            return view('participants.scanQrCode')->with($data);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }


    /**
     * save attendance
     * 
     * @param Request $request
     * 
     * @return \Illuminate\Http\Response
     */

    function save(Request $request)
    {
        try {

            $eventSessionId = 0;
            $eventSessionDayId = 0;
            $userId = Auth::user()->id;
            $content = $request->input('content');
            $requestDateTime = $request->input('datetime');

            $decryptedContent = Crypt::decrypt($content);

            if (!empty($decryptedContent)) {
                $postData = json_decode($decryptedContent);

                if (!empty($postData) && is_object($postData)) {
                    $eventSessionId = $postData->eventSessionId;
                    $eventSessionDayId = $postData->eventSessionDayId;
                }
            }

            $participantObject = new Participant;

            //get participant Id
            $participantId = $participantObject->getParticipantId($userId, $eventSessionId);

            $params = array();
            $params['user_id'] = $userId;
            $params['event_session_id'] = $eventSessionId;
            $params['event_session_day_id'] = $eventSessionDayId;
            $params['request_date_time'] = $requestDateTime;
            $params['participant_id'] = $participantId;

            $isUserValid = $participantObject->checkIsUserValid($params);

            if ($isUserValid) {
                $attendanceExist = $participantObject->checkAttendanceExist($params);
                if (!$attendanceExist) {
                    //update Participant table
                    $updated = $participantObject->markAttendance($params);
                    if ($updated) {
                        return response()->json(['success' => "Attendance marked successfully !"]);
                    } else {
                        return response()->json(['errors' => "Unable to mark attendance. Please try again !"]);
                    }

                } else {
                    return response()->json(['errors' => "Your attendance has already been marked.."]);
                }


            } else {
                return response()->json(['errors' => "You are trying to mark attendance for an invalid event."]);
            }

        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function addParticipantForm(Request $request, $eventSessionId)
    {
        try {

            $eventId = $request->route('eventId');
            // Fetch all sessions related to the eventSessionId
            $sessions = EventSession::where('event_id', $eventSessionId)->get();
            // $departments    = User::select('department')->first();
            // Pass the sessions variable to the view
            $data['eventId'] = $eventId;
            $data['sessions'] = $sessions;
            // $data['departments']    = $departments;

            $participants = view('modals.includes.addParticipantForm')->with($data)->render();

            return response()->json(['formContent' => $participants]);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }


    public function addParticipantPerform(AddParticipantRequest $request)
    {
        try 
        {
                $validateValues = $request->validated();
                
                if (!empty($validateValues)) 
                {
                    $existParticipantData = array();
                    $existParticipantIds = array();

                    $eventId                = $request->input('event_id');
                    $eventSessionId         = $request->input('event_session_id');
                    $participants           = Arr::get($validateValues, 'participants');
                    $employeesDataObject    = $request->input('employeesDataObject');
                    $decodeEmployeesData    = json_decode($employeesDataObject,true);
                    
                    // Get all event_session_day_ids bound by the selected event_session_id
                    //$eventSessionDayIds = EventSessionDay::where('event_session_id', $eventSessionId)->pluck('id')->toArray();

                    if (!empty($participants)) {
                        $participantObject = new Participant;

                        $params['user_id'] = $participants;
                        $params['event_id'] = $eventId;

                        $existParticipants = $participantObject->checkParticipantExist($params);

                        foreach ($existParticipants as $participant) {
                            // Check if user is exist in this event
                            if (!empty($participant) && is_object($participant)) {
                                $existParticipantIds[] = Arr::get($participant, 'id');
                                $existParticipantData[] = ' (' . Arr::get($participant, 'employee_id') . ')' . Arr::get($participant, 'name') . ' (' . Arr::get($participant, 'email') . ')' ;
                            }
                        }
                    }

                    $existMessage = '';
                    if (!empty($existParticipantData)) {
                        $participantExistList = implode(', ', $existParticipantData);
                        $existMessage .= " but some of them are already enrolled in this event. " . "<br>" . $participantExistList;

                        // Delete existing participants from participants array
                        $participants = array_diff($participants, $existParticipantIds);
                    }

                    // Now insert participants into the Participants table and get the participant ID
                    $insertedParticipants = [];
                    if (!empty($participants)) 
                    {
                        $participantEmailParam = [];
                        $participantEmailParams = [];
                        foreach ($participants as $participant) 
                        {
                            //insert outlook token
                            $outlookToken 	= Helper::generateAlphaNumeric(64).".".$eventSessionId.".".$participant;

                            $participantId = Participant::insertGetId([
                                "event_session_id" => $eventSessionId,
                                "user_id" => $participant,
                                'outlook_token'=>$outlookToken
                            ]);

                            $insertedParticipants[] = $participantId;

                            $participantEmailParam['outlookToken']             = $outlookToken;
                            $participantEmailParam['eventSessionId']           = $eventSessionId;
                            $participantEmailParam['employeeDataObject']       = Arr::get($decodeEmployeesData,$participant);

                            $participantEmailParams[] = $participantEmailParam;
                            
                            //$this->sendMailOnAddParticipant($participantEmailParams);
                        }

                        // Dispatch job to send emails
                        dispatch(new SendMailOnAddParticipants($participantEmailParams));
                        $this->queueWorker();
                    }

                    if (!empty($insertedParticipants)) 
                    {
                        $successMessage = 'Participant(s) added successfully' . $existMessage;
                        return response()->json(['message' => $successMessage, 'status' => true]);
                    } else {
                        return response()->json(['message' => "Participant(s) could not be added" . $existMessage, 'status' => false]);
                    }
                }

            } 
            catch (\Exception $e) 
            {
                return $this->getCustomExceptionMessage($e);
            }
    }

    public function destroy($eventSessionId = 0, $userId = 0)
    {
        $participantObject = new Participant;
        $result = $participantObject->deleteParticipant($eventSessionId, $userId);
        if (!$result) {
            return response()->json(['message' => 'Participant not found.'], 404);
        }

        return response()->json(['message' => 'Participant deleted successfully.']);

    }

    public function regenerateQrCode(Request $request)
    {
        $params                                 = array();
        $eventSessionObject                     = new EventSession;
        
        $eventSessionId                         = $request->input('event_session_id');
        $eventSessionDayId                      = $request->input('event_session_day_id');
        
        $eventSessionData                       = $eventSessionObject->getEventSessionById($eventSessionId);
        $eventId                                = Arr::get($eventSessionData, 'event_id');
        
        $params['event_session_id']             = $eventSessionId;
        $params['event_session_day_id']         = $eventSessionDayId;

        $file = Helper::generateQRCode($params);
        if (!empty($file)) 
        {
            $params['file']                     = $file;
                
            if(!empty($eventSessionDayId))
            {
                $eventSessionDayObject          = new EventSessionDay;

                $eventSessionDayObject->updateDayFile($params);
            }
            else{

                $eventSessionObject->updateFile($params);

            }
            
        }
        
        return redirect()->route('events.editForm', ['event' => $eventId])
        ->withSuccess(__('QR code Regenerated Successfully.'));
    }
     
}
