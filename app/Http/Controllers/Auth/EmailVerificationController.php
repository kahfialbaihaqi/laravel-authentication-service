<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthMailService;
use App\Models\User;

class EmailVerificationController extends Controller
{
    public function send(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'error' => 'EMAIL_ALREADY_VERIFIED'
            ], 400);
        }

        app(AuthMailService::class)->sendEmailVerification($user);

        return response()->json([
            'data' => [
                'verification_sent' => true
            ]
        ]);
    }

    public function verify(Request $request)
    {
        $user = User::where('email_verification_token', $request->token)->first();

        if (
            !$user ||
            !$user->email_verification_token ||
            $user->email_verification_expires_at < now()
        ) {
            return response()->json([
                'error' => 'INVALID_OR_EXPIRED_TOKEN'
            ], 403);
        }

        $user->update([
            'email_verified_at' => now(),
            'email_verification_token' => null,
            'email_verification_expires_at' => null,
        ]);

        return response()->json([
            'data' => [
                'email_verified' => true
            ]
        ]);
    }
}
