<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ExportUsers;
use App\Exports\CalendarExport;
use App\Exports\FormBuilderResponseExport;
use App\Models\FormBuilder;
use Maatwebsite\Excel\Facades\Excel;


class ExportController extends Controller
{
    public function index()
    {
       return view('index');
    }

    public function exportCSVFile(Request $request)
    {
        // Set the event ID you want to filter by
        $eventId = $request->input('event_id');

        // Create and return the Excel export response
        return Excel::download(new ExportUsers($eventId), 'Attendance.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function calendar(Request $request)
    {
        $filenameExport = "export-calendar.xlsx";
        try{
            
            $params           = array();
            $params['month']  = $request->segment(2);
            $params['year']   = $request->segment(3);
            
            return Excel::download(new CalendarExport($params), $filenameExport); 
        } catch (\Exception $e) {
            \Log::error("ExportController -> calendar =>" . $e->getMessage());
            return false;
        }
        
    } 

    public function formBuilderResponse(FormBuilder $formBuilder)
    {
        try
        {       
            $filenameExport = "export-response.xlsx";
            return Excel::download(new FormBuilderResponseExport($formBuilder), $filenameExport); 
        } catch (\Exception $e) {
            \Log::error("ExportController -> formBuilderResponse =>" . $e->getMessage());
            return false;
        }
    }
   
}