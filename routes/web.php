<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route::view('/new-profile', 'new-profile.index');
Route::get('/new-user-profile', function () {
    return view('new-user-profile');
});
Route::group(['namespace' => 'App\Http\Controllers\Auth', 'middleware' => ['guest']], function () {

    /**
     * Register Routes
     */
    Route::get('/register', 'RegisterController@show')->name('register.show');
    Route::post('/register', 'RegisterController@register')->name('register.perform');

    /**
     * Login Routes
     */
    Route::get('/', 'LoginController@show')->name('login');
    Route::get('/login', 'LoginController@show')->name('login.show');
    Route::post('/login', 'LoginController@login')->name('login.perform');

    // Forgot Password Routes
    Route::get('forget-password', 'ForgotPasswordController@showForgetPasswordForm')->name('forget.password.get');
    Route::post('forget-password', 'ForgotPasswordController@submitForgetPasswordForm')->name('forget.password.post');
    Route::get('reset-password/{token}', 'ForgotPasswordController@showResetPasswordForm')->name('reset.password.get');
    Route::post('reset-password', 'ForgotPasswordController@submitResetPasswordForm')->name('reset.password.post');
});


Route::group(['namespace' => 'App\Http\Controllers'], function () {
    /**
     * Home Routes
     */
    Route::group(['middleware' => ['auth', 'permission']], function () {
        /**
         * Logout Routes
         */
        Route::get('/logout', 'LogoutController@perform')->name('logout.perform');

        /**
         * User Routes
         */
        Route::group(['prefix' => 'users'], function () {
            Route::get('/', 'UsersController@index')->name('users.index');
            Route::get('/create', 'UsersController@create')->name('users.create');
            Route::post('/create', 'UsersController@store')->name('users.store');
            Route::get('/{user}/show', 'UsersController@show')->name('users.show');
            Route::get('/{user}/edit', 'UsersController@edit')->name('users.edit');
            Route::patch('/{user}/update', 'UsersController@update')->name('users.update');
            Route::delete('/{user}/delete', 'UsersController@destroy')->name('users.destroy');
            Route::get('/search-users', 'UsersController@searchUsers')->name('users.search');
        });

        Route::resource('roles', RolesController::class);
        Route::resource('permissions', PermissionsController::class);


        #Attendance
        Route::get('/scan-qr-code', 'ParticipantController@scanQrCode')->name('scan.qr.code');
        Route::post('/attendance-save', 'ParticipantController@save')->name('attendance.save');

        #AttendanceCSV
        Route::get('export/index', 'ExportController@index')->name('index');
        Route::post('/export-csv', 'ExportController@exportCSVFile')->name('export.csv');

        #Participants
        Route::get('/participant/{eventId}', 'ParticipantController@addParticipantForm')->name('participant.form');
        Route::post('/participant-perform', 'ParticipantController@addParticipantPerform')->name('participant.perform');
        Route::delete('/participants/{user}/{session}', 'ParticipantController@destroy')->name('participants.destroy');


        #events
        Route::get('/events', 'EventController@index')->name('events');
        Route::get('events-edit/{event}', 'EventController@editForm')->name('events.editForm');
        Route::post('events-edit/{event}', 'EventController@updateEvent')->name('events.updateEvent');
        Route::delete('/delete/{event}', 'EventController@destroy')->name('events.destroy');
        Route::post('/createeventperform', 'EventController@createeventperform')->name('createevent.perform');
        Route::get('/event-detail/{event}', 'EventController@detail')->name('events.detail');

        #calender
        Route::get('/calendar', 'EventController@show')->name('calendar.show');
        Route::post('/calendar-events', 'EventController@calendarEvents')->name('calendar.events');
        Route::get('/get-form/{modalId}', 'EventController@getForm')->name('get-form');
        Route::post('/event-add', 'EventController@insert')->name('event-add');
        Route::get('/dashboard', 'DashboardController@index')->name('dashboard');

        #sessions
        Route::get('/session/{eventId}', 'EventSessionController@addSessionForm')->name('session.form');
        Route::post('/session-perform', 'EventSessionController@addSessionPerform')->name('session.perform');
        Route::get('/session-update/{sessionId}', 'EventSessionController@updateSessionForm')->name('session.updateForm');
        Route::post('session-perform/{sessionId}', 'EventSessionController@updateSessionPerform')->name('session.updateSession');
        Route::delete('/session/{event}/{session}', 'EventSessionController@destroy')->name('session.destroy');
        Route::get('/view-qrcode/{eventSessionId}', 'EventSessionController@viewQrCode')->name('view.qrcode');

        #days
        Route::get('/add-day-form/{eventSessionId}', 'EventSessionDayController@addDaysForm')->name('session.addDaysForm');
        Route::post('/add-day-perform', 'EventSessionDayController@addDaysPerform')->name('session.addDaysPerform');
        Route::get('/edit-day-form/{eventSessionId}/{eventSessionDayId}', 'EventSessionDayController@editDaysForm')->name('session.editDaysForm');
        Route::post('/edit-day-perform', 'EventSessionDayController@editDaysPerform')->name('session.editDaysPerform');
        Route::delete('/day/{eventSessionDayId}', 'EventSessionDayController@destroy')->name('session.destroyDay');
        Route::get('/viewDays/{eventSessionId}', 'EventSessionDayController@viewDays')->name('view.sessionDays');
        Route::get('/view-dayqrcode/{eventSessionDayId}', 'EventSessionDayController@viewDayQrCode')->name('view.dayqrcode');

        Route::post('/regenerate-qr-code', 'App\Http\Controllers\ParticipantController@regenerateQrCode')->name('regenerate.qr.code');

        #Configurations
        Route::get('/api-setting', 'ConfigurationController@apiSettingForm')->name('api.setting.form');
        Route::post('/api-setting', 'ConfigurationController@apiSettingSave')->name('setting.save');


        #profile
        Route::get('/profile', 'ProfileController@index')->name('profile.index');
        Route::post('/profile-image-upload', 'ProfileController@profileImageUpload')->name('profile.image.upload');
        Route::post('/profile-image-remove', 'ProfileController@profileImageRemove')->name('profile.image.remove');


        #change-password
        Route::post('/change-password', 'ChangePasswordController@changePassword')->name('change.password.perform');

        #RecordAttendanceManually
        Route::get('/record-attendance-form/{participantId}/{eventSessionId}', 'AttendanceController@recordAttendance')->name('record.attendance.form');
        Route::post('/update-attendance', 'AttendanceController@manualAttendance')->name('attendance.update');

        #event attachments
        Route::post('/upload-documents', 'EventController@store')->name('event.document.upload');
        Route::get('/attachment-delete/{id}', 'EventController@eventDocumentRemove')->name('attachment.delete');
        Route::post('/update-visibility','EventController@updateVisibilityFlag')->name('update.visibility');

        #event feedback
        Route::post('/update-question-visibility','FeedbackQuestionsController@updateQuestionVisibility')->name('question.display');
        Route::post('/submit-feedback','EmployeeFeedbackController@submitFeedback')->name('submit.feedback');
        Route::post('/insert-question','FeedbackQuestionsController@insertQuestion')->name('insert.question');
        Route::delete('/question/{questionId}', 'FeedbackQuestionsController@destroy')->name('question.destroy');
        Route::get('/feedback','FeedbackQuestionsController@index')->name('feedback.question');
        Route::get('/employee-feedback/{eventId}','EmployeeFeedbackController@index')->name('employee.feedback');

        Route::get('/answers','AnswersController@index')->name('feedback.answer');
        Route::post('/insert-answer','AnswersController@insertAnswers')->name('insert.answer');
        Route::post('/update-answer-visibility','AnswersController@updateAnswerVisibility')->name('answer.display');
        Route::delete('/answer/{answerId}', 'AnswersController@destroy')->name('answer.destroy');

        Route::get('/export-calendar/{month}/{year}', 'ExportController@calendar')->name('export.calendar');

        // Video Link https://youtu.be/VXFSe-D5SCA
        // Start Form Builder===============================================================
        // Step 1
        Route::get('form-builder', 'FormBuilderController@index')->name('form.builder');
        // Step 2
        //Route::view('formbuilder', 'FormBuilder.create');
        Route::get('form-builder/create', 'FormBuilderController@createForm')->name('create.form.builder');
        // Step 3
        Route::post('save-form-builder', 'FormBuilderController@create')->name('save.form.builder');
        // Step 4
        Route::delete('form-delete/{id}', 'FormBuilderController@destroy')->name('delete.form.builder');

        // Step 5
        Route::get('/form-builder/edit/{id}', 'FormBuilderController@editForm')->name('edit.form.builder');
        Route::get('get-form-builder-edit', 'FormBuilderController@editData')->name('get.form.builder.edit');
        Route::post('update-form-builder', 'FormBuilderController@update')->name('update.form.builder');
        Route::get('/form-builder/response/{formBuilder}', 'FormBuilderController@response')->name('response.form.builder');
        Route::get('/export-form-builder-response/{formBuilder}', 'ExportController@formBuilderResponse')->name('export.form.builder.response');

        #Holidays
        Route::get('/mark-holiday-form/{holiday?}', 'HolidayController@markHolidayForm')->name('mark.holiday.form');
        Route::post('/mark-holiday', 'HolidayController@markHoliday')->name('mark.holiday');
        Route::delete('/delete-holiday/{id}', 'HolidayController@deleteHoliday')->name('delete.holiday');

        //Goals Objectives
        Route::get('/goals', 'GoalObjectiveController@index')->name('goals.index');
        Route::get('/objectives-form', 'GoalObjectiveController@goalObjectivesForm')->name('goals.objectives.form');
        Route::post('/objectives-perform', 'GoalObjectiveController@goalObjectivesPerform')->name('goals.objectives.set');
        Route::post('/objectives-update', 'GoalObjectiveController@updateObjectivePerform')->name('goals.objectives.update');
        Route::delete('/objectives/{id}', 'GoalObjectiveController@destroy')->name('goals.objectives.destroy');

        //Goals
        Route::get('/goals-edit/{goal}', 'GoalController@index')->name('goals.edit');
        Route::get('/add-form/{goal}', 'GoalController@goalsForm')->name('goals.form');
        Route::post('/goals-perform', 'GoalController@goalsPerform')->name('goals.set');
        Route::delete('/goals/{id}', 'GoalController@destroy')->name('goals.destroy');
        Route::get('/task-edit/{id}', 'GoalController@editGoalForm')->name('task.edit');
        Route::post('/task-update', 'GoalController@editGoalPerform')->name('task.update');

        //Assign Goals
        Route::get('/assign-goals/{id}','GoalObjectiveUserController@assignGoalsForm')->name('goals.assign.form');
        Route::post('/assign-perform', 'GoalObjectiveUserController@assignGoalsPerform')->name('goals.assign.perform');


    });
});

//Dynamic form route for employee
Route::get('/form-builder/read/{id}', 'App\Http\Controllers\FormsController@readForm')->name('read.form.builder');
Route::get('get-form-builder', 'App\Http\Controllers\FormsController@read')->name('get.form.builder');
Route::post('save-form-transaction', 'App\Http\Controllers\FormsController@create')->name('save.form.transaction');

Route::group(['middleware' => ['auth.outlook']], function () {
Route::get('/sync-outlook-calendar/{token?}', 'App\Http\Controllers\OutlookController@redirectToAzure')->name('sync.outlook.calendar');
Route::get('/callback', 'App\Http\Controllers\OutlookController@handleAzureCallback')->name('callback');
Route::get('outlook-calendar-creating-event', 'App\Http\Controllers\OutlookController@outlookCalendarCreatingEvent')->name('outlook.calendar.creating.event');
});




#Mid year review
Route::get('/mid-year-review/{employeeId?}', 'App\Http\Controllers\MidYearReviewController@create')->name('mid.year.review.create');
Route::post('/mid-year-self-assessment-review', 'App\Http\Controllers\MidYearReviewController@midYearSelfAssessmentReview')->name('mid.year.self.assessment.review');
Route::post('/mid-year-manager-review', 'App\Http\Controllers\MidYearReviewController@midYearManagerReview')->name('mid.year.manager.review');
Route::post('/mid-year-hod-review', 'App\Http\Controllers\MidYearReviewController@midYearHodReview')->name('mid.year.hod.review');
Route::post('/mid-year-hr-review', 'App\Http\Controllers\MidYearReviewController@midYearHrReview')->name('mid.year.hr.review');

#Final year review
Route::get('/final-year-review/{employeeId?}', 'App\Http\Controllers\FinalYearReviewController@create')->name('final.year.review.create');
Route::post('/final-year-self-assessment-review', 'App\Http\Controllers\FinalYearReviewController@finalYearSelfAssessmentReview')->name('final.year.self.assessment.review');
Route::post('/final-year-manager-review', 'App\Http\Controllers\FinalYearReviewController@finalYearManagerReview')->name('final.year.manager.review');
Route::post('/final-year-hod-review', 'App\Http\Controllers\FinalYearReviewController@finalYearHodReview')->name('final.year.hod.review');
Route::post('/final-year-hr-review', 'App\Http\Controllers\FinalYearReviewController@finalYearHrReview')->name('final.year.hr.review');
Route::get('/graph', 'App\Http\Controllers\DashboardController@dashboard')->name('graph');

Route::post('/get-count-data', 'App\Http\Controllers\DashboardController@getCountData')->name('get.count.data');

Route::get('/review-deadline-form','App\Http\Controllers\ConfigurationController@reviewsDeadlineForm')->name('review.deadline.form');
Route::post('/review-deadline-perform','App\Http\Controllers\ConfigurationController@reviewsDeadlinePerform')->name('review.deadline.perform');

//Goal Approvals

Route::get('/goal-approve/{employeeId?}', 'App\Http\Controllers\GoalController@goalApprovalForm')->name('goal.approval.form');
Route::get('/hod-approve-goal/{goalObjectiveId}', 'App\Http\Controllers\GoalController@hodGoalApprovalForm')->name('hod.goal.approval.form');
Route::post('/goal-employee-approval','App\Http\Controllers\GoalController@employeeGoalApprove')->name('goal.employee.approval');
Route::post('/goal-hod-approval','App\Http\Controllers\GoalController@hodGoalApprove')->name('goal.hod.approval');
Route::post('/goal-hr-approval','App\Http\Controllers\GoalController@hrGoalApprove')->name('goal.hr.approval');
Route::post('/send-to-hod','App\Http\Controllers\GoalController@sendToHOD')->name('send.to.hod');

// Route::get('/midYearReview/download', 'App\Http\Controllers\PdfController@downloadMidYearReview')->name('midYearReview.download');
Route::get('/review-filled/{employeeId?}', 'App\Http\Controllers\PdfController@reviewFilledView')->name('review.filled');
Route::post('/import-data', 'App\Http\Controllers\UsersController@import')->name('data.import');
Route::get('/import-form','App\Http\Controllers\UsersController@importForm')->name('import.form');

Route::get('/search-team/{managerId}', 'App\Http\Controllers\UsersController@searchTeam')->name('team.search');

