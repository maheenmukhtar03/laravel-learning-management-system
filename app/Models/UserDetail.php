<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use App\Helpers\Helper;

class UserDetail extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'users_detail';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'dimension_display_value',
        'ethnic_origin_id',
        'birth_date',
        'address_state',
        'address_city',
        'address_street',
        'is_fulltime_student',
        'marital_status',
        'address_country_region_iso_code',
        'education',
        'address_country_region_id',
        'summary_valid_from',
        'office_location',
        'idsebs_code',
        'ids_bar_code_number_seq',
        'primary_contact_phone'
    ];


    function updateOrCreateUserDetail($userId=0,$row=array())
    {
        UserDetail::updateOrCreate(['user_id' => $userId], [ 

            'ethnic_origin_id'                  => Arr::get($row,'EthnicOriginId'),
            'birth_date'                        => date('Y-m-d H:i:s', strtotime(Arr::get($row,'BirthDate'))), 
            'address_state'                     => Arr::get($row,'AddressState'),
            'address_city'                      => Arr::get($row,'AddressCity'),
            'address_street'                    => Helper::replaceSpecialCharacter(Arr::get($row,'AddressStreet')),
            'is_fulltime_student'               => Arr::get($row,'IsFulltimeStudent'),
            'marital_status'                    => Arr::get($row,'MaritalStatus'),
            'address_country_region_iso_code'   => Arr::get($row,'AddressCountryRegionISOCode'),
            'education'                         => Arr::get($row,'Education'),
            'address_country_region_id'         => Arr::get($row,'AddressCountryRegionId'),
            'summary_valid_from'                => Arr::get($row,'SummaryValidFrom'),
            'office_location'                   => Arr::get($row,'OfficeLocation'),
            //'worker_type'                       => Arr::get($row,'WorkerType'),
            'idsebs_code'                       => Arr::get($row,'IDSEBSCode'),
            'ids_bar_code_number_seq'           => Arr::get($row,'IDSBarCodeNumberSeq')
        ]);

        return true;
    }   

    function updateEmploymentsApiDataForUserDetail($params = array())
    {
        $userId                  = Arr::get($params,'user_id');
        $dimensionDisplayValue   = Arr::get($params,'dimension_display_value');

        UserDetail::where(['user_id' =>$userId])->update(['dimension_display_value' => $dimensionDisplayValue]);
        return true;
    }
}
