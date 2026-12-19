<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewDeadlineRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'midYearStartMonth'     => 'required|in:' . implode(',', array_keys(config('constants.months'))), 
            'midYearStartDay'       => ['required','between:1,31','integer'],

            'midYearEndMonth'       => 'required|in:' . implode(',', array_keys(config('constants.months'))), 
            'midYearEndDay'         => ['required','between:1,31','integer'],
            
            'finalYearStartMonth'   => 'required|in:' . implode(',', array_keys(config('constants.months'))), 
            'finalYearStartDay'     => ['required','between:1,31','integer'],
            
            'finalYearEndMonth'     => 'required|in:' . implode(',', array_keys(config('constants.months'))), 
            'finalYearEndDay'      => ['required','between:1,31','integer'],
        ];
    }

    public function messages()
    {
        return [
            //Mid Year Start
            'midYearStartDay.required'      => 'The Day field is required!',
            'midYearStartDay.between'       => 'The Day must be between 1 and 31.',
            'midYearStartDay.integer'       => 'The Day must be an integer.',

            'midYearStartMonth.required'    => 'The Month field is required!',
            'midYearStartMonth.in'          => 'The selected Month is invalid!',

            //Mid Year End
            'midYearEndDay.required'        => 'The Day field is required!',
            'midYearEndDay.between'         => 'The Day must be between 1 and 31.',
            'midYearEndDay.integer'         => 'The Day must be an integer.',

            'midYearEndMonth.required'      => 'The Month field is required!',
            'midYearEndMonth.in'            => 'The selected Month is invalid!',

            //Final Year Start
            'finalYearStartDay.required'    => 'The Day field is required!',
            'finalYearStartDay.between'     => 'The Day must be between 1 and 31.',
            'finalYearStartDay.integer'     => 'The Day must be an integer.',

            'finalYearStartMonth.required'  => 'The Month field is required!',
            'finalYearStartMonth.in'        => 'The selected Month is invalid!',

            //Final Year Start
            'finalYearEndDay.required'      => 'The Day field is required!',
            'finalYearEndDay.between'       => 'The Day must be between 1 and 31.',
            'finalYearEndDay.integer'       => 'The Day must be an integer.',

            'finalYearEndMonth.required'    => 'The Month field is required!',
            'finalYearEndMonth.in'          => 'The selected Month is invalid!',
            
        ];    
    }        
}
