<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Registrar novo usuário
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" => "required|string|max:255",
            "email" => "required|string|email|max:255|unique:users",
            "password" => "required|string|min:6|confirmed",
            "role" => "sometimes|in:admin,user",
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "role" => $request->role ?? "user",
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json(
            [
                "message" => "Usuário registrado com sucesso!",
                "user" => $user,
                "token" => $token,
                "token_type" => "bearer",
                "expires_in" => auth()->factory()->getTTL() * 60,
            ],
            201,
        );
    }

    /**
     * Login do usuário
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "email" => "required|email",
            "password" => "required|string|min:6",
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $credentials = $request->only("email", "password");

        if (!($token = JWTAuth::attempt($credentials))) {
            return response()->json(
                [
                    "error" => "Credenciais inválidas",
                ],
                401,
            );
        }

        $user = Auth::user();

        return response()->json([
            "message" => "Login realizado com sucesso!",
            "user" => $user,
            "token" => $token,
            "token_type" => "bearer",
            "expires_in" => auth()->factory()->getTTL() * 60,
        ]);
    }

    /**
     * Logout do usuário
     */
    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json([
            "message" => "Logout realizado com sucesso!",
        ]);
    }

    /**
     * Refresh token
     */
    public function refresh()
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());

            return response()->json([
                "token" => $newToken,
                "token_type" => "bearer",
                "expires_in" => auth()->factory()->getTTL() * 60,
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "error" => "Não foi possível atualizar o token",
                ],
                401,
            );
        }
    }

    /**
     * Obter perfil do usuário autenticado
     */
    public function profile()
    {
        return response()->json(auth()->user());
    }

    /**
     * Atualizar perfil do usuário
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            "name" => "sometimes|string|max:255",
            "email" =>
                "sometimes|string|email|max:255|unique:users,email," .
                $user->id,
            "password" => "sometimes|string|min:6|confirmed",
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        if ($request->has("name")) {
            $user->name = $request->name;
        }

        if ($request->has("email")) {
            $user->email = $request->email;
        }

        if ($request->has("password")) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            "message" => "Perfil atualizado com sucesso!",
            "user" => $user,
        ]);
    }
}
