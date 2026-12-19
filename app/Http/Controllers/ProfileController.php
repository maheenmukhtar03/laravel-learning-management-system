<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserProfileImageRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Participant;
use App\Helpers\Helper;



class ProfileController extends Controller
{
    /**
     * Display the user's profile page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = auth()->user(); // Get the currently authenticated user

        $userId = $user->id; // Assuming you want to use the user's ID

        // Calculate the participant event count
        $participantEventCount = Participant::where('user_id', $userId)->count();

        // Employees enrolled events details

    $participantEvents = Participant::select('participants.user_id', 'participants.event_session_id', 'event_sessions.id', 'event_sessions.event_id','event_sessions.start_date_time','event_sessions.duration', 'events.title')
            ->join('event_sessions', 'participants.event_session_id', '=', 'event_sessions.id')
            ->join('events', 'event_sessions.event_id', '=', 'events.id')
            ->where('participants.user_id', $userId)
            ->get();
            
        // Pass the user and participant event count to the view
        return view('profile.index', compact('user', 'participantEventCount','participantEvents'));
    }



        /**
     * profile image upload
     *
     * @param UserProfileImageRequest $request
     *
     * @return \Illuminate\Http\Response
     */
    public function profileImageUpload(UserProfileImageRequest $request){

        try
		{
            $validateValues = $request->validated();

            if (!empty($validateValues))
            {
                $userId = Auth::user()->id;
                $uploadFolderPath = config('constants.files.profile');
                $filePath = public_path($uploadFolderPath);
                $image = $request->file('profile_image');

                $newName = rand().'-'.$userId. '.' . $image->getClientOriginalExtension();
                $image->move(public_path($uploadFolderPath), $newName);

                $fieldName='image';
                $this->updateImage($filePath,$fieldName,$newName);

                return asset($uploadFolderPath.$newName); 
                
            }
        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }	
    }   

    /**
     * profileImageRemove
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */

    public function profileImageRemove(Request $request){
        
        try
		{
            $newName = '';
            $uploadFolderPath = config('constants.files.profile');
            $filePath = public_path($uploadFolderPath);
            $fieldName='image';
            $updated = $this->updateImage($filePath,$fieldName,$newName);
            if($updated){
                return true;
            }else{
                return response()->json(['errors' => "Unable to remove Profile image. Please try again!"]);
            }
        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }	
        
    }

    /**
     * Image update 
     *
     * @param filePath $fieldName $fieldValue
     *
     * @return \Illuminate\Http\Response
     */
    public function updateImage($filePath='', $fieldName='',$fieldValue=''){
        try{
            #remove old image
            $userId = Auth::user()->id;
            $userData = User::where('id', $userId)->first();
            $image = Arr::get($userData, $fieldName);
            $fileNameWithPath = $filePath.'/'.$image;
            Helper::removeFile($fileNameWithPath);
            #update new file name
            $updated = $userData->update([$fieldName=>$fieldValue]);
            return $updated;

        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }	
    }
}