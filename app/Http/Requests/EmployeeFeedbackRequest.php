<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\FeedbackQuestion;


class EmployeeFeedbackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }


    /**
     * Get the validation rules that apply to the request.
     *
     */
    public function rules()
    {
        $rules = [];
        // $rules['question.3'] = 'required';
        // $rules['question.4'] = 'required';
        // $rules['question.5'] = 'required';
        // $rules['question.7'] = 'required';
        
        $employeeFeedbackObject = new FeedbackQuestion;
        $columns = array('id');
        $feedbackData               = $employeeFeedbackObject->getEmployeeQuestions($columns);
        if(!empty($feedbackData))
        {
            // Validate each question field as required
            foreach ($feedbackData as $feedback) {
                $questionId = $feedback->id;
                $rules['question.' . $questionId] = 'required';
        
            }
        }
        

        return $rules;
    }

    public function messages()
    {
        return [
            'question.*.required' => ' * Please answer this question. ',
        ];
    }

    // public function messages()
    // {
    //     return
    //     [

    //         //'question.1.required' => 'The first question is required.',
    //         //'question.2.required' => 'The second question is required.',
    //         'question.3.required' => 'The third question is required.',
    //         'question.4.required' => 'The fourth question is required.',
    //         'question.5.required' => 'The fifth question is required.',
    //         //'question.6.required' => 'The sixth question is required.',
    //         'question.7.required' => 'The 7 question is required.',
    //         //'question.8.required' => 'The 8 question is required.',
    //         //'question.9.required' => 'The 9 question is required.',
    //         //'question.10.required' => 'The 10 question is required.',
            
    //         // Add more as needed
    //     ]; 
    //     // [
    //     //     'question.*.required' => 'Please answer all questions.',
    //     //     // Customize error messages for other rules if needed
    //     // ];
    // }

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
