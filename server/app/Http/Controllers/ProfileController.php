<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', [\App\Support\Constants::ENUM_USER => auth()->user()]);
    }
    public function update(Request $request)
    {
        $user = auth()->user();
        $rules = ['name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['REQUIRED_EMAIL_MAX_255_UNIQUE_USERS_EMAIL__d1f62827'] . $user->id, 'email_mode' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN_SHARED_PERSONAL_307e44ea'], 'email_from_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'email_reply_to' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'], 'notification_delivery' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN_INSTANT_DAILY_DIGEST_0062562d']];
        if ($request->filled('current_password') || $request->filled('password')) {
            $rules['current_password'] = \App\Support\Constants::VALIDATION_RULES['REQUIRED_CURRENT_PASSWORD_5af65a48'];
            $rules['password'] = [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'confirmed', Password::min(8)];
        }
        $validated = $request->validate($rules);
        $user->name = $validated['name'];
        $user->email = $validated[\App\Support\Constants::ENUM_EMAIL];
        $user->email_mode = $validated['email_mode'] ?? \App\Support\Constants::ENUM_SHARED;
        $user->email_from_name = $validated['email_from_name'] ?? null;
        $user->email_reply_to = $validated['email_reply_to'] ?? null;
        $user->notification_delivery = $validated['notification_delivery'] ?? \App\Support\Constants::ENUM_INSTANT;
        if (isset($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();
        return redirect()->route('profile.edit')->with('success', __('Profile updated successfully.'));
    }
}
