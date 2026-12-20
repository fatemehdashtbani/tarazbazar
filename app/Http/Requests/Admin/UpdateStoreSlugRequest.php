<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Support\ReservedStoreSlugs;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStoreSlugRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Admin;
    }

    /**
     * Normalize the address before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => mb_strtolower(trim((string) $this->input('slug'))),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $store = $this->route('store');

        return [
            'slug' => [
                'required',
                'string',
                'max:60',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('stores', 'slug')->ignore($store?->getKey()),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (ReservedStoreSlugs::contains((string) $value)) {
                        $fail('این نشانی رزرو شده است و نمی‌شود از آن استفاده کرد.');
                    }
                },
            ],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.required' => 'نشانی سایت را وارد کنید.',
            'slug.max' => 'نشانی سایت حداکثر باید ۶۰ نویسه باشد.',
            'slug.regex' => 'نشانی سایت فقط می‌تواند حروف انگلیسی کوچک، عدد و خط تیره باشد.',
            'slug.unique' => 'این نشانی قبلاً برای فروشگاه دیگری ثبت شده است.',
        ];
    }
}
