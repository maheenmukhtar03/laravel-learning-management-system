<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddSessionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'              => 'required|string|max:100',
            'trainer'           => 'required|string|max:100',
            'start_date_time'   => 'required|date',
            'duration_hours'    => 'required|integer|max:8',
            'duration_minutes'  => 'required|integer|max:59',
            'location'          => 'required|exists:locations,id',
            'zoom_meeting'      => 'nullable',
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
            'name.required'                 => ' * Name is required',
            'name.max'                      => ' * Name should not exceed :max characters.',
            'trainer.required'              => ' * Trainer name is required.',
            'title.max'                     => ' * Title should not exceed :max characters',
            'trainer.max'                   => ' * Trainer name should not exceed :max characters',
            'location.max'                  => ' * Location name should not exceed :max characters',
            'start_date_time.required'      => ' * Start date and time are required.',
            'duration_hours.required'       => ' * Hours are required.',
            'duration_hours.max'            => ' * Hours should should not exceed :max hours.',
            'duration_minutes.required'     => ' * Minutes are required.',
            'duration_minutes.max'          => ' * Minutes should not exceed :max minutes.',
            'location.required'             => ' * Location is required.',
            'location.exists'               => ' * The Location is invalid!',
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