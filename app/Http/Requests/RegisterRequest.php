<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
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
            'kanji_last_name' => ['required', 'string', 'max:50', 'regex:/^[一-龥]+$/u'],
            'kanji_first_name' => ['required', 'string', 'max:50', 'regex:/^[一-龥]+$/u'],
            'hiragana_last_name' => ['required', 'string', 'max:50', 'regex:/^[ぁ-んー]+$/u'],
            'hiragana_first_name' => ['required', 'string', 'max:50', 'regex:/^[ぁ-んー]+$/u'],
            'roman_last_name' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z]+$/'],
            'roman_first_name' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z]+$/'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'verification_code' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        $res = response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
            ],
            422);
        throw new HttpResponseException($res);
    }
    public function messages()
    {
        return [
            'kanji_last_name.regex' => 'The :attribute must contain only Kanji characters.',
            'kanji_first_name.regex' => 'The :attribute must contain only Kanji characters.',
            'hiragana_last_name.regex' => 'The :attribute must contain only Hiragana characters.',
            'hiragana_first_name.regex' => 'The :attribute must contain only Hiragana characters.',
        ];
    }

}
