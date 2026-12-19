<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Imports\DataImport;
use App\Models\Department;
use App\Models\BusinessUnit;
use Illuminate\Support\Arr;
use Maatwebsite\Excel\Facades\Excel;

class UsersController extends Controller
{
    /**
     * Display all users
     * 
     * @return \Illuminate\Http\Response
     */

     public function index(Request $request)
{
    $search = $request->input('search');
    $users = User::searchUsers($search, config('constants.per_page'));
    $users->appends(['search' => $search]);

    return view('users.index', compact('users'));
   
}
    

    /**
     * Show form for creating user
     * 
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles                      = Role::latest()->get();
        $data['roles']              = $roles;
        
        return view('users.create')->with($data);
    }

    /**
     * Store a newly created user
     * 
     * @param User $user
     * @param StoreUserRequest $request
     * 
     * @return \Illuminate\Http\Response
     */
    public function store(User $user, StoreUserRequest $request)
    {
        //For demo purposes only. When creating user or inviting a user
        // you should create a generated random password and email it to the user

        $postUserData = $request->validated();
        
        unset($postUserData['confirm_password']);
        
        $joiningDate        = null;
        $confirmationDate   = null;
        $lastWorkingDate    = null; 
        $birthDate          = null;

        if(!empty(Arr::get($postUserData,'joining_date')))
        {
            $joiningDate        = date('Y-m-d H:i:s', strtotime(Arr::get($postUserData,'joining_date')));
        }

        if(!empty(Arr::get($postUserData,'confirmation_date')))
        {
            $confirmationDate   = date('Y-m-d H:i:s', strtotime(Arr::get($postUserData,'confirmation_date')));
        }

        if(!empty(Arr::get($postUserData,'last_working_date')))
        {
            $lastWorkingDate    = date('Y-m-d H:i:s', strtotime(Arr::get($postUserData,'last_working_date')));
        }

        if(!empty(Arr::get($postUserData,'birth_date')))
        {
            $birthDate    = date('Y-m-d H:i:s', strtotime(Arr::get($postUserData,'birth_date')));
        }
        
        $postUserData['joining_date']       = $joiningDate;
        $postUserData['confirmation_date']  = $confirmationDate;
        $postUserData['last_working_date']  = $lastWorkingDate;
        $postUserData['birth_date']         = $birthDate;
   
         
        $savedUser = $user->create($postUserData);
        $savedUser->assignRole(Arr::get($postUserData,'role'));

        return redirect()->route('users.index')
            ->withSuccess(__('User created successfully.'));
    }

    /**
     * Show user data
     * 
     * @param User $user
     * 
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }
    /**
     * Edit user data
     * 
     * @param User $user
     * 
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {

        return view('users.edit', [
            'user'          => $user,
            'userRole'      => $user->roles->pluck('id')->toArray(),
            'roles'         => Role::latest()->get(),
        ]);
    }

    /**
     * Update user data
     * 
     * @param User $user
     * @param UpdateUserRequest $request
     * 
     * @return \Illuminate\Http\Response
     */
  

    public function update(User $user, UpdateUserRequest $request)
    {
        $postUserData = $request->validated();

        $password = Arr::get($postUserData,'password');
        // Check for and remove password if it's empty
        if (empty($password) && is_null($password)) {
            unset($postUserData['password']);
        }

        // Remove confirm password
        unset($postUserData['confirm_password']);     

        $joiningDate        = null;
        $confirmationDate   = null;
        $lastWorkingDate    = null; 
        $birthDate          = null;

        if(!empty(Arr::get($postUserData,'joining_date')))
        {
            $joiningDate        = date('Y-m-d H:i:s', strtotime(Arr::get($postUserData,'joining_date')));
        }

        if(!empty(Arr::get($postUserData,'confirmation_date')))
        {
            $confirmationDate   = date('Y-m-d H:i:s', strtotime(Arr::get($postUserData,'confirmation_date')));
        }

        if(!empty(Arr::get($postUserData,'last_working_date')))
        {
            $lastWorkingDate    = date('Y-m-d H:i:s', strtotime(Arr::get($postUserData,'last_working_date')));
        }

        if(!empty(Arr::get($postUserData,'birth_date')))
        {
            $birthDate    = date('Y-m-d H:i:s', strtotime(Arr::get($postUserData,'birth_date')));
        }
        
        $postUserData['joining_date']       = $joiningDate;
        $postUserData['confirmation_date']  = $confirmationDate;
        $postUserData['last_working_date']  = $lastWorkingDate;
        $postUserData['birth_date']         = $birthDate;
        
        $user->update($postUserData);        
        $user->syncRoles($request->get('role'));

        

        return redirect()->route('users.index')
            ->withSuccess(__('User updated successfully.'));
    }


    /**
     * Delete user data
     * 
     * @param User $user
     * 
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->withSuccess(__('User deleted successfully.'));
    }


    public function searchUsers(Request $request)
    {
        $particpants = [];
        if ($request->has('q')) 
        {
            $search = $request->q;
            // $departmentCode = $request->department;
            $from = $request->from;
            $to = $request->to;


            $outerQuery   = User::select('id', 'name', 'email', 'employee_id','position','department')
            ->where('last_working_date', '=', NULL);

            
            if(!empty($from) &&  !empty($to))
            {
                $outerQuery->whereDate('joining_date', '>=', $from)->whereDate('joining_date', '<=', $to);
            }


            // if(!empty($departmentCode))
            // {
            //     $outerQuery->where('department', $departmentCode);  
            // }

            $outerQuery->where(function($query) use ($search) 
            {
                $query->where('name', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%")
                    ->orWhere('employee_id', 'LIKE', "%$search%");
            });  
            

            $particpants = $outerQuery->get();

        }


        return response()->json($particpants);
    }

    public function importForm()
    {
        return view('users.import');
    }
    
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        // Handle file upload and import
        $file = $request->file('file');
        Excel::import(new DataImport, $file);
        
        return response()->json(['success' => true, 'message' => "Data imported successfully."]);
    }

    public function searchTeam(Request $request, $managerId)
    {
        $particpants = [];
        if ($request->has('q')) 
        {
            $search = $request->q;
            // $departmentCode = $request->department;
            $from = $request->from;
            $to = $request->to;


            $outerQuery   = User::select('id', 'name', 'email', 'employee_id','position','department')
            ->where('last_working_date', '=', NULL)
            ->where('reporting_manager_id','=',$managerId);

            
            if(!empty($from) &&  !empty($to))
            {
                $outerQuery->whereDate('joining_date', '>=', $from)->whereDate('joining_date', '<=', $to);
            }


            // if(!empty($departmentCode))
            // {
            //     $outerQuery->where('department', $departmentCode);  
            // }

            $outerQuery->where(function($query) use ($search) 
            {
                $query->where('name', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%")
                    ->orWhere('employee_id', 'LIKE', "%$search%");
            });  
            

            $particpants = $outerQuery->get();

        }


        return response()->json($particpants);
    }
}
