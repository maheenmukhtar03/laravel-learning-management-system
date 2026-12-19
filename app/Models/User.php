<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use App\Models\UserDetail;



class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'image',
        'employee_id',
        'password',
        'name',
        'father_name',
        'joining_date',
        'confirmation_date',
        'last_working_date',
        'employment_type',
        'position',
        'job',
        'job_type',
        'grade',
        'region',
        'business_unit',
        'department',
        'location',
        'unit',
        'city',
        'office_location',
        'reporting_manager_id',
        'reporting_manager_name',
        'birth_date',
        'gender',
        'marital_status',
        'religion',
        'cnic',
        'education',
        'email',
        'phone',
        'address',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Always encrypt password when it is updated.
     *
     * @param $value
     * @return string
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    public function participant()
    {
        return $this->hasMany(Participant::class);
        // return $this->belongsTo(Participant::class, 'user_id', 'id');
    }

    // Assuming that 'business_unit_id' is the foreign key in the 'users' table
    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class, 'business_unit_id');
    }

    // Assuming that 'department_code' is the foreign key in the 'users' table
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_code', 'code');
    }

    function getUserCount()
    {
        return Role::findByName(config('constants.roles.employee'))->users->count();
    }

    function getAdminCount()
    {
        return Role::findByName(config('constants.roles.admin'))->users->count();
    }

    function updateOrCreateUser($role, $row = array())
    {
        $userId = 0;
        $employeeId = Arr::get($row, 'EmployeeId');


        $email = '';
        if(!empty(Arr::get($row, 'PrimaryContactEmail')))
        {
            $email = Arr::get($row, 'PrimaryContactEmail');
        }
        else{
            $email = Arr::get($row, 'IdentityEmail');
        }
        
        $userRecord = User::updateOrCreate(['employee_id' => $employeeId], [
            'employee_id' => $employeeId,
            'worker_status' => Arr::get($row, 'WorkerStatus'),
            'worker_type'  => Arr::get($row,'WorkerType'),
            'is_disabled' => Arr::get($row, 'IsDisabled'),
            'original_hire_date_time'=>date('Y-m-d H:i:s', strtotime(Arr::get($row, 'OriginalHireDateTime'))),
            'name' => Arr::get($row, 'Name'),
            'username' => Arr::get($row, 'User'),
            'email' => $email,
            'password' => $employeeId,
            // password is code
            'first_name' => Arr::get($row, 'FirstName'),
            'middle_name' => Arr::get($row, 'MiddleName'),
            'last_name' => Arr::get($row, 'LastName'),
            'name_alias' => Arr::get($row, 'NameAlias'),
            'title_id' => Arr::get($row, 'TitleId'),
            'known_as' => Arr::get($row, 'KnownAs'),
            'gender' => Arr::get($row, 'Gender'),
            'person_details_valid_to' => date('Y-m-d H:i:s', strtotime(Arr::get($row, 'PersonDetailsValidTo'))),
            'primary_contact_phone' => Arr::get($row, 'PrimaryContactPhone'),
        ]);

        //assign Role

        if (!empty($userRecord)) {
            $userRecord->assignRole([$role->id]);
            $userId = $userRecord->id;
        }

        return $userId;
    }

    function updateEmploymentsApiDataForUser($params = array())
    {
        $employeeId    = Arr::get($params, 'employee_id');
        $businessUnitId     = Arr::get($params, 'business_unit_id');
        $departmentCode     = Arr::get($params, 'department_code');
        $workerStatus       = Arr::get($params, 'worker_status');
        //update user table
        User::where(['employee_id' => $employeeId])->update(['worker_status'=>$workerStatus, 'business_unit_id' => $businessUnitId, 'department_code' => $departmentCode]);
        return true;
    }

    public function getUserByParams($whereCondition = array(), $params = array())
    {
        $offset = Arr::get($params, 'offset');
        $limit = Arr::get($params, 'limit');


        return User::where($whereCondition)->offset($offset)->limit($limit)->get()->toArray();
    }


    public function getUserCountByParams($params = array())
    {
        return User::where($params)->count();
    }

    public function userDetail()
    {
        return $this->hasOne(UserDetail::class);
    }

    public static function searchUsers($search, $perPage = 0)
    {
        return User::when($search, function ($query) use ($search) {
            $query->where('employee_id', 'like', '%' . $search . '%')
                ->orWhere('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%');
        })->orderBy('id', 'DESC')->paginate($perPage);
    }
    

}