<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string',
            'password'  => 'required|string',
        ]);

        $user = User::with('userType')
            ->where('user_name', $request->user_name)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if ($user->user_status !== 'active') {
            return response()->json(['message' => 'User is not active'], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        $typeName = $user->userType?->user_type_name;


        return response()->json([
            'token' => $token,
            'user'  => [
                'user_id' => $user->user_id,
                'name' => $user->name,
                'user_name' => $user->user_name,
                'type_id' => $user->type_id,
                'user_type' => $user->userType ? [
                    'type_id' => $user->userType->type_id,
                    'name' => $typeName,
                ] : null,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }
}
