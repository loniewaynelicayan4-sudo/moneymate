<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'max:60',
                Rule::unique('categories', 'name')->where(function ($query): void {
                    $query->where('user_id', $this->user()->id)
                        ->where('type', $this->input('type'))
                        ->whereNull('deleted_at');
                })->ignore($this->route('category')),
            ],
            'type' => ['required', Rule::enum(TransactionType::class)],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'icon' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Give the category a name.',
            'name.unique' => 'You already have a category with that name.',
            'color.regex' => 'Use a hex color such as #4778F5.',
        ];
    }
}
