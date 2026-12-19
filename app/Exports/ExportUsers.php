<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use App\Models\Attendance;
use Illuminate\Support\Collection;

class ExportUsers implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */

     private $eventId;

    public function __construct($eventId)
    {
        $this->eventId = $eventId;
    }

    public function collection()
    {
        $participantAttendanceObject    = new Attendance;

        $params['event_id']             =  $this->eventId;
        $params['pagination']           =  false;
        
        $attendanceData  = $participantAttendanceObject->participantAttendanceData($params);
        $data = array();
        if(!empty($attendanceData))
        {
            foreach($attendanceData as $row)
            {
                $is_present = $row->is_present;
                $present = $row->present;
                $data[] = array(
                    'user_name'             => $row->user_name,
                    'user_email'            => $row->user_email,
                    'session_name'          => $row->session_name,
                    'attendance_by_day'     => (string) ($present === 0 ? 0 : $present)." out of ".$row->session_days_count." days", //(string) ($present === 0 ? 0 : $present),
                    'is_present'            => ($is_present === 1) ? 'Present' : 'Absent',
                );
            }

            
        }
        
        // Modify the 'is_present' column values
        // $data->transform(function ($item) {
        //     $item->is_present = $item->is_present == 1 ? 'Present' : 'Absent'; 
        //     return $item;
        // });
    
        return new Collection($data);
    }
    

    /**
     * Define the headings for the CSV file.
     *
     * @return array
     */
    public function headings(): array
    {
        // Define the column headings for your CSV file
        return [
            'Name',
            'Email',
            'Session',
            'Attendance By Day',
            'Attendance'
            // Add more columns as needed
        ];
    }
}