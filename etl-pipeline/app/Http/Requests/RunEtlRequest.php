<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RunEtlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'option' => ['nullable', 'string', 'in:full,incremental,range_date'],
            'endDateTime' => ['nullable', 'date', 'required_if:option,range_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'endDateTime.required_if' => 'The endDateTime field is required when option is range_date.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
