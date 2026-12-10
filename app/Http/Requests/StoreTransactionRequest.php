<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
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
            'occurred_on' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:200'],
            'is_private' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Enter a valid amount.',
            'amount.gt' => 'Amount must be greater than zero.',
            'amount.max' => 'Amount is too large.',
            'occurred_on.before_or_equal' => 'The date cannot be in the future.',
            'description.max' => 'Description cannot exceed 200 characters.',
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function ($validator): void {
                if ($validator->errors()->isNotEmpty() || ! $this->filled('category_id')) {
                    return;
                }

                $category = Category::query()->availableTo($this->user())->find($this->integer('category_id'));

                if ($category !== null && $category->type->value !== $this->string('type')->toString()) {
                    $validator->errors()->add('category_id', 'Choose a category that matches the transaction type.');
                }
            },
        ];
    }
}
