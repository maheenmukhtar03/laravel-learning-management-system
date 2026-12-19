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
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


//?filter=WorkerStatus%20eq%201
class OdataWorkersSyncCommand extends Command
{
    use ConfigurationTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'workers:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $cronDataFile = 'odataWorkerSync.json';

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

                $this->odataWorkersSync($configurations);
            }
            else
            {
                \Log::error("Cron Disabled");
                return false;
            }
        }    
        catch(\Exception $e) 
        {
            \Log::error("OdataWorkersSyncCommand -> handle =>".$e->getMessage());
            return false;
        }
        
    }

    //Sync Employees
    public function odataWorkersSync($configurations= array())
    {
        try
        { 
            //Api Environment Type 
            $envType = Arr::get($configurations, 'api_environment_type');
            $oDataApiUrl = Arr::get($configurations, 'dynamics_odata_employees_'.$envType.'_api_url');

            //ApiToken
            $dynamicsOdataEmployeesApiToken = Helper::getAXAuthToken($configurations);
            if(!empty($dynamicsOdataEmployeesApiToken))
            {

                $userObject                     = new User;
                $userDetailObject               = new UserDetail;

                $params 						= array(); 	
                //filter for employed
                $workerStatusEmployed           =  config('constants.worker_status.employed');
                $employedFilter                 = '?$filter=WorkerStatus%20eq%20Microsoft.Dynamics.DataEntities.HcmWorkerStatus%27'.$workerStatusEmployed.'%27';
                $params['apiUrl']     			= $oDataApiUrl.config('constants.dynamics_odata_apis.workers').$employedFilter;
            
                $params['headerParams']     	= ['Content-Type' => 'application/json', 'Authorization' => 'Bearer '.$dynamicsOdataEmployeesApiToken];
                $params['httpMethod']     		= config('constants.http_methods.get');
                $params['apiType']     			= config('constants.content_type.json');

                $totalCount                     = $this->odataWorkersSyncCount($params);
                
                $numberofRecordsPerPage         = Arr::get($configurations, 'dynamics_odata_employees_api_query_limit',0);
            
                #make paggination
                $numberOfPages = ceil($totalCount/$numberofRecordsPerPage);
 
                $fileTotalCount     = 0;
                $fileCompletedCount = 0;
                $skip               = 0;
                $rowCounter         = 1;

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

                //get employee role data
                $role = Role::where(['name' => 'employee'])->first();
                
                for($curPage=1; $curPage<=$numberOfPages; $curPage++)
                {
                        
                        $params['input']     			= array('$top'=>$numberofRecordsPerPage,'$skip'=>$skip);
                        
                        #call api
                        $dynamicsOdataWorkerApiResponseDecode = Helper::sendRequestToGateway($params);

                        $workerData = Arr::get($dynamicsOdataWorkerApiResponseDecode,'value');

                        //employee data
                        if(!empty($workerData))
                        {
                            
                            foreach($workerData as $row)
                            {
                               
                                $employeeId                = Arr::get($row,'EmployeeId');
                                
                                if(!empty($employeeId) && $employeeId != 'None')
                                {
                                
                                    $userId = $userObject->updateOrCreateUser($role,$row);
                                    $userDetailObject->updateOrCreateUserDetail($userId,$row);

                                    //insert into file
                                    $fileData['completed']  = $rowCounter;
                                    $fileData['total']      = $totalCount;
                                    Helper::setInFile($this->cronDataFile,$fileData);
                                    $rowCounter++;
                            
                                }
                                else
                                {
                                    $rowCounter++;
                                    \Log::error("OdataWorkersSyncCommand -> odataWorkersSync => unable to find Employee Id [EmployeeId]=>".$employeeId);
                                    continue;
                                }
                            }
                        }
                        else
                        {
                            $rowCounter++;
                            \Log::error("OdataWorkersSyncCommand -> odataWorkersSync => unable to find employee data");
                            continue;
                        }

                        $skip = $curPage*$numberofRecordsPerPage;
                        
                }   
                
                //once completed then all 0
                $fileData['completed']  = 0;
                $fileData['total']      = 0;
                Helper::setInFile($this->cronDataFile,$fileData);

                //call employments sync cron once work cron end.
                \Artisan::call('employments:sync');

            
            }else{
                \Log::error("OdataWorkersSyncCommand -> odataWorkersSync => unable to get dynamics Odata Employees Api Token");
                return false;
            }
            

        }
        catch(\Exception $e) 
        {
            \Log::error("OdataWorkersSyncCommand -> odataWorkersSync =>".$e->getMessage());
            return false;
        }
    }

    public function odataWorkersSyncCount($params= array())
    {
        $totalCount = 0;
        
        //for count top & skip both =0
        $params['input']     			= array('$top'=>0,'$skip'=>0,'$count'=>'true');
       
        #call api
        $dynamicsOdataEmployeeApiResponseDecode = Helper::sendRequestToGateway($params);
        
        if(!empty($dynamicsOdataEmployeeApiResponseDecode))
        {
            $totalCount = Arr::get($dynamicsOdataEmployeeApiResponseDecode,'@odata.count',0);
        }
        
        return $totalCount;
    }

}