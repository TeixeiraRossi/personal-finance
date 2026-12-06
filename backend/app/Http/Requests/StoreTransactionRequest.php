<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'max:255'],

            'type' => ['required', Rule::in(['income', 'expense'])],

            'expected_amount' => [
                'required',
                'numeric',
                'decimal:0,2',
                'gt:0',
                'max:999999999999.99',
            ],

            'settled_amount' => [
                'nullable',
                'required_with:settled_on',
                'numeric',
                'decimal:0,2',
                'gt:0',
                'max:999999999999.99',
            ],

            'expected_on' => ['required', 'date_format:Y-m-d'],

            'settled_on' => [
                'nullable',
                'required_with:settled_amount',
                'date_format:Y-m-d',
            ],

            'user_id' => ['prohibited'],
        ];
    }
}
