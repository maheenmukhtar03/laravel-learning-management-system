<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class HolidayRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id'                    => 'nullable',
            'title'                 => 'required|string|max:100',
            'start_date'            => 'required|date',
            'end_date'              => 'required|date|after_or_equal:start_date',
        ];
    }

     /**
     * Custom messages for validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required'                => 'Title is required.',
            'title.max'                     => 'Title should not exceed :max characters',

            'start_date.required'           => 'Start date is required.',
            'start_date.date'               => 'Start date Should be valid date.',

            'end_date.required'             => 'End date is required.',
            'end_date.date'                 => 'End date Should be valid date.',
            'end_date.after_or_equal'       => 'The End date must be after or equal to the start date.',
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
