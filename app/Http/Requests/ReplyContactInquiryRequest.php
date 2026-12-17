<?php

namespace App\Http\Requests;

use App\Models\ContactInquiry;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ReplyContactInquiryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $inquiry = $this->route('contactInquiry');

        return $this->user()?->role === User::ROLE_ADMIN
            && $inquiry instanceof ContactInquiry
            && $inquiry->status === ContactInquiry::STATUS_PENDING;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reply' => ['required', 'string', 'max:10000'],
        ];
    }
}
