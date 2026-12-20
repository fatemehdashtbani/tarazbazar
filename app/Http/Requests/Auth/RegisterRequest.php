<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Convert Persian and Arabic digits of the phone number to Latin digits.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['phone' => PhoneNumber::normalize($this->input('phone'))]);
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
            'store_name' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Get the Persian error messages for the registration rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'نام و نام خانوادگی را وارد کنید.',
            'name.string' => 'نام و نام خانوادگی باید متن باشد.',
            'name.max' => 'نام و نام خانوادگی نباید بیشتر از ۲۵۵ نویسه باشد.',
            'phone.required' => 'شماره تلفن را وارد کنید.',
            'phone.string' => 'شماره تلفن باید متن باشد.',
            'phone.regex' => 'شماره تلفن باید ۱۱ رقم و با ۰۹ شروع شود.',
            'email.required' => 'ایمیل را وارد کنید.',
            'email.email' => 'ایمیل وارد شده معتبر نیست.',
            'email.lowercase' => 'ایمیل باید با حروف کوچک نوشته شود.',
            'email.max' => 'ایمیل نباید بیشتر از ۲۵۵ نویسه باشد.',
            'email.unique' => 'این ایمیل قبلا ثبت شده است.',
            'password.required' => 'رمز عبور را وارد کنید.',
            'password.confirmed' => 'تکرار رمز عبور با رمز عبور یکسان نیست.',
            'password.min' => 'رمز عبور باید حداقل ۸ نویسه باشد.',
            'store_name.required' => 'نام فروشگاه را وارد کنید.',
            'store_name.max' => 'نام فروشگاه نباید بیشتر از ۲۵۵ نویسه باشد.',
            'min.string' => ':attribute باید حداقل :min نویسه باشد.',
            'string' => ':attribute باید متن باشد.',
        ];
    }

    /**
     * Get the Persian field names used in error messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'نام و نام خانوادگی',
            'phone' => 'شماره تلفن',
            'email' => 'ایمیل',
            'password' => 'رمز عبور',
            'store_name' => 'نام فروشگاه',
        ];
    }
}
