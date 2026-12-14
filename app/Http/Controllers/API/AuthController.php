<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Credencial;


class AuthController extends Controller
{
    /**
     * Login para a API.
     */
    public function store(LoginRequest $request)
    {
        $colaborador = User::where('email', $request->email)->first();

        if ($colaborador) {
            $credencial = Credencial::where('colaborador', $colaborador->id)
                ->where('times', '>', 0)
                ->first();

            if ($credencial) {
                // Attempt to authenticate the user
                if (Auth::attempt($request->only('email', 'password'))) {
                    $token = $colaborador->createToken('auth_token')->plainTextToken;

                    return response()->json([
                        'message' => 'Login successful.',
                        'token' => $token,
                        'user' => $colaborador,
                    ], 200);
                }

                return response()->json([
                    'message' => 'Invalid credentials.',
                ], 401);
            }

            return response()->json([
                'message' => 'Credential verification failed.',
            ], 403);
        }

        return response()->json([
            'message' => 'User not found.',
        ], 404);
    }

    /**
     * Logout para a API.
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();
        $user->tokens()->delete();

        return response()->json([
            'message' => 'Logout successful.',
        ], 200);
    }


}


