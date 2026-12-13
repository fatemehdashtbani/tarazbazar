<?php

namespace App\Http\Requests\Seller;

use App\Enums\StoreRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddTeamMemberRequest extends FormRequest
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
            'email' => ['required', 'string', 'email', 'max:255'],
            'role' => ['required', Rule::enum(StoreRole::class), Rule::notIn([StoreRole::Owner->value])],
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
            'email.required' => 'ایمیل عضو جدید را وارد کنید.',
            'email.email' => 'ایمیل واردشده معتبر نیست.',
            'role.required' => 'نقش عضو جدید را انتخاب کنید.',
            'role.not_in' => 'نقش مالک از این صفحه قابل تخصیص نیست.',
        ];
    }
}
