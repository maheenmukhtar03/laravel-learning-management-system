<style>
    body {
        font-size: 10px; /* Reduced font size for PDF */
    }
    .container {
        margin: 0 auto;
        max-width: 100%;
        padding: 5px;
    }
    .bg-light {
        background-color: white;
        padding: 5px;
        border-radius: 5px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
        table-layout: fixed; /* Fixed layout ensures alignment */
    }
    th, td {
        font-size: 8px;
        padding: 5px;
        text-align: left;
        vertical-align: top;
        word-wrap: break-word; /* Prevent overflow */
        border: 1px solid #ddd;
    }
    th {
        background-color: #e9ecef;
        text-align: center;
    }
    .header {
        text-align: center;
        font-weight: bold;
    }
</style>

<div class="container">
    <div class="bg-light p-4 rounded">
            <table class="details-table">
                <thead>
                    <tr>
                        <th colspan="10" style="background-color: #006699; color: white;">A - EMPLOYEE DETAILS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Emp. Code:</strong></td>
                        <td style="background-color: #FFC000">{{Arr::get($employeeData, 'employee_id')}}</td>
                        <td><strong>Employee Name:</strong></td>
                        <td style="background-color: #FFC000">{{Arr::get($employeeData, 'name')}}</td>
                        <td><strong>Date of Joining:</strong></td>
                        <td style="background-color: #FFC000">{{date('M, Y', strtotime(Arr::get($employeeData, 'joining_date')))}}</td>
                        <td><strong>Position Title:</strong></td>
                        <td style="background-color: #FFC000">{{Arr::get($employeeData, 'position')}}</td>
                        <td><strong>Line Manager:</strong></td>
                        <td style="background-color: #FFC000">{{Arr::get($employeeData, 'reporting_manager_name')}}</td>
                    </tr>
                </tbody>
            </table>

            <table class="details-table">
                <thead>
                    <tr>
                        <th colspan="10" style="background-color: #006699; color: white;">B- RATING SCALE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2" style="background-color: #FF9966; font-size: 7px">UNSATISFACTORY (0-40%)</td>
                        <td colspan="2" style="background-color: #FFCC66; font-size: 7px">NEEDS IMPROVEMENT (41-79%)</td>
                        <td colspan="2" style="background-color: #FFFF66; font-size: 7px">MEETS EXPECTATIONS (80% - 100%)</td>
                        <td colspan="2" style="background-color: #99FF99; font-size: 7px">EXCEEDS EXPECTATIONS (101% - 125%)</td>
                        <td colspan="2" style="background-color: #99CCFF; font-size: 7px">OUTSTANDING (125% - 150%)</td>
                    </tr>
                </tbody>
            </table>
            
        <!-- Functional Objectives Table -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th colspan="9" style="background-color: #006699; color: white;">C - PERFORMANCE EVALUATION</th>
                </tr>
                <tr>
                    <th colspan="3" class="header">INDIVIDUAL GOALS & KPI</th>
                    <th colspan="2">Mid Year Review</th>
                    <th colspan="4">Annual Review</th>
                </tr>
                <tr>
                    <th style="width: 20%;">Functional Objectives & Goals (Weightage: 80%)</th>
                    <th style="width: 30%;">KPI / Success Criteria</th>
                    <th style="width: 10%;">Weightage (%)</th>
                    <th style="width: 10%;">Self Progress</th>
                    <th style="width: 10%;">Manager's Remarks</th>
                    <th style="width: 10%;">Self Rating (%)</th>
                    <th style="width: 20%;">Employee Remarks</th>
                    <th style="width: 10%;">Manager Rating (%)</th>
                    <th style="width: 20%;">Manager's Feedback</th>
                </tr>
            </thead>
            <tbody>
                @if (count($functional) > 0)
                    @foreach ($functional as $functionals)
                        <tr>
                            <td>{{ Arr::get($functionals, 'title') }}</td>
                            <td>{!! Arr::get($functionals, 'description') !!}</td>
                            <td>{{ Arr::get($functionals, 'weightage') }}%</td>
                            <td>{{ $trackRemarks[Arr::get($functionals, 'myfSelfAssessment')] }}</td>
                            <td>{{ $trackRemarks[Arr::get($functionals, 'myfManagerFeedback')] }}</td>
                            <td>{{ Arr::get($functionals, 'fyfSelfRating') }}%</td>
                            <td>{{ Arr::get($functionals, 'fyfSelfAssessment') }}</td>
                            <td>{{ Arr::get($functionals, 'fyfManagerRating') }}%</td>
                            <td>{{ Arr::get($functionals, 'fyfManagerFeedback') }}</td>
                        </tr>
                    @endforeach
                @endif
                <tr>
                    <td colspan="2" class="header" style="background-color: #404040; color: white;">Weighted Score Technical (Self and Line Manager)</td>
                    <td colspan="1" style="background-color: #404040; color: white;">{{ Arr::get($functionalAggregates,'totalWeightage') }}% </td>
                    <td colspan="2" style="background-color: #404040;"></td>
                    <td colspan="2" style="background-color: #404040; color: white;  text-align:center;">{{ Arr::get($functionalAggregates,'aggregateSelfRating') }}%</td>
                    <td colspan="2" style="background-color: #404040; color: white;  text-align:center;">{{ Arr::get($functionalAggregates,'aggregateManagerRating') }}%</td>
                </tr>
            </tbody>
        </table>

        <!-- Behavioral Competence Table -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th colspan="3" class="header">ORGANIZATIONAL VALUES</th>
                    <th colspan="2">Mid Year Review</th>
                    <th colspan="4">Annual Review</th>
                </tr>
                <tr>
                    <th style="width: 20%;">Behavioral Competence (Weightage: 20%)</th>
                    <th style="width: 30%;">KPI / Success Criteria</th>
                    <th style="width: 10%;">Weightage (%)</th>
                    <th style="width: 10%;">Self Progress</th>
                    <th style="width: 10%;">Manager's Remarks</th>
                    <th style="width: 10%;">Self Rating (%)</th>
                    <th style="width: 20%;">Employee Remarks</th>
                    <th style="width: 10%;">Manager Rating (%)</th>
                    <th style="width: 20%;">Manager's Feedback</th>
                </tr>
            </thead>
            <tbody>
                @if (count($behavioural) > 0)
                    @foreach ($behavioural as $behaviourals)
                        <tr>
                            <td>{{ Arr::get($behaviourals, 'title') }}</td>
                            <td>{!! Arr::get($behaviourals, 'description') !!}</td>
                            <td>{{ Arr::get($behaviourals, 'weightage') }}%</td>
                            <td>{{ $trackRemarks[Arr::get($behaviourals, 'myfSelfAssessment')] }}</td>
                            <td>{{ $trackRemarks[Arr::get($behaviourals, 'myfManagerFeedback')] }}</td>
                            <td>{{ Arr::get($behaviourals, 'fyfSelfRating') }}%</td>
                            <td>{{ Arr::get($behaviourals, 'fyfSelfAssessment') }}</td>
                            <td>{{ Arr::get($behaviourals, 'fyfManagerRating') }}%</td>
                            <td>{{ Arr::get($behaviourals, 'fyfManagerFeedback') }}</td>
                        </tr>
                    @endforeach
                    <!-- Aggregate Calculation -->
                    <tr>
                        <td colspan="2" style="background-color: #404040; color: white;">Weighted Score Behavioural (Self and Line Manager)</td>
                        <td colspan="1" style="background-color: #404040; color: white;">{{ Arr::get($behaviouralAggregates,'totalWeightage') }}%</td>
                        <td colspan="1" style="background-color: #404040; color: white;"></td>
                        <td colspan="1" style="background-color: #404040; color: white;"></td>
                        <td colspan="2" style="background-color: #404040; color: white; text-align:center;">{{ Arr::get($behaviouralAggregates,'aggregateSelfRating') }}%</td>
                        <td colspan="2" style="background-color: #404040; color: white; text-align:center;">{{ Arr::get($behaviouralAggregates,'aggregateManagerRating') }}%</td>
                    </tr>
                    <tr>
                        <td colspan="5" style="background-color: {{ Arr::get($performanceGradeSelf,'backgroundColor') }};" class="header">Total Weighted Score (Self and Line Manager)</td>
                        <td colspan="2" style="background-color: {{ Arr::get($performanceGradeSelf,'backgroundColor') }}; text-align:center;">{{ $totalWeightedScoreSelf }}%</td>
                        <td colspan="2" style="background-color: {{ Arr::get($performanceGradeManager,'backgroundColor') }}; text-align:center;">{{ $totalWeightedScoreManager }}%</td>
                    </tr>
                    <tr>
                        <td colspan="5" style="background-color: {{ Arr::get($performanceGradeSelf,'backgroundColor') }};" class="header">Performance Grade</td>
                        <td colspan="2" style="background-color: {{ Arr::get($performanceGradeSelf,'backgroundColor') }}; text-align:center;">{{ Arr::get($performanceGradeSelf,'performanceGrade') }}</td>
                        <td colspan="2" style="background-color: {{ Arr::get($performanceGradeManager,'backgroundColor') }}; text-align:center;">{{ Arr::get($performanceGradeManager,'performanceGrade') }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>