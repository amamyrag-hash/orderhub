<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:255', 'unique:customers,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'address'  => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'=>['nullable' , 'string']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'نام الزامی است.',
            'email.required'     => 'ایمیل الزامی است.',
            'email.email'        => 'فرمت ایمیل معتبر نیست.',
            'email.unique'       => 'این ایمیل قبلاً ثبت شده است.',
            'password.required'  => 'رمز عبور الزامی است.',
            'password.min'       => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور با رمز عبور یکی نیست.',
        ];
    }
}