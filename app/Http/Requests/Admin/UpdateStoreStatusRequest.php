<?php

namespace App\Http\Requests\Admin;

use App\Enums\StoreStatus;
use App\Enums\UserRole;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStoreStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(StoreStatus::class)],
            'reason' => ['required_if:status,suspended', 'nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get the Persian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.required_if' => 'دلیل تعلیق را وارد کنید.',
            'reason.max' => 'دلیل نباید بیشتر از ۵۰۰ نویسه باشد.',
        ];
    }
}
