<?php

namespace App\Http\Requests\Seller;

use App\Enums\StoreRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeamMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'role' => ['required', Rule::enum(StoreRole::class)],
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
            'role.required' => 'نقش عضو را انتخاب کنید.',
            'role.enum' => 'نقش انتخاب‌شده معتبر نیست.',
        ];
    }
}
