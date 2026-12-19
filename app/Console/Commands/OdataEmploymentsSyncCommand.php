<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Traits\Configuration\ConfigurationTrait;
use App\Helpers\Helper;
use Illuminate\Support\Arr;
use GuzzleHttp\Client as GClient;
use App\Models\User; 
use App\Models\UserDetail; 
use App\Models\BusinessUnit; 
use App\Models\Department; 
use Carbon\Carbon;

class OdataEmploymentsSyncCommand extends Command
{
    use ConfigurationTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employments:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    protected $cronDataFile = 'odataEmploymentsSync.json';
    /**
     * Execute the console command.
     */
    public function handle()
    {
        try
        {
            #cache clear
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');

              //configuration filters
              $filters            = [
                'enabled_or_disabled_cron',
                'api_environment_type',
                'dynamics_odata_employees_token_api_url',
                'dynamics_odata_employees_sandbox_api_url',
                'dynamics_odata_employees_production_api_url',
                'dynamics_odata_employees_api_query_limit'
            ];

            //get configurations
            $configurations     = $this->getConfigurations($filters);

            $cronIsEnabled      = Arr::get($configurations, 'enabled_or_disabled_cron');
            if($cronIsEnabled)
            {
                //generate token
                //api call for employees sync from dynamic

                $this->odataEmploymentsSync($configurations);
            }
            else
            {
                \Log::error("Cron Disabled");
                return false;
            }
        }    
        catch(\Exception $e) 
        {
            \Log::error("OdataEmploymentsSyncCommand -> handle =>".$e->getMessage());
            return false;
        }
    }


      //Sync Employees
      public function odataEmploymentsSync($configurations= array())
      {
          
        try
        {
            $skip =0;
            $fileTotalCount     = 0;
            $fileCompletedCount = 0;
            $rowCounter         = 1;

            $userSelectParams = array();
            $whereCondition   = array();

            //Api Environment Type 
            $envType = Arr::get($configurations, 'api_environment_type');
            $oDataApiUrl = Arr::get($configurations, 'dynamics_odata_employees_'.$envType.'_api_url');

            //ApiToken
            $dynamicsOdataEmployeesApiToken = Helper::getAXAuthToken($configurations);
            if(!empty($dynamicsOdataEmployeesApiToken))
            {

                $userObject                         = new User;

                $whereCondition['last_working_date']    = NULL;
                $userDataCount                      = $userObject->getUserCountByParams($whereCondition);

                $numberofRecordsPerPage             = Arr::get($configurations, 'dynamics_odata_employees_api_query_limit',0);
            
                #make paggination
                $numberOfPages = ceil($userDataCount/$numberofRecordsPerPage);

                //get data from file
                $fileContent = Helper::getFromFile($this->cronDataFile);
                if(!empty($fileContent))
                {
                    $fileContentArray = json_decode($fileContent,true);
                    
                    $fileTotalCount = (int) Arr::get($fileContentArray, 'total');
                    $fileCompletedCount = (int) Arr::get($fileContentArray, 'completed');

                    if(!empty($fileCompletedCount))
                    {
                        $skip           = $fileCompletedCount;
                        $rowCounter     = $fileCompletedCount;

                        $numberOfPages = ceil(($fileTotalCount - $fileCompletedCount)/$numberofRecordsPerPage);

                    }
                    
                }

                $params 						= array(); 	
                $params['apiUrl']     			= $oDataApiUrl.config('constants.dynamics_odata_apis.employments');
            
                $params['headerParams']     	= ['Content-Type' => 'application/json', 'Authorization' => 'Bearer '.$dynamicsOdataEmployeesApiToken];
                $params['httpMethod']     		= config('constants.http_methods.get');
                $params['apiType']     			= config('constants.content_type.json');
                
                for($curPage=1; $curPage<=$numberOfPages; $curPage++)
                {
                    
                    $userSelectParams['limit']          = $numberofRecordsPerPage;
                    $userSelectParams['offset']         = $skip;
                    $usersData                          = $userObject->getUserByParams($whereCondition,$userSelectParams);

                    if(!empty($usersData))
                    {
                        foreach($usersData as $userData)
                        {
                            try
                            {
                            
                                $employeeId                 = Arr::get($userData,'employee_id');
                                $params['employee_id']           = $employeeId;
                                $params['user_id']               = Arr::get($userData,'id');

                                if(!empty($employeeId))
                                {
                                    
                                    $this->updateEmploymentsApiData($params);

                                    //insert into file
                                    $fileData['completed']  = $rowCounter;
                                    $fileData['total']      = $userDataCount;
                                    Helper::setInFile($this->cronDataFile,$fileData);
                                    $rowCounter++;
                                }
                                else
                                {
                                    continue;
                                    $rowCounter++;
                                }
                                
                               
                            }
                            catch(\Exception $e) 
                            {
                                \Log::error("odataEmploymentsSync -> updateEmploymentsApiData =>".$e->getMessage());
                                continue;
                            }
                            
                        }
                    }
             

                    $skip = $curPage*$numberofRecordsPerPage;
                } 
                
                //once completed then all 0
                $fileData['completed']  = 0;
                $fileData['total']      = 0;
                Helper::setInFile($this->cronDataFile,$fileData);
                
            }
            else
            {
                \Log::error("OdataEmploymentsSyncCommand -> odataEmploymentsSync => unable to get dynamics Odata Employees Api Token");
                return false;
            }



        }
        catch(\Exception $e) 
        {
            \Log::error("OdataEmploymentsSyncCommand -> odataEmploymentsSync =>".$e->getMessage());
            return false;
        }
    }
   
    public function updateEmploymentsApiData($params=array())
    {
        $employeeId    = Arr::get($params,'employee_id');
        $userId             = Arr::get($params,'user_id');
      
        $filterValue = "EmployeeId eq '".$employeeId."'";
        
        $params['input']     			= array('$filter'=>$filterValue);

            #call api
        $dynamicsOdataEmploymentsApiResponseDecode = Helper::sendRequestToGateway($params);

        $employmentsData = Arr::get($dynamicsOdataEmploymentsApiResponseDecode,'value');

        if(!empty($employmentsData))
        {
            $businessUnitId     = $departmentCode   = 0;
 
            $userObject                     = new User;
            $userDetailObject               = new UserDetail;
            
            $employmentsData        = $employmentsData[0];

            $employmentEndDate      = Arr::get($employmentsData,'EmploymentEndDate');

            $workerStatus           = $this->getWorkerStatusViaDate($employmentEndDate);
            
            $dimensionDisplayValue  = Arr::get($employmentsData,'DimensionDisplayValue');

            if(!empty($dimensionDisplayValue))
            {
                $explodedDimensionDisplayValue = explode("-",$dimensionDisplayValue);
                
                //Business id
                if(!empty($explodedDimensionDisplayValue[0]))
                {
                    $businessUnitId  = $explodedDimensionDisplayValue[0];
                }

                //department code
                if(!empty($explodedDimensionDisplayValue[2]))
                {
                    $departmentCode = $explodedDimensionDisplayValue[2];
                }
            }

            $userParams                         = array();
            $userParams['employee_id']          = $employeeId;
            $userParams['business_unit_id']     = $businessUnitId;
            $userParams['department_code']      = $departmentCode;
            $userParams['last_working_date']        = $workerStatus;

            //update user table
            $userObject->updateEmploymentsApiDataForUser($userParams);
            
            //update users detail table 
            $userDetailParams                              = array();
            $userDetailParams['user_id']                   = $userId;
            $userDetailParams['dimension_display_value']   = $dimensionDisplayValue;
            
            $userDetailObject->updateEmploymentsApiDataForUserDetail($userDetailParams);
            
        }
        else
        {
            return false;
        }

        return true;
    }

    public function getWorkerStatusViaDate($employmentEndDate='')
    {  
        // Get the current date and time
        $currentDateTime = Carbon::now();

        // Create a Carbon instance for the target date
        $targetDate = Carbon::parse($employmentEndDate);

        $workerStatus = config('constants.worker_status.employed');
        
        if ($currentDateTime >= $targetDate) 
        {
            $workerStatus =config('constants.worker_status.terminated');
        }

       return $workerStatus;

    }
}
