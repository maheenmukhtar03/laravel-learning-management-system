<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class SetGoalRequest extends FormRequest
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
    public function rules()
    {
        return [
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string|max:500',
            'start_year'    => 'required|integer|digits:4|between:1900,' . date('Y'),
            'end_year'      => 'required|integer|digits:4|gte:start_year',
            'tasks'         => 'nullable|array',
            'tasks.*'       => 'string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'The title is required.',
            'start_year.required' => 'The start year is required.',
            'end_year.required' => 'The end year is required.',
            'end_year.gte' => 'The end year must be greater than or equal to the start year.',
            'tasks.array' => 'Tasks must be an array.',
            'tasks.*.string' => 'Each task must be a string.',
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
