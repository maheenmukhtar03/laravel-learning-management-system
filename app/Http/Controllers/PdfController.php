<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\GoalObjective;
use App\Models\GoalObjectiveUser;
use App\Models\MidYearReview;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Http\Traits\Configuration\ConfigurationTrait;


class PdfController extends Controller
{
    use ConfigurationTrait;
    public function downloadMidYearReview()
    {
        // Render the `midYearReview.create` view
        $viewData = [
            // Add any data you need to pass to the view
            'exampleVariable' => 'Example Data',
        ];

        $html = view('midYearReview.filled', $viewData)->render();

        // $html = "<h1>I want to download PDF</h1>
        // <p>This is what a downloaded pdf looks like</p>";

        // Generate PDF from the rendered HTML
        $pdf = Pdf::loadHTML($html);

        // Return the PDF for download
        return $pdf->download('reviewReport.pdf');
    }

    public function reviewFilledView(Request $request)
    {
        $data                   = [];
        $behavioural            = [];
        $functional             = [];
        $employeeData           = [];
        $assignedByData         = [];
        $user                   = Auth::user();
        $employeeId             = $request->segment(2); // Employee who submitted the review
        $userId                 = $user->id;
        $assignedByData         = GoalObjectiveUser::where(['user_id' => $userId])->first();


        $isLineManager = $isHod = $isHr =  $isEmployeeRoleTypeSet = false;

        if (!empty($employeeId)) {
            $hasAccess              = Helper::employeeHasAccess();
            $isLineManager          = in_array('manager', $hasAccess);
            $isHod                  = in_array('hod', $hasAccess);
            $isHr                   = in_array('hr', $hasAccess);
            $employeeData   = User::where(['id' => $employeeId])->first();
            $assignedByData = GoalObjectiveUser::where(['user_id' => $employeeId])->first();
        }

        if ($isLineManager || $isHod || $isHr) {
            $isEmployeeRoleTypeSet = true;
        }

        $params = [
            'user'                  => $user,
            'employeeId'            => $employeeId,
            'isLineManager'         => $isLineManager,
            'isHod'                 => $isHod,
            'isHr'                  => $isHr,
            'isEmployeeRoleTypeSet' => $isEmployeeRoleTypeSet,
            'isSubmitted'           => true, // Pre-submission condition
        ];

        $goalObjectiveObject    = new GoalObjective;
        $goalObjectives         = $goalObjectiveObject->getReviewReportData($params);

        foreach($goalObjectives as $goalObjective)
        {
            if(Arr::get($goalObjective,'type') == config('constants.goal_type_key.functional_objectives_and_goals'))
            {
                $functional[] = $goalObjective;
            }
            else{
                $behavioural[] = $goalObjective;
            }
        }


        // Calculate aggregates for functional goals
        $functionalAggregates               = Helper::calculateAggregateAppraisalRating($functional);
        $aggregateSelfRatingFunctional      = Arr::get($functionalAggregates,'aggregateSelfRating');
        $aggregateManagerRatingFunctional   = Arr::get($functionalAggregates,'aggregateManagerRating');

        // Calculate aggregates for behavioural goals
        $behaviouralAggregates              = Helper::calculateAggregateAppraisalRating($behavioural);
        $aggregateSelfRatingBehavioural     = Arr::get($behaviouralAggregates,'aggregateSelfRating');
        $aggregateManagerRatingBehavioural  = Arr::get($behaviouralAggregates,'aggregateManagerRating');

        //Total Weighted Score Self Rating
        $totalWeightedScoreSelf = Helper::totalWeightedScore($aggregateSelfRatingFunctional, $aggregateSelfRatingBehavioural);
        //Performance Grade Self
        $performanceGradeSelf   = Helper::performanceGrade($totalWeightedScoreSelf);

        //Total Weighted Score Manager Rating
        $totalWeightedScoreManager = Helper::totalWeightedScore($aggregateManagerRatingFunctional, $aggregateManagerRatingBehavioural);
        //Performance Grade Manager
        $performanceGradeManager    = Helper::performanceGrade($totalWeightedScoreManager);

        $data = [
            'functional'                        => $functional,
            'behavioural'                       => $behavioural,
            'trackRemarks'                      => config('constants.track_remarks'),
            'employeeData'                      => $employeeData,
            'assignedByData'                    => $assignedByData,
            'functionalAggregates'              => $functionalAggregates,
            'behaviouralAggregates'             => $behaviouralAggregates,
            'totalWeightedScoreSelf'            => $totalWeightedScoreSelf,
            'totalWeightedScoreManager'         => $totalWeightedScoreManager,
            'performanceGradeSelf'              => $performanceGradeSelf,
            'performanceGradeManager'           => $performanceGradeManager,

            ];
            $employeeId = Arr::get($employeeData,'employee_id');
            // Check if the request is for PDF download
            if ($request->query('download') === 'pdf') {
                $html = view('midYearReview.filled', $data)->render();
                $pdf = Pdf::loadHTML($html);

                return $pdf->download('ReviewReport-'.$employeeId.'.pdf');
            }

            // Render the view in the browser
            return view('midYearReview.filled')->with($data);
    }
}
