<?php

namespace App\Http\Traits\Zoom;

use App\Helpers\Helper;
use GuzzleHttp\Client as GClient;
use Illuminate\Support\Arr;

trait ZoomTrait
{
    protected $apiType;
    protected $baseUrl;
    protected $apiVersion;

    public function __construct()
    {
        $this->apiType              = config('constants.content_type.json');
        $this->baseUrl              = config('services.zoom.base_url'); //https://api.zoom.us/
        $this->apiVersion           = config('services.zoom.api_version');
    }

    #Zoom create meeting
    public function createMeeting($input = array())
    {
        try {

            $params                         = array();
            $params['apiType']              = $this->apiType;
            $params['input']                = $input;
            $params['apiUrl']               = $this->baseUrl .$this->apiVersion . '/users/me/meetings';
            $params['httpMethod']           = config('constants.http_methods.post');
            $params['headerParams']         = $this->getHeaderParams();

            #call api
            $zoomApiResponse                = Helper::sendRequestToGateway($params);
            return $zoomApiResponse;
        } catch (\Exception $e) {
            \Log::error("ZoomTrait -> createMeeting =>" . $e->getMessage());
            return false;
        }
    }


    #Zoom update meeting 
    public function updateMeeting($input = array(), $meetingId = 0)
    {
        try {

            $params                         = array();
            $params['apiType']              = $this->apiType;
            $params['input']                = $input;
            $params['apiUrl']               = $this->baseUrl .$this->apiVersion .'/meetings/' . $meetingId;
            $params['httpMethod']           = config('constants.http_methods.patch');
            $params['headerParams']         = $this->getHeaderParams();

            #call api
            $zoomApiResponse                = Helper::sendRequestToGateway($params);
            return $zoomApiResponse;
        } catch (\Exception $e) {
            \Log::error("ZoomTrait -> updateMeeting =>" . $e->getMessage());
            
            $httpCode = array();
            if(!empty($e->getCode()))
                $httpCode['httpCode'] = $e->getCode();

            return $httpCode;
        }
    }


    #Zoom delete meeting 
    public function deleteMeeting($meetingId = 0)
    {
        try {
            $params                           = array();
            $params['apiUrl']                 = $this->baseUrl .$this->apiVersion .'/meetings/' . $meetingId;
            $params['httpMethod']             = config('constants.http_methods.delete');
            $params['headerParams']           = $this->getHeaderParams();

            #call api
            $zoomApiResponse                  = Helper::sendRequestToGateway($params);
            return $zoomApiResponse;
        } catch (\Exception $e) {
            \Log::error("ZoomTrait -> deleteMeeting =>" . $e->getMessage());
            $httpCode = array();
            if(!empty($e->getCode()))
                $httpCode['httpCode'] = $e->getCode();

            return $httpCode;
        }
    }

    #Zoom access token
	public function getZoomAccessToken()
	{
        try 
        {
            $clientId         = config('services.zoom.client_id');
            $clientSecret     = config('services.zoom.client_secret');
            $accountId        = config('services.zoom.account_id');
            
            $client = new GClient([
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode($clientId . ':' . $clientSecret),
                    'Host' => 'zoom.us',
                ],
            ]);

            $response = $client->request('POST', $this->baseUrl."oauth/token", [
                'form_params' => [
                    'grant_type' => 'account_credentials',
                    'account_id' => $accountId
                ],
            ]);

            $responseBody = json_decode($response->getBody(), true);
            return $responseBody['access_token'];

        } catch (\Exception $e) {
            \Log::error("ZoomTrait -> getZoomAccessToken =>" . $e->getMessage());
            return false;
        }
	}

    #Zoom Api Header Params
    public function getHeaderParams()
    {   
        try 
        {
            $accessToken           = $this->getZoomAccessToken();
            $headerParams          = ['Content-Type' => 'application/json', 'Authorization' => 'Bearer ' . $accessToken];
            return $headerParams;

        } catch (\Exception $e) {
            \Log::error("ZoomTrait -> getHeaderParams =>" . $e->getMessage());
            return false;
        }
    }   

}
