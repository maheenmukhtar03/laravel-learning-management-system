<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Holiday extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', // Add this line if it's not already there
        'title',
        'start_date_time',
        'end_date_time',
    ];

    public function getMonthHolidays($params = array())
    {
        $month  = Arr::get($params, 'month');
        $year   = Arr::get($params, 'year');

        $holidays = Holiday::whereYear('start_date_time', '=', $year)
                    ->whereMonth('start_date_time', '=', $month)->get()->toArray();

        return $holidays;
    }

    public function checkHolidayAlreadyExist($startDateTime='')
    {
        $holidaysCount = 0;
        if(!empty($startDateTime))
        {
            //check is holiday mark on given date..
            $startDate = date('Y-m-d', strtotime($startDateTime));
            //Helper::checkHolidayMark(date('Y-m-d', strtotime(Arr::get($validateValues, 'start_date_time'))));

            $holidaysCount = Holiday::whereDate('start_date_time', '<=', $startDate)
            ->whereDate('end_date_time', '>=', $startDate)
            ->count();
        }
        
        return $holidaysCount;
    }
}
