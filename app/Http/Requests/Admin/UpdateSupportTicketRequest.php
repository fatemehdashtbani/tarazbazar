<?php

namespace App\Http\Requests\Admin;

use App\Enums\SupportTicketStatus;
use App\Enums\UserRole;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupportTicketRequest extends FormRequest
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
            'status' => ['required', Rule::enum(SupportTicketStatus::class)],
            'reply' => ['nullable', 'string', 'max:5000'],
            'internal_note' => ['nullable', 'string', 'max:5000'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,pdf,txt,zip,doc,docx'],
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
            'status.required' => 'وضعیت تیکت را انتخاب کنید.',
            'reply.max' => 'متن پاسخ نباید بیشتر از ۵۰۰۰ نویسه باشد.',
            'internal_note.max' => 'یادداشت داخلی نباید بیشتر از ۵۰۰۰ نویسه باشد.',
            'attachments.max' => 'حداکثر ۵ فایل برای هر پاسخ مجاز است.',
            'attachments.*.file' => 'فایل پیوست معتبر نیست.',
            'attachments.*.max' => 'حجم هر فایل پیوست نباید بیشتر از ۵ مگابایت باشد.',
            'attachments.*.mimes' => 'فرمت فایل پیوست مجاز نیست.',
        ];
    }
}
