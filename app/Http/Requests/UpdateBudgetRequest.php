<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function prepareForValidation(): void
    {
        $month = $this->input('month');

        if (is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1) {
            $this->merge(['month' => $month.'-01']);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query): void {
                    $query->where('type', TransactionType::Expense->value)
                        ->whereNull('deleted_at')
                        ->where(function ($query): void {
                            $query->whereNull('user_id')->orWhere('user_id', $this->user()->id);
                        });
                }),
                Rule::unique('budgets', 'category_id')->where(function ($query): void {
                    $query->where('user_id', $this->user()->id)
                        ->whereDate('month', $this->input('month'));
                })->ignore($this->route('budget')),
            ],
            'month' => ['required', 'date_format:Y-m-d'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999.99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.unique' => 'You already have a budget for that category this month.',
            'month.date_format' => 'Choose a valid month.',
            'amount.required' => 'Enter a monthly limit.',
            'amount.gt' => 'The limit must be greater than zero.',
        ];
    }
}
