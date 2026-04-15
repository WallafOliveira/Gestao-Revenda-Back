<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function login($dados)
    {
        $email = $dados->email ?? '';
        $password = $dados->password ?? '';

        $user = User::where('email', $email)->first();
        $storedPassword = $user->password ?? '';

        if (!$user || $storedPassword === '') {
            return response()->json(['message' => 'Credenciais inválidas'], 401);
        }

        if (Hash::isHashed($storedPassword)) {
            if (!Hash::check($password, $storedPassword)) {
                return response()->json(['message' => 'Credenciais inválidas'], 401);
            }
        } else {
            // Migra senha antiga salva em texto puro para hash no primeiro login válido.
            if (!hash_equals($storedPassword, $password)) {
                return response()->json(['message' => 'Credenciais inválidas'], 401);
            }

            $user->password = Hash::make($password);
            $user->save();
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(['token' => $token], 200);
    }

    public function register($dados)
    {
        $password = $dados->password ?? '';

        if ($password === '') {
            return response()->json(['message' => 'Senha é obrigatória'], 422);
        }

        $user = User::create([
            'name' => $dados->name ?? '',
            'email' => $dados->email ?? '',
            // O model User já aplica hash automaticamente via cast "hashed".
            'password' => $password,
        ]);

        return response()->json([
            'message' => 'Usuário registrado com sucesso',
            'user' => $user,
        ], 201);
    }
}