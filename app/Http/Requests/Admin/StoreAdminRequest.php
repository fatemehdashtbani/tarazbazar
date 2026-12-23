<?php

namespace App\Http\Requests\Admin;

use App\Enums\AdminPermission;
use App\Enums\UserRole;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreAdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Admin;
    }

    /**
     * Normalize the phone number and email before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => PhoneNumber::normalize($this->input('phone')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'access_level' => $this->input('access_level', 'full'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^09\d{9}$/u'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'access_level' => ['required', Rule::in(['full', 'limited'])],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [Rule::enum(AdminPermission::class)],
        ];
    }

    /**
     * Get the Persian error messages for the admin creation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'نام و نام خانوادگی را وارد کنید.',
            'name.max' => 'نام و نام خانوادگی نباید بیشتر از ۲۵۵ نویسه باشد.',
            'phone.required' => 'شماره تلفن را وارد کنید.',
            'phone.regex' => 'شماره تلفن باید ۱۱ رقم و با ۰۹ شروع شود.',
            'email.required' => 'ایمیل را وارد کنید.',
            'email.email' => 'ایمیل وارد شده معتبر نیست.',
            'email.lowercase' => 'ایمیل باید با حروف کوچک نوشته شود.',
            'email.unique' => 'این ایمیل قبلا ثبت شده است.',
            'password.required' => 'رمز عبور را وارد کنید.',
            'password.confirmed' => 'تکرار رمز عبور با رمز عبور یکسان نیست.',
            'password.min' => 'رمز عبور باید حداقل ۸ نویسه باشد.',
            'access_level.in' => 'سطح دسترسی انتخاب‌شده معتبر نیست.',
            'permissions.*.enum' => 'یکی از دسترسی‌های انتخاب‌شده معتبر نیست.',
        ];
    }
}
