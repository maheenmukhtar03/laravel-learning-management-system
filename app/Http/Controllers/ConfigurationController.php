<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewDeadlineRequest;
use Illuminate\Http\Request;
use App\Http\Traits\Configuration\ConfigurationTrait;
use App\Models\Configuration;
use Carbon\Carbon;
use Illuminate\Support\Arr;

class ConfigurationController extends Controller
{
    use ConfigurationTrait;
    public function apiSettingForm(Request $request)
    {
        $data = array();

        //get configurations
        $configurations                         = $this->getConfigurations();
        $data['enabledOrDisabledCron']          = config('constants.enabled_or_disabled_cron');
        $data['apiEnvironmentType']             = config('constants.api_environment_type');
        $data['configurations']                 = $configurations;

        return view('configurations.apiSetttingForm')->with($data);
    }

    public function apiSettingSave(Request $request)
    {
        $input = $request->input();

        if(!empty($input))
        {
            unset($input['_token']);
            unset($input['submit']);

            foreach($input as $name=>$value)
            {
                $updateConfiguration = Configuration::updateOrCreate(['name' => $name], [ 
                    'value' => $value
                ]);
            }

            #cache clear
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');

        }

        return redirect(route('api.setting.form'))->with('success', "Saved Changes Successfully.");

    }

    public function reviewsDeadlineForm()
    {
        $data                   = array();
        $configurations         = $this->getConfigurations();
        $midYearStart           = Arr::get($configurations,'mid_year_review_start'); 
        $midYearEnd             = Arr::get($configurations,'mid_year_review_end'); 
        $finalYearStart         = Arr::get($configurations,'final_year_review_start'); 
        $finalYearEnd           = Arr::get($configurations,'final_year_review_end'); 
        
        $midYearStartMonth = $midYearStartDay = $midYearEndMonth = $midYearEndDay = $finalYearStartMonth = $finalYearStartDay = $finalYearEndMonth = $finalYearEndDay = ''; 
        

        if(!empty($midYearStart) )
        {
            $midYearStartDateParts = explode('-', $midYearStart);
            $midYearStartMonth = reset($midYearStartDateParts);  // Month part
            $midYearStartDay = end($midYearStartDateParts);    // Day part
        }

        if(!empty($midYearEnd) )
        {
            $midYearEndDateParts = explode('-', $midYearEnd);
            $midYearEndMonth = reset($midYearEndDateParts);  // Month part
            $midYearEndDay = end($midYearEndDateParts);    // Day part
        }

        if(!empty($finalYearStart) )
        {
            $finalYearStartDateParts = explode('-', $finalYearStart);
            $finalYearStartMonth = reset($finalYearStartDateParts);  // Month part
            $finalYearStartDay = end($finalYearStartDateParts);    // Day part
        }

        if(!empty($finalYearEnd))
        {
            $finalYearEndDateParts = explode('-', $finalYearEnd);
            $finalYearEndMonth = reset($finalYearEndDateParts);  // Month part
            $finalYearEndDay = end($finalYearEndDateParts);    // Day part
        }
        

        $data = [
            'midYearStartMonth'      => $midYearStartMonth,
            'midYearStartDay'        => $midYearStartDay,
            'midYearEndMonth'        => $midYearEndMonth,
            'midYearEndDay'          => $midYearEndDay,
            'finalYearStartMonth'    => $finalYearStartMonth,
            'finalYearStartDay'      => $finalYearStartDay,
            'finalYearEndMonth'      => $finalYearEndMonth,
            'finalYearEndDay'        => $finalYearEndDay,
            'months'                 => config('constants.months'),
        ];
        return view('configurations.reviewsDeadlineForm')->with($data);
    }

    public function reviewsDeadlinePerform(ReviewDeadlineRequest $request)
    {
        $midYearReviewStartMonth    = $request->input('midYearStartMonth');
        $midYearReviewStartDay      = $request->input('midYearStartDay');
        $midYearReviewEndMonth      = $request->input('midYearEndMonth');
        $midYearReviewEndDay        = $request->input('midYearEndDay');
        $finalYearReviewStartMonth  = $request->input('finalYearStartMonth');
        $finalYearReviewStartDay    = $request->input('finalYearStartDay');
        $finalYearReviewEndMonth    = $request->input('finalYearEndMonth');
        $finalYearReviewEndDay      = $request->input('finalYearEndDay');

        $midYearReviewStart     = $midYearReviewStartMonth.'-'.$midYearReviewStartDay;
        $midYearReviewEnd       = $midYearReviewEndMonth.'-'.$midYearReviewEndDay;
        $finalYearReviewStart   = $finalYearReviewStartMonth.'-'.$finalYearReviewStartDay;
        $finalYearReviewEnd     = $finalYearReviewEndMonth.'-'.$finalYearReviewEndDay;

        $data = [
            'mid_year_review_start'     => $midYearReviewStart,
            'mid_year_review_end'       => $midYearReviewEnd,
            'final_year_review_start'   => $finalYearReviewStart,
            'final_year_review_end'     => $finalYearReviewEnd,
        ];
        
        foreach($data as $name=>$value)
        {
            $updateConfiguration = Configuration::updateOrCreate(['name' => $name], [ 
                'value' => $value
            ]);
        }

        if(!empty($updateConfiguration))
        {
            return response()->json(['success' => true, 'message' => "Deadlines Set Successfully!"]);

        }
        else
        {   
            return response()->json(['success' => false, 'message' => "Failed to set deadlines."]);
        }
    }
}
