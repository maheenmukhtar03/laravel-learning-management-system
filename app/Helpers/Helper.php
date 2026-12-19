<?php // Code within app\Helpers\Helper.php
namespace App\Helpers;
use File;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Arr;
use GuzzleHttp\Client as GClient;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\File;

class Helper
{
//Replace underscore with space and upper case first character in array
   public static function replaceUnderscoreWithSpaceAndUpperCaseFirstCharacter($str) 
   {
	   return ucwords(str_replace("_", " ", $str));
   }

   #excetion response
   public static function getCustomExceptionMessage($exception='')
   {
       \Log::info($exception);
   }

   #Remove image
   public static function removeFile($fileNameWithPath='')
   {

       try{

           if(\File::exists($fileNameWithPath)){
               \File::delete($fileNameWithPath);
           }

           return true;

       }catch(\Exception $e)
       {
           return Helper::getCustomExceptionMessage($e);
           
       }	
   }

   ##############################################Guzzle########################################

	#get bearer token
	public static function getAXAuthToken($configurations=array())
	{
		
		$params 						= array(); 		
		$input	 						= array(); 	
				
		$envType 	= Arr::get($configurations, 'api_environment_type');
		$apiUrl 	= Arr::get($configurations, 'dynamics_odata_employees_token_api_url');

		if($envType == strtolower(config('constants.api_environment_type.sandbox'))) //sandbox
		{
			$resource = env('DYNAMICS_EMPLOYEE_ODATA_SANDBOX_RESOURCE');
		}else{
			$resource = env('DYNAMICS_EMPLOYEE_ODATA_PRODUCTION_RESOURCE');
		}
		
		$input['grant_type'] 			= env('DYNAMICS_EMPLOYEE_ODATA_GRANT_TYPE'); 
		$input['client_id'] 			= env('DYNAMICS_EMPLOYEE_ODATA_CLIENT_ID');
		$input['client_secret'] 		= env('DYNAMICS_EMPLOYEE_ODATA_CLIENT_SECRET');
		$input['scope']           		= env('DYNAMICS_EMPLOYEE_ODATA_SCOPE');
		$input['username']           	= env('DYNAMICS_EMPLOYEE_ODATA_User_Name');
		$input['resource']           	= $resource;

		$params['input']           		= $input;

		$params['apiUrl']     			= $apiUrl;
		$params['headerParams']     	= ['Content-Type' => 'application/x-www-form-urlencoded'];
		$params['httpMethod']     		= config('constants.http_methods.post');
		$params['apiType']     			= config('constants.content_type.formUrlencoded');

		#call api
		$responseBody = Helper::sendRequestToGateway($params);
		  
		//Access Token
		$accessToken = Arr::get($responseBody, 'access_token',false);

		return $accessToken;
	}

	#sendRequestToGateway
	public static function sendRequestToGateway($params=array())
	{
		$response = $returnRespone = array();

		$apiUrl	 		 = Arr::get($params, 'apiUrl');
		$headerParams	 = Arr::get($params, 'headerParams');	
		$input		 	 = Arr::get($params, 'input'); //input fields 
		$httpMethod	 	 = Arr::get($params, 'httpMethod');
		$apiType	 	 = Arr::get($params, 'apiType');
		$sslVerify		 = env('SSL_VERIFY');
		
		//Guzzle Object Instance
		$client = new GClient(); 

		//For Post Method
		if($httpMethod == config('constants.http_methods.post'))
		{
			if($apiType==config('constants.content_type.formUrlencoded'))
			{
				$response = $client->post($apiUrl, [
					'headers' 		=> $headerParams,
					'form_params' 	=> $input,
					'verify' 		=> $sslVerify,
					'timeout' 		=> 120
				]);
			}	
			else if($apiType==config('constants.content_type.json'))
			{
				$response = $client->post($apiUrl, [ 
					'headers' 	=> $headerParams,
					'verify'	=> $sslVerify,
					'timeout' 	=> 120,
					'body' 		=> json_encode($input) 
				]);
			}
		}
		
		//For Get Method
		if($httpMethod == config('constants.http_methods.get')){
			
			if(!empty($input))
			{
				
				$queryString = str_replace('%24', '$', http_build_query($input));
				
				if(!empty($queryString))
				{
					
					if (strpos($apiUrl, "?") !== false) // if ? found then 
					{
						$apiUrl = $apiUrl."&".$queryString;
					}
					else
					{
						$apiUrl = $apiUrl."?".$queryString;
					}
				}
			}

			//get response
            $response = $client->get($apiUrl,['headers' => $headerParams,'verify' => $sslVerify,'timeout' => 120]);
		}

		//For PATCH Method
		if($httpMethod == config('constants.http_methods.patch'))
		{
			if($apiType==config('constants.content_type.formUrlencoded'))
			{
				$response = $client->patch($apiUrl, [
					'headers' 		=> $headerParams,
					'form_params' 	=> $input,
					'verify' 		=> $sslVerify,
					'timeout' 		=> 120
				]);
			}	
			else if($apiType==config('constants.content_type.json'))
			{
				$response = $client->patch($apiUrl, [ 
					'headers' 	=> $headerParams,
					'verify'	=> $sslVerify,
					'timeout' 	=> 120,
					'body' 		=> json_encode($input) 
				]);
			}
		}

		//For Delete Method
		if($httpMethod == config('constants.http_methods.delete'))
		{
			//get response
            $response = $client->delete($apiUrl,['headers' => $headerParams,'verify' => $sslVerify,'timeout' => 120]);
		}
	
		if(!empty($response))
		{
			if(!empty($response->getStatusCode())) 
			{
				//if content body exist else http code return 
				if(!empty(json_decode($response->getBody(),true)))
				{
					$returnRespone = json_decode($response->getBody(),true);
				}
				else
				{
					$returnRespone['httpCode'] = $response->getStatusCode();
				}
			}
			
		}
	
		return $returnRespone; 

	}

	/*
     * QR code generation
     * 
     */
    public static function generateQRCode($params = array())
    {
		$eventSessionId        = Arr::get($params, 'event_session_id');
		$eventSessionDayId     = Arr::get($params, 'event_session_day_id','');
    
		if(!empty($eventSessionDayId))
		{
			$file = time() . '-' . $eventSessionId .'-'.$eventSessionDayId. '.svg';
		}
		else{
			$file = time() . '-' . $eventSessionId . '.svg';
		}
		
        $path = public_path(config('constants.files.qrCode'));
        $filePath = $path . $file;

        //create File if not exist
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $data = array();
        $data['eventSessionId']     	= $eventSessionId;
		$data['eventSessionDayId']      = $eventSessionDayId;

        $json               = json_encode($data);
        $encryptedMessage   = Crypt::encrypt($json);
        \QrCode::size(300)->generate($encryptedMessage, $filePath);

        return $file;
    }

	public static function convertDateFormat($datetime='')
	{
		$convertedDateTime = '';
		if (!empty($datetime)) 
		{
			$convertedDateTime = date(config('constants.date_time_format'), strtotime($datetime));
		} 

		return $convertedDateTime;
	}


	public static function separateDuration($time=0, $index='')
	{
		$explodedTime = '';

		$explodedArray =  explode(':',$time);

		if(!empty($explodedArray))
		{
			if(!empty($explodedArray[$index]))
			{
				$explodedTime = (int) $explodedArray[$index];
			}
		}

		return $explodedTime;

	} 

	public static  function setInFile($fileName = '', $cronDataArray= array())
    {
		$cronData = json_encode($cronDataArray);
        Storage::disk('local')->put($fileName, $cronData);
        return true;
    }

    public static  function getFromFile($fileName = '')
    {
        $contents = File::get(storage_path('app/'.$fileName));
        return $contents;
    }

	public static function replaceSpecialCharacter($string='')
	{
		return preg_replace('/[^a-zA-Z0-9\s,.-]/', '', $string);
	} 

	//generate alpha numeric code
	public static function generateAlphaNumeric($limit = 0)
	{

		$num = '';
		for ($i = 0; $i < $limit; $i++) {
			$d = rand(1, 30) % 2;
			$num .= $d ? chr(rand(48, 57)) : chr(rand(97, 122));
		}
		return $num;

	}

	static function isFileExtensionForIcon($fileName=''){
		$fileExtensionForIcon = config('constants.file_extension_for_icon');
		$explodedFileName = explode('.', $fileName);
		$fileExtension = end($explodedFileName);
		if(in_array($fileExtension,$fileExtensionForIcon))
        {
			return $fileExtension.'.png';
		}	
		
		return false;
	}

	static function getEndtime($startDateTime='',$duration='')
	{
		$endDateTime ='';
		
		if(!empty($startDateTime) && !empty($duration))
		{
			$hours              = date('H', strtotime($duration));
			$minutes            = date('i', strtotime($duration));
			$endDateTime        = date(config('constants.time_format'), strtotime( $startDateTime." + ".$hours." hours ". $minutes." minutes" ) );
		}
		
		return $endDateTime;
	}

	static function timeIntoMinutes($time='')
	{
		$totalMinutes = 0;
		if(!empty($time))
		{
			// Explode the time string into hours and minutes
			list($hours, $minutes) = explode(':', $time);

			// Convert hours and minutes to total minutes
			$totalMinutes = ($hours * 60) + $minutes;
		}
		

		return $totalMinutes;
	}

	static function getLastDateOfMonth($params=array()) 
	{
		$month  = Arr::get($params, 'month');
        $year   = Arr::get($params, 'year');
		
		$lastDateOfMonth = '';
		if(!empty($month) && !empty($year))
		{
			$lastDay = Carbon::create($year, $month)->endOfMonth();
	
			$lastDateOfMonth = date('j', strtotime($lastDay->toDateString()));
		}
		
		return $lastDateOfMonth;
	}
	
	public static function getLocationDropdown($selectedId='')
	{
		$locations = Location::all();
		$html = "<select class='form-control form-control-sm' name='location' id='location'>
                <option value=''>Choose Location</option>";
		
		foreach ($locations as $location) {
			$selected = '';
			if(isset($selectedId) && ($selectedId == $location->id) )
			{
				$selected = 'selected=selected';
			}
			$html .= "<option value='{$location->id}' {$selected}>{$location->name}</option>";
		}

		$html .= "</select>";
		return $html;
	}

	public static function getFormBuilderLabelByContent($jsonString='')
	{
		$labels = [];
		if(!empty($jsonString))
		{
			// Decode JSON string into an array
			$jsonArray = json_decode($jsonString, true);
			if(!empty($jsonArray))
			{
				foreach ($jsonArray as $item) 
				{
					if (!in_array($item['type'],config('constants.exclude_form_builder_content_type'))) 
					{
						if(!empty(Arr::get($item, 'label')))
						{
							$labels[Arr::get($item, 'name')] = ucfirst(Arr::get($item, 'label'));
						}
						else if(empty(Arr::get($item, 'label')) && Arr::get($item, 'type')=='hidden')
						{
							$labels[Arr::get($item, 'name')] = ucfirst(Arr::get($item, 'name'));
						}
					}
				}
			}	
		}

		return $labels;
	}

	public static function isDateBetween($checkDate, $startDate, $endDate) {
		$checkTimestamp 	= strtotime($checkDate);
		$startTimestamp 	= strtotime($startDate);
		$endTimestamp 		= strtotime($endDate);
	
		return ($checkTimestamp >= $startTimestamp && $checkTimestamp <= $endTimestamp);
	}

	/*
	* EmployeeRoleType =  employee,manager, hod, hr
	* default is employee
	*/
	public static function checkEmployeeRoleType($user=null,$employeeRoleType='')
	{
		if(!empty($user))
		{
			$isManager 		=  Helper::isManager($user);
			$isHrManager 	=  Helper::isHrManager($user);
			$isHod			=  Helper::isHod($user);

			if(!empty($isHod) && $employeeRoleType == config('constants.employee_role_type.hod') ) //hod 1115
			{
				return true;
			}
			else if(!empty($isManager) && $employeeRoleType == config('constants.employee_role_type.manager')) //is manager 4455
			{
				return true;
			}
			else if(!empty($isHrManager) && $employeeRoleType == config('constants.employee_role_type.hr') ) //hr  1673
			{
				return true;
			}
			else
			{
				return false;
			}
			
		}
		else
		{
			return false;
		}
	}

	public static function getEmployeeRoleTypes($user=null,$employeeRoleType='')
	{
		$roles = array();
		if(!empty($user))
		{
			$isManager 		=  Helper::isManager($user);
			$isHrManager 	=  Helper::isHrManager($user);
			$isHod			=  Helper::isHod($user);

			if(!empty($isHod))
			{
				$roles[] = config('constants.employee_role_type.hod');
			}

			if(!empty($isManager))
			{
				$roles[] = config('constants.employee_role_type.manager');
			}

			if(!empty($isHrManager))
			{
				$roles[] = config('constants.employee_role_type.hr');
			}
			
		}
		
		return $roles;
	}


	public static function isHod($user=null)
	{
		$isHod = false;
		if(!empty($user))
		{
			$employeeId = $user->employee_id;
			$hodReportingId = config('constants.hod_reporting_id');

			// Query to check if the employee_id exists in the reporting_manager_id column
			$hod = User::where('reporting_manager_id', $hodReportingId)->where('employee_id', $employeeId)
			->count();

			if ($hod) 
			{
				$isHod = true;
			} 

		}

		return $isHod;
	}


	public static function isManager($user=null)
	{
		$isManager = false;
		if(!empty($user))
		{
			$employeeId = $user->employee_id;

			// Query to check if the employee_id exists in the reporting_manager_id column
			$manager = User::where('reporting_manager_id', $employeeId)
			->count();

			if ($manager) 
			{
				$isManager = true;
			} 
		}

		return $isManager;
	}

	public static function isHrManager($user=null)
	{
		$isHrManager = false;
		if(!empty($user))
		{
			$employeeId = $user->employee_id;

			$hrManager = User::where('department','HR')
			->where('reporting_manager_id', $employeeId)
			->count();

			if($hrManager) 
			{
				$isHrManager = true;
			}
		}
		
		return $isHrManager;
	}

	public static function getDateByFilterValue($filterValue='')
    {
        $dateArray = array();

        $startDate =  date("Y-m-d 00:00:00");
        $endDate = date("Y-m-d 23:59:59");

        if($filterValue == 'day')
        {
            $startDate =  date("Y-m-d 00:00:00");
        }
        else if($filterValue == 'week')
        {
            $startDate =  date("Y-m-d 00:00:00", strtotime('-7 days'));
        }
        else if($filterValue == 'month')
        {
            $startDate =  date("Y-m-d 00:00:00", strtotime('-1 month'));
        }
        else if($filterValue == '3-months')
        {
            $startDate =  date("Y-m-d 00:00:00", strtotime('-3 month'));;
        }

        $dateArray['startDate']    = $startDate;
        $dateArray['endDate']      = $endDate;
        return $dateArray;
    }

	public static function getReviewIdByEmployeeRoleType($params=array())
	{
		$isLineManager      = Arr::get($params,'isLineManager');
        $isHod              = Arr::get($params,'isHod');
        $isHr               = Arr::get($params,'isHr');
		$isSubmitted        = Arr::get($params,'isSubmitted'); // after submission condition

		//If Review Submitted, get the review statuts ID of same condition
		if($isSubmitted)
		{
			$reviewStatusId = config('constants.review_status_id.manager_review_sumitted');
			if($isHod)
			{
				$reviewStatusId = config('constants.review_status_id.hod_review_sumitted');
			}
			else if($isHr)
			{
				$reviewStatusId = config('constants.review_status_id.hr_review_sumitted');
			}
		}
		//If Review Not Submitted, get the review statuts ID of previous condition
		else
		{
			$reviewStatusId = config('constants.review_status_id.employee_review_sumitted');
            if($isHod)
            {
                $reviewStatusId = config('constants.review_status_id.manager_review_sumitted');
            }
            else if($isHr)
            {
                $reviewStatusId = config('constants.review_status_id.hod_review_sumitted');
            }

		}
		
		return $reviewStatusId;
	}

	public static function getGoalStatusIdByEmployeeRoleType($params=array())
	{
        $isHod              = Arr::get($params,'isHod');
        $isHr               = Arr::get($params,'isHr');
		$isSubmitted        = Arr::get($params,'isSubmitted'); // after submission condition

		//If Review Submitted, get the review statuts ID of same condition
		if($isSubmitted)
		{
			$goalStatusId = config('constants.goal_status_id.employee_approved');
			if($isHod)
			{
				$goalStatusId = config('constants.goal_status_id.hod_approved');
			}
			else if($isHr)
			{
				$goalStatusId = config('constants.goal_status_id.hr_approved');
			}
		}
		//If Review Not Submitted, get the review statuts ID of previous condition
		else
		{
			$goalStatusId = config('constants.goal_status_id.employee_approved');
            if($isHod)
            {
                $goalStatusId = config('constants.goal_status_id.employee_approved');
            }
            else if($isHr)
            {
                $goalStatusId = config('constants.goal_status_id.hod_approved');
            }

		}
		
		return $goalStatusId;
	}

	public static function calculateAggregateAppraisalRating($objectives)
	{
		$totalWeightage = array_reduce($objectives, function ($carry, $item) {
			return $carry + (float)$item->weightage;
		}, 0);

		// Aggregate self rating
		$aggregateSelfRating = array_reduce($objectives, function ($carry, $item) use ($totalWeightage) {
			return $carry + ((float)$item->weightage * (float)$item->fyfSelfRating);
		}, 0);
		$aggregateSelfRating = $totalWeightage > 0 ? $aggregateSelfRating / $totalWeightage : 0;

		// Aggregate manager rating
		$aggregateManagerRating = array_reduce($objectives, function ($carry, $item) use ($totalWeightage) {
			return $carry + ((float)$item->weightage * (float)$item->fyfManagerRating);
		}, 0);
		$aggregateManagerRating = $totalWeightage > 0 ? $aggregateManagerRating / $totalWeightage : 0;

		return [
			'totalWeightage' 		 => $totalWeightage,
			'aggregateSelfRating' 	 => $aggregateSelfRating,
			'aggregateManagerRating' => $aggregateManagerRating
		];
	}

	public static function totalWeightedScore($aggregateRatingFunctional, $aggregateRatingBehavioural)
	{
		$totalWeightedScore = (($aggregateRatingFunctional*80)+($aggregateRatingBehavioural*20))/100;
		return $totalWeightedScore;
	}

	public static function performanceGrade($totalWeightedScore)
	{
		if($totalWeightedScore <=40)
        {
            $performanceGrade = 'UNSATISFACTORY';
			$backgroundColor  = '#FF9966';
        }
        elseif($totalWeightedScore <=79)
        {
            $performanceGrade = 'NEEDS IMPROVEMENT';
			$backgroundColor  = '#FFCC66';
        }
        elseif($totalWeightedScore <=100)
        {
            $performanceGrade = 'MEETS EXPECTATIONS';
			$backgroundColor  = '#FFFF66';
        }
        elseif($totalWeightedScore <=125)
        {   
            $performanceGrade = 'EXCEEDS EXPECTATIONS';
			$backgroundColor  = '#99FF99';
        }
        elseif($totalWeightedScore <=150 )
        {   
            $performanceGrade = 'OUTSTANDING';
			$backgroundColor  = '#99CCFF';
        }

		$data = 
		[
			'performanceGrade' 	=> $performanceGrade,
			'backgroundColor' 	=> $backgroundColor
		];

		return $data;
	}


		/**
     * Handle response after user authenticated
     * 
     * @param Auth $user
     * 
     * @return \Illuminate\Http\Response
     */

	public static function authenticated($user=null) 
	{
		$redirectUrl = 'dashboard';
        $queryParam = '';
        $permissionIndexPagesArray = array();

        // check role is admin
        if (Auth::user()->hasRole(config('constants.roles.admin'))) 
        {
            //get all users permission
            if (!empty($user->getAllPermissions())) {
                //check .index and list of .index
                foreach ($user->getAllPermissions() as $row) {
                    if ($row->name != 'logout.perform')
                        $permissionIndexPagesArray[] = $row->name;
                }
            }

            //get list of .index permisson
            if (!empty($permissionIndexPagesArray)) {
                //check if orders exist then url move to orders
                if (in_array('dashboard', $permissionIndexPagesArray)) {
                    $redirectUrl = config('constants.admin_landing_url');
                }
                elseif (reset($permissionIndexPagesArray)) //first .index url
                {
                    $redirectUrl = reset($permissionIndexPagesArray);
                }
            }
        }
        else
        {
            // redirect employee to profile
            $redirectUrl = config('constants.employee_landing_url');
        }

        return redirect(route($redirectUrl) . $queryParam);
	}


	public static function employeeHasAccess()
	{
		$user                   = Auth::user();
		$employeeRoleTypes      = Helper::getEmployeeRoleTypes($user);
		$allowedRoles           = config('constants.employee_role_type');

		// Check if the user has any of the allowed roles
		$hasAccess              = array_intersect($employeeRoleTypes, $allowedRoles);

		/// If a role is selected, filter the access
		$selectedRole = request('role') ?? session('selected_role');
		if ($selectedRole && in_array($selectedRole, $hasAccess)) 
		{
			return Helper::employeeSelectedRole($selectedRole);
		}
		
		return $hasAccess;
	}

	public static function employeeSelectedRole($selectedRole)
	{
		session(['selected_role' => $selectedRole]); // Store role in session
		return [$selectedRole]; // Return only the selected role
	}



}
?>