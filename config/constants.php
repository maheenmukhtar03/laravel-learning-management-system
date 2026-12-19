<?php
return [
    'event_reminder_time' =>15,
    'per_page'=>50,

    'roles' =>[
        'admin'     =>'admin',
        'employee'  => 'employee'
    ],
    'files' =>
    [
        'qrCode'            => '/assets/qrcodes/',
        'profile'           => '/assets/uploads/profile/',
        'filetypes' 	    => 'assets/images/icons/filetypes',
        'event_documents'	=> 'assets/uploads/event_documents/',
    ],
    'modal_title' =>
    [
        'request_for_leave'     => 'Request For Leave',
        'create_event'          => 'Add information about the Event',
        'add_participant'       => 'Add Participants',
    ],
    'colors' =>
    [
        '#FF0000' => '#FF0000',
        '#5bc0de' => '#5bc0de',
        '#0000FF' => '#0000FF',
        '#088F8F' => '#088F8F',
        '#228B22' => '#228B22',
        '#badd8c'=>  '#badd8c'
    ],
    
    'date_format'       => 'd-m-Y ',
    'date_time_format'  => 'd-m-Y h:i A',
    'timeZone'          => env('APP_TIMEZONE', 'UTC'),
    'time_format'       => 'h:i A',

    'attendance' => [
        0   => 'Absent',
        1   => 'Present',  
    ],

    'attendance_code' => [
        'absent'  => 0,
        'present' => 1,  
    ],

    'upcoming_event_days' => 3,

    'content_type'=>['formUrlencoded'=>'formUrlencoded','json'=>'json'],
	'http_methods'=>[
		'get'  		=> 'GET',
		'post'		=> 'POST',
		'put'  		=> 'PUT',
		'delete'	=> 'DELETE',
		'patch'		=> 'PATCH'
	],
    'dynamics_odata_apis'=>[
        'employments'       => 'Employments',
        'workers'           => 'Workers'
    ],
    'enabled_or_disabled_cron' => [1=>'Enable', 0 =>'Disable'],
	'api_environment_type' => ['sandbox'=>'Sandbox', 'production' =>'Production'],
    'route_segments' =>
    [
        'dashboard_tab'=>['dashboard' =>'dashboard'],
        'user_tab' =>['users'=>'users', 'roles'=>'roles','permissions'=>'permissions'],
        'training_tab' =>['calendar'=>'calendar', 'events'=>'events', 'feedback'=>'feedback', 'answers'=>'answers'],
        'form_builder_tab' =>['form-builder' => 'form-builder'],
        'setting_tab' =>['api-setting'=>'api-setting'],
        'goals_tab' =>['goals'=>'goals', 'goals-form'=>'goals-form'],
    ],
    'worker_status_code' =>['pending' =>0,'employed'=>1, 'terminated'=>2],
    'worker_status'=>['employed'=>'Employed', 'terminated'=>'Terminated'],
    'file_extension_for_icon' =>['psd','doc','docx','xls','xlsx','zip','rar','ppt','pptx','pdf','mp3'],
    'file_extension_for_resize'=>['jpg','jpeg','png','bmp','gif','svg','webp'],
    'worker_type'=> ['Contractor', 'Employee'],
    'max_files' => 5,
    'zoom_api_time_zone'=>env('ZOOM_API_TIME_ZONE'),
    'max_questions'=>10,
    'max_answers'=>5,
    'admin_landing_url' =>'dashboard',
    'employee_landing_url'=>'profile.index',


    'regions' => [
        '1' => 'North',
        '2' => 'Central',
        '3' => 'South',
        '4' => 'East',
        '5' => 'West',
    ],

    'type_of_session' => [
        '1' => 'Internal',
        '2' => 'External',
    ],

    'unit_of_session' => [
        '1'     => 'Front Ops',
        '2'     => 'Back Ops',
    ],

    'mode_of_session' => [
        '1' => 'Classroom',
        '2'    => 'Online',
    ],

    'estimated_budget' => [
        '1' => 'Yes',
        '0' => 'No',
    ],
    'exclude_form_builder_content_type' =>['header','button','paragraph'],
    'holiday'=>'holiday',
    'holiday_color_code'=>'#FFA500',
    'gender_options' => ['Male','Female','Other'],
    'goal_type'=>[
        'f'=>'Functional Objectives and Goals',
        'b'=>'Behavioral Competence'
    ],

    'goal_type_key'=>[
        'functional_objectives_and_goals'=>'f',
        'behavioral_competence' => 'b'
    ],

    'track_remarks' => [
        'NOT ON-TRACK',
        'ON-TRACK',
    ],

    'review_status' =>[
        1 => 'Employee Review Sumitted',
        2 => 'Manager Review Sumitted',
        3 => 'Hod Review Sumitted',
        4 => 'HR Review Sumitted'
    ],

    'review_status_id' =>[
       'employee_review_sumitted'  => 1,
       'manager_review_sumitted'   => 2,
       'hod_review_sumitted'       => 3,
       'hr_review_sumitted'        => 4
    ],
    
    'employee_role_type' => [
        'manager'   => 'manager',
        'hod'       => 'hod',
        'hr'        => 'hr'
    ],

    'hod_reviews_signs_off' =>[
        '3' => 'Approved',
        '1' => 'Rejected'
    ],
    'hr_review' =>
    [
        '4' => 'Approved',
        //'2' => 'Rejected'
    ],
    'months'=>[
        1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.'
    ],
    'goal_status_id'=>[
        'goals_assigned'    => '1', //goals made by team lead and assigned to employee
        'employee_approved' => '2', //goals approved by employee
        'hod_approved'      => '3', //goals approved by HOD
        'hr_approved'       => '4'  //goals locked by HR
    ],
    'employee_approval_remarks'=>[
        '2' => 'Approved',
        '0' => 'Rejected', 
    ],
    'hod_approvals_signs_off' =>[
        '3' => 'Approved',
        '1' => 'Rejected'
    ],
    'hr_approval' =>
    [
        '4' => 'Approved',
        //'2' => 'Rejected'
    ],
    'job_type'=>['Permanent','Temporary','Internship'],
    'marital_status'=>['Single','Married','Divorced','Widowed'],
    'employment_type'=>['Full-time','Part-time','Contract'],
    'hod_reporting_id' => '7555'
];