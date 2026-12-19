@extends('layouts.master')
@section('title', 'Api Setting')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-9">
        <div class="overview-wrap">
        <h4 class="font-weight-normal">Api Settings</h4>
        </div>
    </div>
</div>
<div class="row my-4">
    <div class="col-lg-12">
        <form class="form-horizontal" method="post" action="{{ route('setting.save') }}" autocomplete="off">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                    <div class="card-body p-0">
                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="inputName">Cron Enable:</label>
                            <div class="col-lg-8">
                                <select id="enabled_or_disabled_cron" class="form-control form-control-sm" name="enabled_or_disabled_cron">
                                    @if(!empty($enabledOrDisabledCron) )
                                        @foreach($enabledOrDisabledCron as $key =>$value)
                                            @if(old('_token') && old('enabled_or_disabled_cron') === $key)
                                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option> 
                                            @elseif( old('_token') === null && Arr::get($configurations, 'enabled_or_disabled_cron')==$key && array_key_exists(Arr::get($configurations, 'enabled_or_disabled_cron'), config('constants.enabled_or_disabled_cron')) )
                                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option> 
                                            @else
                                                <option  value="{{trim($key)}}" >{{trim($value)}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="inputName">Environment Type:</label>
                            <div class="col-lg-8">
                                <select id="environment_type_id"  class="form-control form-control-sm" name="api_environment_type">
                                    @if(!empty($apiEnvironmentType) )
                                        @foreach($apiEnvironmentType as $key =>$value)
                                            @if(old('api_environment_type') == $key)
                                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option> 
                                            @elseif(old('_token') == null && !empty(Arr::get($configurations, 'api_environment_type')) && (Arr::get($configurations, 'api_environment_type')== $key)  )
                                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option> 
                                            @else
                                                <option  value="{{trim($key)}}" >{{trim($value)}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="inputName">Dynamics OData Employees Token API Url:</label>
                            <div class="col-lg-8">
                                <input type = 'text'  class="form-control form-control-sm" id="dynamics_odata_employees_token_api_url" name="dynamics_odata_employees_token_api_url" value="{{Arr::get($configurations, 'dynamics_odata_employees_token_api_url')}}">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="inputName">Dynamics OData Employees Sandbox Api Url:</label>
                            <div class="col-lg-8">
                                <input type = 'text' class="form-control form-control-sm" id="dynamics_odata_employees_sandbox_api_url" name="dynamics_odata_employees_sandbox_api_url" value="{{Arr::get($configurations, 'dynamics_odata_employees_sandbox_api_url')}}">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="inputName">Dynamics OData Employees Production Api Url:</label>
                            <div class="col-lg-8">
                                <input type = 'text'  class="form-control form-control-sm" id="dynamics_odata_employees_production_api_url" name="dynamics_odata_employees_production_api_url" value="{{Arr::get($configurations, 'dynamics_odata_employees_production_api_url')}}">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="inputName">Dynamics OData Employees Api Query Limit:</label>
                            <div class="col-lg-8">
                                <input type = 'text'  class="form-control form-control-sm" id="dynamics_odata_employees_api_query_limit" name="dynamics_odata_employees_api_query_limit" value="{{Arr::get($configurations, 'dynamics_odata_employees_api_query_limit')}}">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="inputName">Dynamics OData Employees API Cron Interval:</label>
                            <div class="col-lg-8">
                                <input type = 'text'  class="form-control  form-control-sm" id="dynamics_odata_employees_api_cron_interval" name="dynamics_odata_employees_api_cron_interval" value="{{Arr::get($configurations, 'dynamics_odata_employees_api_cron_interval')}}">
                                <small>Please enter values like * * * * * </small>
                            </div>
                            <div class="col-lg-12">
                            
                                <pre>
                                    * * * * *
                                    | | | | |
                                    | | | | +---- Day of the Week   (range: 1-7, 1 standing for Monday)
                                    | | | +------ Month of the Year (range: 1-12)
                                    | | +-------- Day of the Month  (range: 1-31)
                                    | +---------- Hour              (range: 0-23)
                                    +------------ Minute            (range: 0-59)
                                    Example: 0 0 * * * Daily at midnight
                                </pre>
                            </div>
                        </div>

                        <div class="form-group text-right">
                                <input class="btn btn-secondary btn-sm" type="submit" name="submit" value="Save Changes" />
                        </div>

                    </div>
        </form>
    </div>
</div>
@endsection