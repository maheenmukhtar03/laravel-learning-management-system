<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Participant;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class OutlookAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the URL contains a valid token (e.g., using a regex pattern)
                  
        $errorMessage = '';
        //check user is not logged in 
        if (auth()->guest()) 
        {
          
            //Get token form url else from cache
            if(!empty($request->segment(2)))
            {
                $customToken        = $request->segment(2);
            }
            else
            {
                $customToken   = Cache::get('outlook_token');
            }

            $route = $this->redirectRoute();
            if(!empty($customToken))
            {
                //validate a token
                $participantObject = new Participant;
                $isValidateToken = $participantObject->participantTokenValidate($customToken);

                if($isValidateToken)
                {
                    //set in a cache
                    \Cache::put('outlook_token' , $customToken, now()->addYears(100)); // This sets the expiration time to 100 years in the future
                }
                else
                {
                    return redirect(route($route))->withErrors(['error' => "Invalid URL. Please contact the administrator for assistance."]);
                }
            }
            else
            {
                return redirect(route($route))->withErrors(['error' => "Invalid URL or you do not have permission"]);
            }

           
        }
        else
        {
           
           
            $permissions = ['sync.outlook.calendar', 'callback', 'outlook.calendar.creating.event'];
            $user = Auth::user();

            $hasPermission = false;

            foreach ($permissions as $permission) {
                if ($user->hasPermissionTo($permission)) {
                    $hasPermission = true;
                    break; // Exit the loop if any of the permissions are found
                }
            }

            if (!$hasPermission) 
            {
                $route = $this->redirectRoute();
                return redirect(route($route))->withErrors(['error' => "You do not have permission"]);
            }

            
        }
        
        
        
        return $next($request);
    }


    public function redirectRoute()
    {

        $route = 'login.show';
        if(!empty(Auth::user()))
        {
            $route = 'calendar.show';
        }

        return $route;

    }
}
