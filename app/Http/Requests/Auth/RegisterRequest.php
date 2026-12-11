<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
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
            'email' => 'ایمیل',
            'password' => 'رمز عبور',
            'store_name' => 'نام فروشگاه',
        ];
    }
}
