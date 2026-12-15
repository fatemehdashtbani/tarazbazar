<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'max:255'],
            'author_title' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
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
            'author_name.required' => 'نام خود را وارد کنید.',
            'author_name.max' => 'نام نباید بیشتر از ۲۵۵ نویسه باشد.',
            'author_title.max' => 'عنوان نباید بیشتر از ۲۵۵ نویسه باشد.',
            'rating.required' => 'امتیاز را انتخاب کنید.',
            'rating.between' => 'امتیاز باید بین ۱ تا ۵ باشد.',
            'body.required' => 'متن نظر را وارد کنید.',
            'body.min' => 'متن نظر باید حداقل ۱۰ نویسه باشد.',
            'body.max' => 'متن نظر نباید بیشتر از ۲۰۰۰ نویسه باشد.',
        ];
    }
}
