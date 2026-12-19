@extends('layouts.master')

@section('content')
<style>
@media (min-width:1025px) {
    .col-xl-3 {
        width: 20% !important;
    }
}

.bg-blissful-sky {
    background-image: linear-gradient(to top, #7f7fd5 0%, #86a8e7 50%, #91eae4 100%) !important;
}

.widget-heading {
    font-size: 14px;
}

.card-body {
    font-size: 20px;
    line-height: 100px;
}

.custom-d-none {
    display: none !important;
}
</style>
<!-- <script src="{!! url('assets/js/charts/chart.min.js') !!}"></script> -->
<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text m-0">Dashboard</h3>
    </div>
    <div class="text-lg-end text-center position-relative">
        <div class="btn-group chart-filter-btns mt-lg-0 mt-4 gap-2 p-xxl-0 p-xl-0 p-lg-0 p-2" role="group">
            <small type="button" id="showDateFilterBox"
                class="btn btn-sm rounded bg-theme-green-light border-0 text-theme-green fw-bold">
                Custom</small>

            <small type="button" data-value=""
                class="btn btn-sm rounded bg-theme-green-light filters border-0 text-theme-green fw-bold">All</small>
            <small type="button" data-value="day"
                class="btn btn-sm rounded bg-theme-green-light filters border-0 text-theme-green fw-bold">Day</small>
            <small type="button" data-value="week"
                class="btn btn-sm rounded bg-theme-green-light filters border-0 text-theme-green fw-bold">Week</small>
            <small type="button" data-value="month"
                class="btn btn-sm rounded bg-theme-green-light filters border-0 text-theme-green fw-bold">Month</small>
            <small type="button" data-value="3-months"
                class="btn btn-sm rounded bg-theme-green-light filters border-0 text-theme-green fw-bold">3
                Months</small>
        </div>
        <div id="dateFilterBox" class="my-4 shadow rounded p-4" style="display:none;">
            <div class=" row d-flex justify-content-between mt-1 text-start">

                <div class="col-lg-6">
                    <small>From:</small>
                    <input type="hidden" value="" name="val" />
                    <input type="date" class="form-control p-2 start-date" name="created_at_from" value="">
                </div>

                <div class="col-lg-6">
                    <small>To:</small>
                    <input type="date" class="form-control p-2 end-date" name="created_at_to" value="">
                </div>
                <div class="col-lg-12 text-end border-top border-white pt-2 mt-4">
                    <button type="submit"
                        class="btn btn-sm rounded bg-theme-green mt-2 border-0 text fw-bold d-inline-flex align-items-center custom-date-search"
                        data-value="custom-date-search">
                        <i class="fa fa-solid fa fa-search me-2"></i> Search
                    </button>
                    <a href="{{ route('graph') }}"><small type="button"
                            class="btn btn-sm rounded bg-theme-green mt-2 border-0 text fw-bold d-inline-flex align-items-center "><i
                                class="fa fa-solid fa-arrows-rotate me-2"></i> Clear</small></a>
                </div>
            </div>
        </div>
    </div>

</div>
<div class="page-content bg-white p-5 px-2">
    <!-- Total Goal Counts - Centered -->
    <div class="row">
        <div class="col-12 mb-4 text-center">
            <div class="stats-card border bg-theme-green px-3 py-4 w-100 shadow-lg rounded">
                <a href="#" class="text-decoration-none">
                    <div class="stats-card-content d-flex align-items-center justify-content-center">
                        <div class="stats-icon">
                            <i class="fa fa-info-circle fa-2x mb-2"></i>
                        </div>
                        <div class="stats-count">
                            <h1 class="fw-bold" id="total-goalCounts"></h1>
                            <h6 class="mb-0">Total Goal Counts</h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Goal Status Cards Centered -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-3 mb-3 text-center">
            <div class="stats-card border bg-theme-green px-3 py-4 w-100 shadow-lg rounded">
                <a href="#" class="text-decoration-none">
                    <div class="stats-card-content d-flex align-items-center justify-content-center">
                        <div class="stats-icon">
                            <i class="fa fa-hourglass fa-2x mb-2"></i>
                        </div>
                        <div class="stats-count">
                            <h1 class="fw-bold" id="total-pending"></h1>
                            <h6 class="mb-0">Pending</h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-md-3 mb-3 text-center">
            <div class="stats-card border bg-theme-green px-3 py-4 w-100 shadow-lg rounded">
                <a href="#" class="text-decoration-none">
                    <div class="stats-card-content d-flex align-items-center justify-content-center">
                        <div class="stats-icon">
                            <i class="fa fa-spinner fa-2x mb-2"></i>
                        </div>
                        <div class="stats-count">
                            <h1 class="fw-bold" id="total-reviewed"></h1>
                            <h6 class="mb-0">Reviewed</h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-md-3 mb-3 text-center">
            <div class="stats-card border bg-theme-green px-3 py-4 w-100 shadow-lg rounded">
                <a href="#" class="text-decoration-none">
                    <div class="stats-card-content d-flex align-items-center justify-content-center">
                        <div class="stats-icon">
                            <i class="fa fa-clipboard-check fa-2x mb-2"></i>
                        </div>
                        <div class="stats-count">
                            <h1 class="fw-bold" id="total-approved"></h1>
                            <h6 class="mb-0">Approved</h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-md-3 mb-3 text-center">
            <div class="stats-card border bg-theme-green px-3 py-4 w-100 shadow-lg rounded">
                <a href="#" class="text-decoration-none">
                    <div class="stats-card-content d-flex align-items-center justify-content-center">
                        <div class="stats-icon">
                            <i class="fa fa-user-check fa-2x mb-2"></i>
                        </div>
                        <div class="stats-count">
                            <h1 class="fw-bold" id="total-locked"></h1>
                            <h6 class="mb-0">Locked</h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Mid Year Reviews & Final Year Reviews Sections Side-by-Side -->
    <div class="row">
        <!-- Mid Year Reviews Section -->
        <div class="col-md-6 mb-3">
            <h3 class="text-center mb-4">Mid Year Reviews</h3>
            <div class="d-flex flex-column align-items-center">
                <!-- Employee Review Submitted -->
                <div class="stats-card border bg-theme-green px-3 py-4 w-75 mb-3 shadow-lg rounded text-center">
                    <a href="#" class="text-decoration-none">
                        <div class="stats-card-content d-flex align-items-center justify-content-center">
                            <div class="stats-icon">
                                <i class="fa fa-check-circle fa-2x mb-2"></i>
                            </div>
                            <div class="stats-count">
                                <h1 class="fw-bold" id="total-mid-employee_review_submitted"></h1>
                                <h6 class="mb-0">Employee Reviews Submitted</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Manager Review Submitted -->
                <div class="stats-card border bg-theme-green px-3 py-4 w-75 mb-3 shadow-lg rounded text-center">
                    <a href="#" class="text-decoration-none">
                        <div class="stats-card-content d-flex align-items-center justify-content-center">
                            <div class="stats-icon">
                                <i class="fa fa-check-circle fa-2x mb-2"></i>
                            </div>
                            <div class="stats-count">
                                <h1 class="fw-bold" id="total-mid-manager_review_submitted"></h1>
                                <h6 class="mb-0">Manager Reviews Submitted</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- HOD Review Submitted -->
                <div class="stats-card border bg-theme-green px-3 py-4 w-75 mb-3 shadow-lg rounded text-center">
                    <a href="#" class="text-decoration-none">
                        <div class="stats-card-content d-flex align-items-center justify-content-center">
                            <div class="stats-icon">
                                <i class="fa fa-check-circle fa-2x mb-2"></i>
                            </div>
                            <div class="stats-count">
                                <h1 class="fw-bold" id="total-mid-hod_review_submitted"></h1>
                                <h6 class="mb-0">HOD Reviews Submitted</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- HR Review Submitted -->
                <div class="stats-card border bg-theme-green px-3 py-4 w-75 mb-3 shadow-lg rounded text-center">
                    <a href="#" class="text-decoration-none">
                        <div class="stats-card-content d-flex align-items-center justify-content-center">
                            <div class="stats-icon">
                                <i class="fa fa-check-circle fa-2x mb-2"></i>
                            </div>
                            <div class="stats-count">
                                <h1 class="fw-bold" id="total-mid-hr_review_submitted"></h1>
                                <h6 class="mb-0">HR Reviews Submitted</h6>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Final Year Reviews Section -->
        <div class="col-md-6 mb-3">
            <h3 class="text-center mb-4">Final Year Reviews</h3>
            <div class="d-flex flex-column align-items-center">
                <!-- Employee Review Submitted -->
                <div class="stats-card border bg-theme-green px-3 py-4 w-75 mb-3 shadow-lg rounded text-center">
                    <a href="#" class="text-decoration-none">
                        <div class="stats-card-content d-flex align-items-center justify-content-center">
                            <div class="stats-icon">
                                <i class="fa fa-check-circle fa-2x mb-2"></i>
                            </div>
                            <div class="stats-count">
                                <h1 class="fw-bold" id="total-final-employee_review_submitted"></h1>
                                <h6 class="mb-0">Employee Reviews Submitted</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Manager Review Submitted -->
                <div class="stats-card border bg-theme-green px-3 py-4 w-75 mb-3 shadow-lg rounded text-center">
                    <a href="#" class="text-decoration-none">
                        <div class="stats-card-content d-flex align-items-center justify-content-center">
                            <div class="stats-icon">
                                <i class="fa fa-check-circle fa-2x mb-2"></i>
                            </div>
                            <div class="stats-count">
                                <h1 class="fw-bold" id="total-final-manager_review_submitted"></h1>
                                <h6 class="mb-0">Manager Reviews Submitted</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- HOD Review Submitted -->
                <div class="stats-card border bg-theme-green px-3 py-4 w-75 mb-3 shadow-lg rounded text-center">
                    <a href="#" class="text-decoration-none">
                        <div class="stats-card-content d-flex align-items-center justify-content-center">
                            <div class="stats-icon">
                                <i class="fa fa-check-circle fa-2x mb-2"></i>
                            </div>
                            <div class="stats-count">
                                <h1 class="fw-bold" id="total-final-hod_review_submitted"></h1>
                                <h6 class="mb-0">HOD Reviews Submitted</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- HR Review Submitted -->
                <div class="stats-card border bg-theme-green px-3 py-4 w-75 mb-3 shadow-lg rounded text-center">
                    <a href="#" class="text-decoration-none">
                        <div class="stats-card-content d-flex align-items-center justify-content-center">
                            <div class="stats-icon">
                                <i class="fa fa-check-circle fa-2x mb-2"></i>
                            </div>
                            <div class="stats-count">
                                <h1 class="fw-bold" id="total-final-hr_review_submitted"></h1>
                                <h6 class="mb-0">HR Reviews Submitted</h6>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>




    <!-- MID YEAR -->
        {{-- <div class="col-xxl-3 col-xl-8 col-lg-8 col-lg-8 col-md-12 order-xxl-3 order-xl-2 order-lg-2 order-2 status-chart mb-3">
            <div class="chart-section">
                <div class=" chart-section-heading my-3">
                    <h6 class="mb-0 fw-bold">Goals Status Report</h6>
                </div>
                <div class="chart-box">
                    <div class="goalsPieChart" id="goalsPieChart"></div>
                </div>
            </div>
        </div>

        <div
            class="col-xxl-10 offset-xxl-2 col-lg-12  col-md-12 order-xxl-4 order-xl-4 order-lg-4 order-4 category-chart mb-3">
            <div class="chart-section">
                <div class=" chart-section-heading my-3">
                    <h6 class="mb-0 fw-bold">Mid Year Reviews</h6>
                </div>
                <div class="chart-box">
                    <div id="categoryWiseComplaintsChart" class="categoryWiseComplaintsChart"></div>
                </div>
            </div>
        </div> --}}

<!-- Resources -->
<script src="https://cdn.amcharts.com/lib/4/core.js"></script>
<script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
<script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
<script src="https://cdn.amcharts.com/lib/4/plugins/sliceGrouper.js"></script>



<style>
.no-data-found {
    font-size: 16px;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
<style>
#complaintChartMnaMpaWise {
    width: 100%;
    height: 500px;
}
</style>

<style>
#goalsPieChart {
    width: 100%;
    height: 500px;
}
</style>

<style>
#categoryWiseComplaintsChart {
    width: 100%;
    height: 300px;
}
@media only screen and (max-width: 1024px) {
    #categoryWiseComplaintsChart {

     height: calc(100vh - 200px);
}   
}
</style>

<script>
var complaintCountsMnaMpa = {}
am4core.options.autoDispose = true;

// Function to generate a random color
function getRandomColor() {

    const letters = '89ABCDEF'; // Using only the bright range
    let color = '#';
    for (let i = 0; i < 6; i++) {
        color += letters[Math.floor(Math.random() * letters.length)];
    }
    return color;
}


function generategoalsPieChart(dataset) {

// console.log(dataset);
    // Create Complain Pie Chart Instance
    var goalsPieChart = am4core.create("goalsPieChart", am4charts
        .PieChart);
    goalsPieChart.legend = new am4charts.Legend();
    goalsPieChart.legend.maxHeight = 200;
    goalsPieChart.legend.scrollable = true;
    goalsPieChart.legend.fontSize = 12;
    goalsPieChart.legend.valueLabels.template.align = "left";
    goalsPieChart.legend.valueLabels.template.textAlign = "start";

    goalsPieChart.legend.labels.template.text =
        "{goalStatus}: ";

    // Binding Data

    var sum = 0;
    for (var key in dataset) {
        if (dataset.hasOwnProperty(key)) {
            sum += dataset[key]['count'];
        }
    }


    if (sum > 0) {

        let int = 0;

        const colors = ["#1ccab8", "#a01497", "#e64b55", "#508ff4", "#ffbf43"];
        for (const key in dataset) {
            goalsPieChart.data.push({
                goalStatus: dataset[key].name,
                value: dataset[key].count,
                color: colors[int++],
                statusId :key
                
            });
            if (int == colors.length) {
                int = 0;
            }
        }
    } else {
        goalsPieChart.hidden = true;
        $("#goalsPieChart").html(
            '<div class="no-data-found">No Data found!</div>');
    }


    // Add and configure Series
    var goalsPieChartSeries = goalsPieChart.series.push(new am4charts
        .PieSeries());
    goalsPieChartSeries.dataFields.value = "value";
    goalsPieChartSeries.dataFields.statusId = "statusId";
    goalsPieChartSeries
        .dataFields.category = "goalStatus";
    goalsPieChartSeries.slices.template
        .stroke = am4core.color("#fff");
    goalsPieChartSeries.slices.template
        .strokeOpacity = 1;
    goalsPieChartSeries.slices.template.propertyFields
        .fill = "color";
    goalsPieChartSeries.slices.template.cornerRadius = 1;


    goalsPieChartSeries.slices.template.tooltipText =
        // "{category}: [bold]{value.percent.formatNumber('0.00')}%[/] [bold]({value}) Complaints[/]";
        "{goalStatus}: [bold]{value} Goals[/]";
    goalsPieChartSeries.labels
        .template.disabled = true;
    goalsPieChartSeries.ticks.template.disabled =
        true;


    // This creates initial animation
    goalsPieChartSeries.hiddenState.properties.opacity =
        1;
    goalsPieChartSeries.hiddenState.properties.endAngle = -
        90;
    goalsPieChartSeries.hiddenState.properties.startAngle = -90;

    // goalsPieChart.radius = am4core.percent();
    goalsPieChart.innerRadius = am4core.percent(10);
    goalsPieChart.logo
        .disabled = true;
    goalsPieChart.hiddenState.properties.radius = am4core
        .percent(0);


        // Set the Slice Click Event and set the url as per status

        goalsPieChartSeries.slices.template.events.on("hit", function(event) {
        let statusCategory = event.target.dataItem.category;
        let statusValue = event.target.dataItem.value;
        let statusId = event.target.dataItem.statusId;
    });

}

// Create categoryWiseComplaintsChart instance
function generateCategoryWiseChart(dataset) {

    var categoryWiseComplaintsChart = am4core.create("categoryWiseComplaintsChart",
        am4core.Container);
    categoryWiseComplaintsChart.width = am4core.percent(
        100);
    categoryWiseComplaintsChart.height = am4core.percent(
        100);
    categoryWiseComplaintsChart.layout =
        "horizontal";
    categoryWiseComplaintsChart.logo.disabled = true;


    // Create categoryWisegoalsPieChart instance
    var categoryWisegoalsPieChart = categoryWiseComplaintsChart.createChild(
        am4charts.PieChart3D);
    categoryWisegoalsPieChart.width = am4core
        .percent(45);
    categoryWisegoalsPieChart.hiddenState.properties.opacity = 0;



    // Binding data
    // categoryWisegoalsPieChart.data = dataset;

    if (dataset.length > 0) {
        categoryWisegoalsPieChart.data = dataset;
    } else {
        categoryWiseComplaintsChart.hidden = true;
        $("#categoryWiseComplaintsChart").html(
            '<div class="no-data-found">No Data found!</div>');
    }


    categoryWisegoalsPieChart.innerRadius = am4core.percent(
        50);
    categoryWisegoalsPieChart.depth = 15;



    // Add and configure series
    var categoryWisegoalsPieChartSeries = categoryWisegoalsPieChart.series
        .push(new am4charts
            .PieSeries3D());
    categoryWisegoalsPieChartSeries.dataFields.value =
        "value";
    categoryWisegoalsPieChartSeries.dataFields.category =
        "category";
    categoryWisegoalsPieChartSeries.slices.template.propertyFields
        .fill =
        "color";
    categoryWisegoalsPieChartSeries.labels.template.disabled =
        true;
    categoryWisegoalsPieChartSeries.slices.template.cornerRadius =
        5;
    categoryWisegoalsPieChartSeries.colors.step = 3;

    // Set up labels
    var centerLabel1 = categoryWisegoalsPieChart.seriesContainer.createChild(
        am4core.Label);
    centerLabel1.text = "";
    centerLabel1.horizontalCenter =
        "middle";
    centerLabel1.fontSize = 35;
    centerLabel1.fontWeight =
        600;
    centerLabel1.dy = -30;

    var centerLabel2 = categoryWisegoalsPieChart.seriesContainer.createChild(
        am4core.Label);
    centerLabel2.text = "";
    centerLabel2.horizontalCenter =
        "middle";
    centerLabel2.fontSize = 12;
    centerLabel2.dy = 20;


    // Auto-select first slice on load
    categoryWisegoalsPieChart.events.on("ready", function(ev) {
        categoryWisegoalsPieChartSeries.slices.getIndex(0).isActive =
            true;
    });

    // Set up toggling events
    categoryWisegoalsPieChartSeries.slices.template.events.on("toggled",
        function(
            ev) {
            if (ev.target.isActive) {

                // Untoggle other slices
                categoryWisegoalsPieChartSeries.slices.each(function(
                    slice) {
                    if (slice != ev.target) {
                        slice.isActive = false;
                    }
                });

                // Update column chart
                categoryWiseComplaintsColumnChartSeries.appeared = false;
                categoryWiseComplaintsColumnChart.data = ev.target.dataItem
                    .dataContext.breakdown;
                categoryWiseComplaintsColumnChartSeries.fill = ev.target.fill;
                categoryWiseComplaintsColumnChartSeries.reinit();

                // Update labels
                centerLabel1.text = categoryWisegoalsPieChart
                    .numberFormatter
                    .format(ev.target
                        .dataItem
                        .values.value.percent, "#.'%'");
                centerLabel1.fill = ev.target.fill;

                centerLabel2.text = ev.target.dataItem.category;
            }
        });


    // Create categoryWiseComplaintsColumnChart instance
    var categoryWiseComplaintsColumnChart = categoryWiseComplaintsChart.createChild(
        am4charts.XYChart);

    // Create axes
    var categoryWiseComplaintsColumnChartCategoryAxis =
        categoryWiseComplaintsColumnChart.yAxes.push(new am4charts
            .CategoryAxis());
    categoryWiseComplaintsColumnChartCategoryAxis
        .dataFields.category = "category";
    categoryWiseComplaintsColumnChartCategoryAxis
        .renderer.grid.template.location =
        0;
    categoryWiseComplaintsColumnChartCategoryAxis.renderer.inversed = true;


    categoryWiseComplaintsColumnChartCategoryAxis.renderer.minGridDistance = 20;
    const categoryWiseComplaintsColumnChartCategoryAxisLabelTemplate =
        categoryWiseComplaintsColumnChartCategoryAxis.renderer.labels
        .template;
    categoryWiseComplaintsColumnChartCategoryAxisLabelTemplate
        .fontSize =
        12;
    categoryWiseComplaintsColumnChartCategoryAxis.renderer.labels.template
        .truncate =
        false;
    categoryWiseComplaintsColumnChartCategoryAxis.renderer.labels.template
        .maxWidth =
        150;

    var categoryWiseComplaintsColumnChartValueAxis =
        categoryWiseComplaintsColumnChart
        .xAxes.push(new am4charts
            .ValueAxis());


    // Create series
    var categoryWiseComplaintsColumnChartSeries = categoryWiseComplaintsColumnChart
        .series
        .push(new am4charts
            .ColumnSeries());
    categoryWiseComplaintsColumnChartSeries.dataFields
        .valueX = "value";
    categoryWiseComplaintsColumnChartSeries.dataFields
        .categoryY = "category";
    categoryWiseComplaintsColumnChartSeries.columns
        .template.strokeWidth = 0;
    categoryWiseComplaintsColumnChartSeries.columns
        .template.propertyFields.fill =
        "color";
    categoryWiseComplaintsColumnChartSeries.columns.template.tooltipText =
        " {categoryY} has [bold]{valueX}[/] Complaints";
    categoryWiseComplaintsColumnChartSeries.tooltip.label.fontSize = 12;
    categoryWiseComplaintsColumnChartSeries.tooltip.label.maxWidth = 150;


    categoryWiseComplaintsColumnChartSeries.tooltip.label.wrap = true;
    categoryWiseComplaintsColumnChartSeries.tooltip.keepTargetHover = true;

    var categoryWiseComplaintsColumnChartvalueLabel =
        categoryWiseComplaintsColumnChartSeries.columns.template
        .createChild(am4core.Label);
    categoryWiseComplaintsColumnChartvalueLabel
        .text =
        "[bold]{valueX}[/] Complaints";
    categoryWiseComplaintsColumnChartvalueLabel
        .fontSize = 12;
    categoryWiseComplaintsColumnChartvalueLabel.valign =
        "middle";
    categoryWiseComplaintsColumnChartvalueLabel.dx = 10;



    if (window.innerWidth <= 1024) {
        categoryWiseComplaintsChart.layout =
            "vertical";

        categoryWisegoalsPieChart.width = am4core
            .percent(50);
        categoryWisegoalsPieChart.innerRadius = am4core.percent(
            25);
        categoryWisegoalsPieChart.depth = 10

        categoryWiseComplaintsColumnChart.width = am4core
            .percent(100);

        categoryWiseComplaintsColumnChartCategoryAxis.renderer.labels
            .template.disabled = true


        // Set up labels
        var centerLabel1 = categoryWisegoalsPieChart.seriesContainer.createChild(am4core.Label);
        centerLabel1.text = "";
        centerLabel1.isMeasured = false;
        centerLabel1.x = 80;
        centerLabel1.y = -40;
        centerLabel1.fontSize = 35;
        centerLabel1.fontWeight = 600;
        var centerLabel2 = categoryWisegoalsPieChart.seriesContainer.createChild(
            am4core.Label);
        centerLabel2.text = "";
        centerLabel2.maxWidth = 100;
        centerLabel2.wrap = true;
        centerLabel2.fontSize = 12;
        centerLabel2.align = "center";
        centerLabel2.isMeasured = false;
        centerLabel2.x = 80;
        centerLabel2.y = 0;
        categoryWiseComplaintsColumnChart.scrollbarY = new am4core.Scrollbar();        
    }
}

function getCountData(filterValue, userId = null, customStartDate = null, customEndDate = null, usertype = null) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(".loader").show();
    $.ajax({
        url: "{{route('get.count.data')}}",
        dataType: 'json',
        method: 'post',
        data: {
            filterValue: filterValue,
            customStartDate: customStartDate,
            customEndDate: customEndDate,
            usertype: usertype
        },
        success: function(result) {
            $('#total-goalCounts').text(JSON.stringify(result.goalCounts));
            $('#total-goalStatusCount').text(JSON.stringify(result.goalStatusCount));
            $('#total-midYearReviewCounts').text(JSON.stringify(result.midYearReviewCounts));
            $('#total-finalYearReviewCounts').text(JSON.stringify(result.finalYearReviewCounts));
            
            $('#total-pending').text(parseInt(result.goalStatusCount.pending) || 0);
            $('#total-reviewed').text(parseInt(result.goalStatusCount.reviewed) || 0);
            $('#total-approved').text(parseInt(result.goalStatusCount.approved) || 0);
            $('#total-locked').text(parseInt(result.goalStatusCount.locked) || 0);

            $('#total-mid-employee_review_submitted').text(parseInt(result.midYearReviewCounts.employee_review_submitted) || 0);
            $('#total-mid-manager_review_submitted').text(parseInt(result.midYearReviewCounts.manager_review_submitted) || 0);
            $('#total-mid-hod_review_submitted').text(parseInt(result.midYearReviewCounts.hod_review_submitted) || 0);
            $('#total-mid-hr_review_submitted').text(parseInt(result.midYearReviewCounts.hr_review_submitted) || 0);

            $('#total-final-employee_review_submitted').text(parseInt(result.finalYearReviewCounts.employee_review_submitted) || 0);
            $('#total-final-manager_review_submitted').text(parseInt(result.finalYearReviewCounts.manager_review_submitted) || 0);
            $('#total-final-hod_review_submitted').text(parseInt(result.finalYearReviewCounts.hod_review_submitted) || 0);
            $('#total-final-hr_review_submitted').text(parseInt(result.finalYearReviewCounts.hr_review_submitted) || 0);

            // var goalCounts = result.goalCounts;
            var goalStatusCount = result.goalStatusCount;
            // var midYearReviewCounts = result.midYearReviewCounts;
            // var finalYearReviewCounts = result.finalYearReviewCounts;

            var defaultAvatarImage = '/assets/images/default/profile-large.jpg';

            // var hasRole = result.hasRole.toString().toLowerCase();

            am4core.ready(function() {

                // Chart Themes begin
                am4core.useTheme(am4themes_animated);
                // Chart Themes end

                // ################################################### goalsPieChart CODE STARTS FROM HERE ################################################### //
                // generategoalsPieChart(goalStatusCount);
                // ################################################### goalsPieChart CODE ENDS HERE ################################################### //

                // ################################################### categoryWiseComplaintsChart CODE STARTS FROM HERE ################################################### //
                // generateCategoryWiseChart(midYearReviewCounts);
                // ################################################### categoryWiseComplaintsChart CODE ENDS HERE ################################################### //


                $(".loader").hide();

            });

        },
        error: function(data, textStatus, errorThrown) {
            $(".loader").hide();
            console.log(JSON.stringify(data));
        }
    });
}


$("#showDateFilterBox").click(function() {
    $("#dateFilterBox").toggle();
});


$(document).on('click', '.custom-date-search', function() {

    let customStartDate = $(".start-date").val();
    let customEndDate = $(".end-date").val();
    $(".custom-date-search").prop("selectedIndex", 0);
    getCountData('', '', customStartDate, customEndDate);

});

getCountData('');

$(document).on('click', '.filters', function() {

    $('.filters').removeClass('btn-primary');
    $('.filters').addClass('btn-outline-primary');

    $(this).addClass('btn-primary');
    $(this).removeClass('btn-outline-primary');

    let filterValue = $(this).attr("data-value");

    getCountData(filterValue);

    });


$(document).on('click', '.widgetUrl', function() {

    var filterValue = '';

    let DataUrl = $(this).attr("data-url");

    var firstBtnPrimary = $(".filters.btn-primary").first();
    if (firstBtnPrimary.length > 0) {
        var filterValue = firstBtnPrimary.data("value");
    }
    console.log("Filter value: " + filterValue);

    if (DataUrl.indexOf("?") === -1) {
        DataUrl += "?dashboard_filter=" + filterValue;
    } else {
        DataUrl += "&dashboard_filter=" + filterValue;
    }
    window.location.href = DataUrl;

});


$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>

@endsection