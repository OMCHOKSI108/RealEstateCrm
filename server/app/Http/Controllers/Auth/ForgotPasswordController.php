<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
class ForgotPasswordController extends Controller
{
    /**
     * Show the forgot password form.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }
    /**
     * Send a password reset link.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([\App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['REQUIRED_EMAIL_882c4897']]);
        $status = Password::sendResetLink($request->only(\App\Support\Constants::ENUM_EMAIL));
        // Always return success message to prevent account enumeration
        return back()->with([\App\Support\Constants::ENUM_STATUS => __('If that email is registered, you will receive a password reset link.')]);
    }
}
