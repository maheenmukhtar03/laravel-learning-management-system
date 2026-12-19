<?php

namespace App\Providers;

use App\Helpers\Helper;
use App\Http\Traits\Configuration\ConfigurationTrait;
use App\Models\GoalObjective;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    use ConfigurationTrait;

    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();
        \View::composer('includes.navbar', function($view)
        {
            $hasAccess              = Helper::employeeHasAccess();
            
            $configurations         = $this->getConfigurations();
            $midYearStartDate       = Arr::get($configurations,'mid_year_review_start');
            $midYearEndDate         = Arr::get($configurations,'mid_year_review_end');
            $finalYearStartDate     = Arr::get($configurations,'final_year_review_start');
            $finalYearEndDate       = Arr::get($configurations,'final_year_review_end');
            $currentDate            = Carbon::now()->format('Y-m-d'); // Current date

            $midYearStart = $midYearEnd = $finalYearStart = $finalYearEnd = ''; 

            if(!empty($midYearStartDate))
            {
                $midYearStart           = Carbon::create(date('Y') . '-' . $midYearStartDate)->format('Y-m-d');
            }

            if(!empty($midYearEndDate))
            {
                $midYearEnd             = Carbon::create(date('Y') . '-' . $midYearEndDate)->format('Y-m-d');

            }

            if(!empty($finalYearStartDate))
            {
                $finalYearStart         = Carbon::create(date('Y') . '-' . $finalYearStartDate)->format('Y-m-d');

            }

            if(!empty($finalYearEndDate))
            {
                $finalYearEnd           = Carbon::create(date('Y') . '-' . $finalYearEndDate)->format('Y-m-d');
            }
            

            $midYearVisible         = false;
            $finalYearVisible       = false;

            if($currentDate >= $midYearStart && $currentDate <= $midYearEnd)
            {
                $midYearVisible         = true;
            }

            if($currentDate >= $finalYearStart && $currentDate <= $finalYearEnd)
            {
                $finalYearVisible       = true;
            }

            $data = 
            [
                // 'isLineManager'     => $isLineManager,
                // 'isHod'             => $isHod,
                // 'isHr'              => $isHr,
                'hasAccess'         => $hasAccess,
                'midYearVisible'    => $midYearVisible,
                'finalYearVisible'  => $finalYearVisible,
            ];
            //For Goal Status Id
            // $userId = $user->id;
            // $goalApprovalVisible = false;

            // $goalStatusId = GoalObjective::join('goal_objective_users', 'goal_objective_users.goal_objective_id', '=', 'goal_objectives.id')
            //     ->where('goal_objective_users.user_id', $userId)
            //     ->value('goal_objectives.goal_status_id');


            // if(!empty($goalStatusId))
            // {
            //     if($goalStatusId == config('constants.goal_status_id.goals_assigned'))
            //     {
            //         $goalApprovalVisible = true;
            //     }
            // }
            
            // $data['goalApprovalVisible'] = $goalApprovalVisible;
            
            $view->with($data); // you can pass array here aswell
        });

        //\Illuminate\Support\Facades\URL::forceScheme('https');
    }
}
