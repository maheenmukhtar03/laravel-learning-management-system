<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\User;
use App\Models\Event;
use App\Models\FinalYearReview;
use App\Models\GoalObjective;
use App\Models\MidYearReview;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use PHPUnit\TextUI\Help;

class DashboardController extends Controller
{
    public function index()
    {
        $userObject                     = new User;
        $eventObject                    = new Event;
       
        $userCount                      = $userObject->getUserCount();
        $adminCount                     = $userObject->getAdminCount();
        $eventCount                     = $eventObject->getEventCount();
        $time                           = config('constants.upcoming_event_days');
        $upcomingEvents                 = $eventObject->getUpcomingEvents($time);
        
    
        $data = [
            'userCount'          => $userCount,
            'eventCount'         => $eventCount,
            'adminCount'         => $adminCount,
            'upcomingEvents'     => $upcomingEvents,

        ];

        return view('dashboard.index', $data);
    }

    public function dashboard()
    {
        return view('dashboard.dashboard');
    }

    public function getCountData(Request $request)
    {
        $goalObjectiveObject            = new GoalObjective;
        $midYearReviewObject            = new MidYearReview;
        $finalYearReviewObject          = new FinalYearReview;
        $filterValue                    = '';
        $customStartDate = $request->get('customStartDate');
        $customEndDate = $request->get('customEndDate');

        if(!empty($request->get('filterValue')) || (!empty($customStartDate) && !empty($customEndDate)))
        {
            $filterValue                 = $request->get('filterValue');

            if (!is_null($request->get('filterValue'))){

                $datesArray                  = Helper::getDateByFilterValue($filterValue);

                $startDate                   = Arr::get($datesArray, 'startDate');
                $endDate                     = Arr::get($datesArray, 'endDate');

                $params['startDate']         = $startDate;
                $params['endDate']           = $endDate;

                $goalStatusCount             = $goalObjectiveObject->getGoalStatusCount($params);
                $midYearReviewCounts         = $midYearReviewObject->getMidYearReviewStatusCount($params);
                $finalYearReviewCounts       = $finalYearReviewObject->getFinalYearReviewStatusCount($params);
                $goalCounts                  = $goalObjectiveObject->whereBetween('created_at', [$startDate, $endDate])->count();

            }

            if (!is_null($request->get('customStartDate')) && !is_null($request->get('customEndDate')))
            {
                $params['customStartDate']      = $customStartDate;
                $params['customEndDate']        = $customEndDate;
                $goalStatusCount                = $goalObjectiveObject->getGoalStatusCount($params);
                $midYearReviewCounts            = $midYearReviewObject->getMidYearReviewStatusCount($params);
                $finalYearReviewCounts          = $finalYearReviewObject->getFinalYearReviewStatusCount($params);
                $goalCounts                     = $goalObjectiveObject->whereBetween('created_at', [$customStartDate, $customEndDate])->count();
            }
        }
        else
        {
            $goalStatusCount                = $goalObjectiveObject->getGoalStatusCount();
            $midYearReviewCounts            = $midYearReviewObject->getMidYearReviewStatusCount();
            $finalYearReviewCounts          = $finalYearReviewObject->getFinalYearReviewStatusCount();
            $goalCounts                     = $goalObjectiveObject->goalCount();
        }

        $data = [
            'goalStatusCount'       => $goalStatusCount,
            'midYearReviewCounts'   => $midYearReviewCounts,
            'finalYearReviewCounts' => $finalYearReviewCounts,
            'goalCounts'            => $goalCounts,

        ];
        return response()->json($data);
    }
}
