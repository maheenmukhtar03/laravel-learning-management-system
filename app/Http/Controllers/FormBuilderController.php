<?php

namespace App\Http\Controllers;

use App\Models\FormBuilder;
use App\Models\Forms;
use Illuminate\Http\Request;
use App\Http\Requests\FormBuilderRequest;
use Illuminate\Support\Arr;
use App\Helpers\Helper;

class FormBuilderController extends Controller
{
    //
    public function index()
    {
        try
        {
            $formBuilderObject = new FormBuilder();   
            $forms = $formBuilderObject->getAllFormBuilder();
            return view('formBuilder.index', compact('forms'));
        }   
        catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function createForm()
    {
        try
        {
            return view('formBuilder.create');
        }   
        catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function create(FormBuilderRequest $request)
    {
        try
        {
            $validateValues = $request->validated();
            if(!empty($validateValues))
            {
                $item = new FormBuilder();
                $item->name = $request->name;
                $item->content = $request->form;
                
                if($item->save())
                {
                    return response()->json(['message' => 'Form added successfully','status'=>true]);
                }else
                {
                    return response()->json(['message' => "Form could not be added",'status'=>false]);
                }
            }
        }   
        catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
        }
    }

    public function editData(Request $request)
    {
        try
        {
            $formBuilderObject = new FormBuilder();    
            return $formBuilderObject->getFormBuilderById($request->id);
        }   
        catch(\Exception $e)
        {
            return false;
        }
    }

    public function update(FormBuilderRequest $request)
    {
        try
        {
            $validateValues = $request->validated();
            if(!empty($validateValues))
            {
                $formBuilderObject = new FormBuilder();
            
                $item               = $formBuilderObject->getFormBuilderById($request->id);
                $item->name         = $request->name;
                $item->content      = $request->form;

                if($item->update())
                {
                    return response()->json(['message' => 'Form updated successfully','status'=>true]);
                }else
                {
                    return response()->json(['message' => "Form could not be updated",'status'=>false]);
                }
            }
        }
        catch(\Exception $e)
        {
            return response()->json(['message' => "Invalid URL",'status'=>false]);
        }
    }

    public function destroy($id)
    {
        try
        {
            
            $formBuilderObject = new FormBuilder();
            $form              = $formBuilderObject->getFormBuilderById($id);
            $form->delete();
            return redirect(route('form.builder'))->with('success', 'Form deleted successfully');
        }   
        catch(\Exception $e)
        {
            $route = $this->redirectRoute();
            return redirect(route($route))->withErrors(['error' => "Invalid form"]);
        }
    }


    public function editForm($id=0)
    {
        try
        {
            $formBuilderObject = new FormBuilder();
            
            $formBuilder    = $formBuilderObject->getFormBuilderById($id);
            if(!empty($formBuilder))
            {
                return view('formBuilder.edit', compact('id'));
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
        $route = 'form.builder';
        return $route;
    }

    public function response(FormBuilder $formBuilder)
    {
        
        $formObject     = new Forms();
        
        $formBuilderId          = Arr::get($formBuilder, 'id');
        $formData               = $formObject->getFormDataByFormBuilderId($formBuilderId);

        $labels = \Helper::getFormBuilderLabelByContent(Arr::get($formBuilder, 'content'));
                
        $data['formBuilder']    = $formBuilder;
        $data['formData']       = $formData;
        $data['labels']         = $labels;    

        return view('formBuilder.response')->with($data);
    }
}
