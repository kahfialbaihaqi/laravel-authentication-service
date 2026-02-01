<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;

class AuthMailService
{
    public function sendPasswordReset(User $user): void
    {
        $user->update([
            'password_reset_token' => null,
            'password_reset_expires_at' => null,
        ]);

        $token = Str::random(32);

        $user->update([
            'password_reset_token' => $token,
            'password_reset_expires_at' => now()->addMinutes(30),
        ]);

        $link = URL::temporarySignedRoute(
            'password.reset',
            now()->addMinutes(30),
            ['token' => $token]
        );

        Mail::raw(
            "Click this link to reset your password:\n\n{$link}\n\nThis link expires in 30 minutes.",
            function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Reset Password');
            }
        );
    }

    public function sendEmailVerification(User $user): void
    {
        $user->update([
            'email_verification_token' => null,
            'email_verification_expires_at' => null,
        ]);

        $token = Str::random(32);

        $user->update([
            'email_verification_token' => $token,
            'email_verification_expires_at' => now()->addMinutes(30),
        ]);

        $link = URL::temporarySignedRoute(
            'email.verification',
            now()->addMinutes(30),
            ['token' => $token]
        );

        Mail::raw(
            "Click this link to verify your email address:\n\n{$link}\n\nThis link expires in 30 minutes.",
            function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Verify Email Address');
            }
        );
    }

    public function sendEmailChangeConfirmation(User $user): void
    {
        $user->update([
            'email_change_token' => null,
            'email_change_expires_at' => null,
        ]);

        $token = Str::random(32);

        $user->update([
            'email_change_token' => $token,
            'email_change_expires_at' => now()->addMinutes(30),
        ]);

        $link = URL::temporarySignedRoute(
            'email.change',
            now()->addMinutes(30),
            ['token' => $token]
        );

        Mail::raw(
            "Click this link to confirm your email change:\n\n{$link}\n\nThis link expires in 30 minutes.",
            function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Confirm Email Change');
            }
        );
    }
}