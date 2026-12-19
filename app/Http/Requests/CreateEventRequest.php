<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateEventRequest extends FormRequest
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
            'title'                 => 'required|string|max:255',
            'trainer'               => 'required|string|max:100',
            'start_date_time'       => 'required|date',
            'duration_hours'        => 'required|integer|max:8',
            'duration_minutes'      => 'required|integer|max:59',
            'location'              => 'required|exists:locations,id',
            'region'                => 'required|in:' . implode(',', array_keys(config('constants.regions'))),
            'type'                  => 'required|in:' . implode(',', array_keys(config('constants.type_of_session'))),
            'unit'                  => 'required|in:' . implode(',', array_keys(config('constants.unit_of_session'))),
            'mode_of_session'       => 'required|in:' . implode(',', array_keys(config('constants.mode_of_session'))),
            'audience'              => 'required|string|max:255',
            'max_nomination'        => 'required|integer|max:100',
            'estimated_budget'      => 'required|in:' . implode(',', array_keys(config('constants.estimated_budget'))),
            'expected_nomination'   => 'required|integer|max:100',
            'details'               => 'required|string',
            'zoom_meeting'          => 'nullable',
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
            'title.required'                => ' * Title is required.',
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
            'region.required'               => ' * Region is required.',
            'region.in'                     => ' * The selected region is invalid!',
            'type.required'                 => ' * Type is required.',
            'type.in'                       => ' * The selected Type is invalid!',
            'unit.required'                 => ' * Unit is required.',
            'unit.in'                       => ' * The selected Unit is invalid!',
            'mode_of_session.required'      => ' * Mode of session is required.',
            'mode_of_session.in'            => ' * The selected Mode of session is invalid!',
            'audience.required'             => ' * Audience is required.',
            'audience.max'                  => ' * Audience should not exceed :max participants.',
            'max_nomination.required'       => ' * Max Nomination is required.',
            'max_nomination.max'            => ' * Max Nomination should not exceed :max participants.',
            'estimated_budget.required'     => ' * Estimated Budget is required.',
            'estimated_budget.in'           => ' * The selected Estimated Budget is invalid!',
            'expected_nomination.required'  => ' * Expected Nomination is required.',
            'expected_nomination.max'       => ' * Expected Nomination should not exceed :max participants.',
            'details.required'              => ' * Details are required.',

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