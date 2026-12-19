<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeWriting;
use Maatwebsite\Excel\Files\LocalTemporaryFile;
use Maatwebsite\Excel\Excel;
use Illuminate\Support\Arr;
use App\Models\Event;
use App\Helpers\Helper;
use PhpOffice\PhpSpreadsheet\Style\Color;
use App\Models\Holiday;

class CalendarExport implements WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $params;

    public function __construct($params)
    {
        $this->params = $params;
    }

    public function registerEvents(): array
    {
        return [
            BeforeWriting::class => function(BeforeWriting $event) {
                $templateFile = new LocalTemporaryFile(public_path('excel_templates/calendar.xlsx'));
                $event->writer->reopen($templateFile, Excel::XLSX);
                $sheet = $event->writer->getSheetByIndex(0);

                $this->populateSheet($sheet);
                
                $event->writer->getSheetByIndex(0)->export($event->getConcernable()); // call the export on the first sheet

                return $event->getWriter()->getSheetByIndex(0);
            },
        ];
    }

    private function populateSheet($sheet){

        $month      = Arr::get($this->params, 'month');
        $year       = Arr::get($this->params, 'year');

        $fullMonthName = date('F', mktime(0, 0, 0, $month, 1));
        
        // Populate the static cells
        $sheet->setCellValue('B3', 'ACME TRAINING CALENDAR NATIONWIDE - '.$fullMonthName.' '.$year);
        
        $params             = array();
        $params['month']    = $month;
        $params['year']     = $year;
       
        $eventObject        = new Event;
        $holidayObject      = new Holiday;

        $events             = $eventObject->getEventsDateWise($params);
        $holidays           = $holidayObject->getMonthHolidays($params);

    
        $data = array(); 
        $data = $this->getDataMonthWise($events,$params,$holidays);
  
        // Starting cell coordinates
        $startColumn = 'D';
        $startRow = 10;

        // Loop through the data and print it in Excel cells
        if(!empty($data))
        {
            foreach ($data as $rowData) {
                $currentColumn = $startColumn;
                
                foreach ($rowData as $value) {
                    
                    $colorCode = '';
                    $currentCell = $currentColumn . $startRow;
                    $timestamp = strtotime($rowData[1]);
                    
                    //mark holidays
                    if($rowData[3]==config('constants.holiday'))
                    {
                        $colorCode = 'FFC000';
                        //remove type holiday
                        if($currentColumn>= 'G')
                        {
                            $value = '';
                        }
                    }
                    else
                    {
                        //check for sunday
                        if (date('w', $timestamp) == 0) 
                        {
                            $colorCode = 'FFFF0000';
                            
                        }
                        //check for Monday
                        else if (date('w', $timestamp) == 1)
                        {
                            $colorCode = '70AD47';
                        } 
                    }

                    if($currentColumn>= 'F' && !empty($colorCode))
                    {
                        $sheet->getStyle($currentCell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                        $sheet->getStyle($currentCell)->getFill()->getStartColor()->setARGB($colorCode); // '#FFFF00' is the hexadecimal code for red
                    }

                    $sheet->setCellValue($currentCell, $value);
                   
                    // Move to the next column
                    $currentColumn++;
                }
                // Move to the next row
                $startRow++;
            }

        }
    }


    #get data whole month
    public function getDataMonthWise($events=null,$params=array(),$holidays=array())
    {
       
        $data = array();
        $lastDateOfMonth =  Helper::getLastDateOfMonth($params);

        $data = $this->getEventData($events);

        $result = [];
        for($i=1; $i<=$lastDateOfMonth; $i++)
        {
            $date = date('l, F j, Y', mktime(0, 0, 0, Arr::get($params, 'month'), $i, Arr::get($params, 'year')));
            
            if(!empty($data) && in_array($date, array_column($data, 1), true))
            {
                continue;
            }
            else
            {
                $type='';
                $title = '';
                if(!empty($holidays))
                {
                    $holidayTitle = $this->checkHoliday($date,$holidays);
                    if(!empty($holidayTitle))
                    {
                        $type= config('constants.holiday');
                        $title = $holidayTitle;
                    }
                }

                $result[] = array('',$date,$title,$type,'','','','','','','','','','','');
            }        
        }
    
        // if rsult not empty then merge with events data
        if(!empty($data))
        {
            $finalResult = array_merge($result, $data);
        }
        else
        {
            $finalResult =$result;
        }
        
        //sort events via date
        $sortByDate = function ($a, $b) {
            $dateA = strtotime($a[1]);
            $dateB = strtotime($b[1]);

            return $dateA - $dateB;
        };

        // Sort the array using the custom function
        usort($finalResult, $sortByDate);
       
        return $finalResult;
    }

    //get events data
    public function getEventData($events=null)
    {
        if (!$events->isEmpty()) 
        {
            foreach($events as $event)
            {
                $startDateTime = $duration = $region = $title = $type = $sessionCount = $sessionDaysCount = $location = $unit = $modeOfSession = 
                $audience = $maxNomination = $estimatedBudget =$expectedNomination = $trainer =  ' - ';
                #region
                if(!empty($event->region))
                {
                    $region =  config('constants.regions.'.$event->region);
                }

                #title
                if(!empty($event->title))
                {
                    $title = $event->title;
                }

                #type
                if(!empty($event->type))
                {
                    $type = config('constants.type_of_session.'.$event->type);
                }

                #SessionCount
                if(count($event->eventSessions))
                {
                    $sessionCount = count($event->eventSessions);
                }

                //check session day exist
                if(!empty($event->eventSessions[0]->eventSessionDays[0]))
                {
                    if(!empty($event->eventSessions[0]->eventSessionDays[0]->start_date_time))
                        $startDateTime =date("l, F j, Y",strtotime($event->eventSessions[0]->eventSessionDays[0]->start_date_time));

                    if(!empty($event->eventSessions[0]->eventSessionDays[0]->duration))
                        $duration = ceil(date("H", strtotime($event->eventSessions[0]->eventSessionDays[0]->duration)));

                    if(!empty($event->eventSessions[0]->eventSessionDays[0]->locations->name))
                        $location = $event->eventSessions[0]->eventSessionDays[0]->locations->name;
                }
                else if(!empty($event->eventSessions[0])) //check session exist
                {
                    if(!empty($event->eventSessions[0]->start_date_time))
                        $startDateTime =date("l, F j, Y",strtotime($event->eventSessions[0]->start_date_time));
                        
                    if(!empty($event->eventSessions[0]->duration))
                        $duration = ceil(date("H", strtotime($event->eventSessions[0]->duration)));

                    if(!empty($event->eventSessions[0]->eventSessionDays))
                        $sessionDaysCount = count($event->eventSessions[0]->eventSessionDays);

                    if(!empty($event->eventSessions[0]->locations->name))
                        $location = $event->eventSessions[0]->locations->name;
                }

                #unit
                if(!empty($event->unit))
                {
                    $unit = config('constants.unit_of_session.'.$event->unit);
                }

                #mode_of_session
                if(!empty($event->mode_of_session))
                {
                    $modeOfSession = config('constants.mode_of_session.'.$event->mode_of_session);
                }

                #audience
                if(!empty($event->audience))
                {
                    $audience = $event->audience;
                }

                #max_nomination
                if(!empty($event->max_nomination))
                {
                    $maxNomination = $event->max_nomination;
                }

                #estimated_budget
                if(isset($event->estimated_budget))
                {
                    $estimatedBudget = config('constants.estimated_budget.'.$event->estimated_budget);
                }

                if(!empty($event->expected_nomination))
                {
                    $expectedNomination = $event->expected_nomination;
                }

                if(!empty($event->trainer))
                {
                    $trainer = $event->trainer;
                }
                
                $row                        = array(); 
                $row[]                      = $region;
                $row[]                      = $startDateTime;
                $row[]                      = $title;
                $row[]                      = $type;
                $row[]                      = $sessionCount;
                $row[]                      = $sessionDaysCount;
                $row[]                      = $duration;
                $row[]                      = $unit;
                $row[]                      = $modeOfSession;
                $row[]                      = $audience;
                $row[]                      = $location;
                $row[]                      = $maxNomination;
                $row[]                      = $expectedNomination;
                $row[]                      = $estimatedBudget;
                $row[]                      = $trainer;

                $data[]                     = $row;
                        
            }

            return $data;
        }
    }

    public function checkHoliday($date='',$holidays=array())
    {
        if(!empty($holidays))
        {
            foreach ($holidays as $holiday) 
            {
                $title      = Arr::get($holiday, 'title');
                $startDate  = Arr::get($holiday, 'start_date_time');
                $endDate    = Arr::get($holiday, 'end_date_time');

                //if date between holidays exist then loop break and return title
                $isDateBetween =  Helper::isDateBetween($date,$startDate,$endDate);
                
                if(!empty($isDateBetween))
                {
                    return $title;
                }
            
            }

        }
        
        return false;

    }

}
