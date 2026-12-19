<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddGoalObjectiveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules()
    {
        return [
            'title'         => 'required|string|max:255',
            'start_year'    => 'required|integer|digits:4|',
            'end_year'      => 'required|integer|digits:4|gte:start_year',
            'start_month'   => 'required|integer|between:1,12',
            'end_month'     => 'required|integer|between:1,12'
        ];
    }

    public function messages()
    {
        return [
            'title.required'        => 'The title is required.',
            'start_year.required'   => 'The start year is required.',
            'end_year.required'     => 'The end year is required.',
            'end_year.gte'          => 'The end year must be greater than or equal to the start year.',
            'start_month.required'  => 'The start month is required.',
            'end_month.required'    => 'The end month is required.',
        ];
    }


    /**
     * Get the error messages for the defined validation rules.
     *
     * @param  Validator  $validator
     * @return void
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        if($this->ajax()){
            throw new HttpResponseException(response()->json([
                'errors' => $validator->errors(),
                'status' => true,
            ]));
        }
        
    }
}
