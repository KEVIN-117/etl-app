<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
}
