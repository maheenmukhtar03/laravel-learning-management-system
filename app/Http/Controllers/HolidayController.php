<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\HolidayRequest;
use App\Helpers\Helper;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Models\Holiday;
use App\Models\EventSession;
use App\Models\EventSessionDay;

class HolidayController extends Controller
{
    public function markHolidayForm(Holiday $holiday,Request $request)
    {
        try 
        {
            $startDateTime ='';
            if(!empty(Arr::get($holiday, 'start_date_time')))
            {
                $startDateTime = date('Y-m-d',strtotime(Arr::get($holiday, 'start_date_time')));
            } 

            $endDateTime = '';
            if(!empty(Arr::get($holiday, 'end_date_time')))
            {
                $endDateTime = date('Y-m-d',strtotime(Arr::get($holiday, 'end_date_time')));
            } 


            $data =  array();
            $data['holiday']            = $holiday;
            $data['startDateTime']    = $startDateTime;
            $data['endDateTime']      = $endDateTime;
            $formContent = view('modals.includes.markHolidayForm')->with($data)->render();

            return response()->json(['formContent' => $formContent]);
        } 
        catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function markHoliday(HolidayRequest $request)
    {
        try 
        {
        
            $validateValues = $request->validated();
            if (!empty($validateValues)) 
            {
                $userId         = Auth::user()->id;
                $id             = Arr::get($validateValues, 'id',0);
                $title          = Arr::get($validateValues, 'title');
                $startDate      = Arr::get($validateValues, 'start_date');
                $endDate        = Arr::get($validateValues, 'end_date');

                $eventSessionObject     = new EventSession; 
                $eventSessionDayObject  = new EventSessionDay; 

                $startDateTime = $startDate.' 00:00:00';
                $endDateTime   = $endDate.' 23:59:59';
                
                #check event session exist with given time frame
                $sessionCount = $eventSessionObject->getEventSessionCountByDates($startDateTime,$endDateTime);
                if($sessionCount)
                {
                    return response()->json(['message' => "Please remove some event sessions from the given time frame and then mark the holiday.", 'status' => false]);
                }

                #check event session day exist with given time frame
                $sessionDayCount  = $eventSessionDayObject->getEventSessionDayCountByDates($startDateTime,$endDateTime);
                if($sessionDayCount)
                {
                    return response()->json(['message' => "Please remove some event sessions Day from the given time frame and then mark the holiday.", 'status' => false]);
                }
                
                $holiyDayData = array(
                    'title' => $title,
                    'start_date_time' =>$startDateTime,
                    'end_date_time' => $endDateTime,
                );

                if(!empty($id))
                {
                    $holiyDayData['updated_by']    = $userId;
                }
                else{
                    $holiyDayData['created_by']    = $userId;
                }

                
                $holidayMarked = Holiday::updateOrCreate(['id' =>$id ], $holiyDayData);

                if($holidayMarked)
                {
                    return response()->json(['message' => "Holiday marked successfully.", 'status' => true]); 
                }
                else
                {
                    return response()->json(['message' => "Holiday marking failed.", 'status' => false]);
                }

            }
        } 
        catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function deleteHoliday(Request $request, $id)
    {
        $holiday = Holiday::find($id);

        if (!$holiday) {
            return response()->json(['message' => 'Holiday not found.','status' => false], 404);
        }

        $holiday->delete();

        return response()->json(['message' => 'Holiday deleted successfully.', 'status' => true]);
    }
}
