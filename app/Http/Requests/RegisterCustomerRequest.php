<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Support\PhoneNormalizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterCustomerRequest extends FormRequest
{
    /**
     * Determine whether the user is allowed to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize credentials before validation so duplicates cannot bypass uniqueness.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => Str::lower(trim((string) $this->input('email'))),
            'phone' => PhoneNormalizer::normalize($this->input('phone')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190', Rule::unique(User::class, 'email')],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+8801[3-9]\d{8}$/', Rule::unique(User::class, 'phone')],
            'password' => ['required', 'string', Password::default(), 'confirmed'],
            'terms' => ['accepted'],
        ];
    }

    /**
     * Get the validation messages for registration fields.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $neutralDuplicate = 'Already have an account? Log in — one account can both book services and become a vendor.';

        return [
            'email.unique' => $neutralDuplicate,
            'phone.unique' => $neutralDuplicate,
            'phone.regex' => 'Enter a valid Bangladeshi mobile number, e.g. 01712-345678.',
            'terms.accepted' => "Please agree to Kachei's Terms & Privacy Policy.",
        ];
    }
}
