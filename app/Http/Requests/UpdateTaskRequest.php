<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UpdateTaskRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'status' => 'required|integer|min:1|decimal:0',
            'title' => 'required|string',
            'description' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'Поле status обязательно для заполнения',
            'status.integer' => 'Поля status должен обязательно быть целым числом',
            'status.decimal' => 'Поля status должно содержать 0 знаков после запятой',
            'status.min:1' => 'Поле status обязательно должно быть больше нуля',
            'title.required' => 'Поле title обязательно для заполнения',
            'title.string' => 'Поле title обязательно должно быть строкой',
            'description.required' => 'Поле text обязательно для заполнения',
            'description.string' => 'Поле text обязательно должно быть строкой',
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();

        $response = response()->json([
            'message' => 'Invalid data send',
            'details' =>$errors->messages(),
        ], 422);

        throw new HttpResponseException($response);
    }

}
