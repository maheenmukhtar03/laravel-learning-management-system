<?php

namespace App\Http\Controllers;

use App\Models\FormBuilder;
use App\Models\Forms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormsController extends Controller
{
    //
    public function read(Request $request)
    {
        try
        {
            $formBuilderObject = new FormBuilder();
            
            return $formBuilderObject->getFormBuilderById(\Crypt::decrypt($request->id));
        }
        catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function create(Request $request)
    {
        try
        {
            $request->request->remove('_token');
            $item = new Forms();
            $item->form_id = $request->form_id;
            $request->request->remove('form_id');
            $item->form = $request->all();
            $item->save();
            return redirect()->back()->with('success', 'Form Submited successfully');
        }
        catch(\Exception $e)
        {
            $route = $this->redirectRoute();
            return redirect(route($route))->withErrors(['error' => "Invalid URL"]);
        }
    }

    public function readForm($id=0)
    {
        try
        {
            $formBuilderObject = new FormBuilder();
            
            $formBuilder    = $formBuilderObject->getFormBuilderById(\Crypt::decrypt($id));
           
            if(!empty($formBuilder))
            {
                return view('formBuilder.read', compact('id','formBuilder'));
            }
            else
            {
                $route = $this->redirectRoute();
                return redirect(route($route))->withErrors(['error' => "Invalid URL or you do not have permission"]);
            }
        }
        catch(\Exception $e)
        {
            $route = $this->redirectRoute();
            return redirect(route($route))->withErrors(['error' => "Invalid URL"]);
        }
            
    }

    public function redirectRoute()
    {
        $route = 'login.show';
        
        if(!empty(Auth::user()))
        {
            if (Auth::user()->hasRole(config('constants.roles.admin'))) 
            {
                $route = 'form.builder';
            }
            else
            {
                $route = 'calendar.show';
            }
        }

        return $route;
    }
}
