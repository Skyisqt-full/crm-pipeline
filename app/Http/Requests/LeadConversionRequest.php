<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeadConversionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('convert', $this->route('lead')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:180'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'currency' => ['nullable', 'string', 'size:3'],
            'expected_close_date' => ['nullable', 'date'],
        ];
    }
}
