<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
class ResetPasswordController extends Controller
{
    /**
     * Show the password reset form.
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, \App\Support\Constants::ENUM_EMAIL => $request->email]);
    }
    /**
     * Handle the password reset.
     */
    public function reset(Request $request)
    {
        $request->validate(['token' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['REQUIRED_EMAIL_882c4897'], 'password' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_MIN_8_CONFIRMED_68821202']]);
        $status = Password::reset($request->only(\App\Support\Constants::ENUM_EMAIL, 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
            $user->save();
            event(new PasswordReset($user));
        });
        return $status === Password::PASSWORD_RESET ? redirect()->route('login')->with(\App\Support\Constants::ENUM_STATUS, __($status)) : back()->withErrors([\App\Support\Constants::ENUM_EMAIL => [__($status)]]);
    }
}
