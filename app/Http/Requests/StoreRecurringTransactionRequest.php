<?php

namespace App\Http\Requests;

use App\Enums\RecurrenceFrequency;
use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRecurringTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(TransactionType::class)],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999.99'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query): void {
                    $query->whereNull('user_id')->orWhere('user_id', $this->user()->id);
                }),
            ],
            'frequency' => ['required', Rule::enum(RecurrenceFrequency::class)],
            'next_run_on' => ['required', 'date', 'after_or_equal:today'],
            'end_on' => ['nullable', 'date', 'after_or_equal:next_run_on'],
            'description' => ['nullable', 'string', 'max:200'],
            'is_active' => ['boolean'],
        ];
    }
}
