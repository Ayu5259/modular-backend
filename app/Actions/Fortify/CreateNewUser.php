<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * اعتبارسنجی ورودی ثبت‌نام + ساخت کاربر
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'string', 'email', 'lowercase', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers()->uncompromised(),
            ],
        ])->validate();

        return User::create([
            'name'     => $input['name'],
            // نرمال‌سازی ایمیل برای یکتا بودن واقعی
            'email'    => strtolower($input['email']),
            'password' => Hash::make($input['password']),
        ]);
    }
}
