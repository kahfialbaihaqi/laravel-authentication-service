<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Services\AuthMailService;
use App\Models\User;
use App\Http\Resources\UserResource;

class EmailChangeController extends Controller
{
    public function send(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'new_email' => 'required|email|unique:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'VALIDATION_ERROR',
                'fields' => $validator->errors()
            ], 422);
        } elseif ($request->new_email === $user->email) {
            return response()->json([
                'error' => 'EMAIL_SAME_AS_CURRENT'
            ], 422);
        }

        $user->update([
            'new_email' => $request->new_email,
        ]);

        app(AuthMailService::class)->sendEmailChangeConfirmation($user);

        return response()->json([
            'data' => [
                'verification_sent' => true
            ]
        ]);
    }

    public function confirm(Request $request)
    {
        $user = User::where('email_change_token', $request->token)->first();

        if (
            !$user || 
            !$user->email_change_token ||
            $user->email_change_expires_at < now()
        ) {
            return response()->json([
                'error' => 'INVALID_OR_EXPIRED_TOKEN'
            ], 403);
        }

        $user->update([
            'email' => $user->new_email,
            'email_verified_at' => null,
            'new_email' => null,
            'email_change_token' => null,
            'email_change_expires_at' => null,
        ]);

        app(AuthMailService::class)->sendEmailVerification($user);

        return response()->json([
            'data' => [
                'email_changed' => true,
                'user' => new UserResource($user)
            ]
        ]);
    }
}
