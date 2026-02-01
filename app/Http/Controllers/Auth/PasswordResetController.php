<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Services\AuthMailService;

class PasswordResetController extends Controller
{
    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'VALIDATION_ERROR',
                'fields' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if ($user) {
            app(AuthMailService::class)->sendPasswordReset($user);
        }

        return response()->json([
            'data' => true
        ]);
    }

    public function reset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|confirmed|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'VALIDATION_ERROR',
                'fields' => $validator->errors()
            ], 422);
        }

        $user = User::where('password_reset_token', $request->token)->first();

        if (
            !$user ||
            !$user->password_reset_token ||
            $user->password_reset_expires_at < now()
        ) {
            return response()->json([
                'error' => 'INVALID_OR_EXPIRED_TOKEN'
            ], 403);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'password_reset_token' => null,
            'password_reset_expires_at' => null,
        ]);

        $user->tokens()->delete();

        return response()->json([
            'data' => [
                'password_reset' => true
            ]
        ]);
    }
}
