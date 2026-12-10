<?php

namespace App\Http\Requests;

use App\Models\UserSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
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
            'default_currency' => ['required', Rule::in(array_keys(UserSetting::CURRENCIES))],
            'country_code' => ['required', 'string', 'size:2', 'alpha'],
            'date_format' => ['required', Rule::in(array_keys(UserSetting::DATE_FORMATS))],
            'timezone' => ['required', 'timezone:all'],
            'weekly_summary_enabled' => ['boolean'],
            'opening_balance' => ['required', 'numeric', 'between:-999999999.99,999999999.99'],
            'opening_balance_date' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'default_currency.in' => 'Choose a supported currency.',
            'timezone.timezone' => 'Choose a valid time zone.',
            'opening_balance.between' => 'Opening balance is out of range.',
        ];
    }
}
