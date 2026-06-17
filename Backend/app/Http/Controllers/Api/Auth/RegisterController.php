<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): JsonResponse
    {
        // 1. Validación estricta con los campos de tu migración
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'dni' => ['required', 'string', 'max:20', 'unique:users'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:100', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', Rules\Password::defaults()],
            'role_id' => ['required', 'integer'], // React envía un 3 por defecto
        ]);

        // 2. Creación del registro en la base de datos
        $user = User::create([
            'name' => $request->name,
            'lastname' => $request->lastname,
            'dni' => $request->dni,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'status' => 'y', // Valor por defecto según tu migración
        ]);

        // 3. Generación del token (exactamente igual que en tu login)
        // Usamos 'API Token' para mantener la consistencia
        $token = $user->createToken('API Token')->plainTextToken;

        // 4. Retornamos la respuesta JSON que React espera procesar
        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201); // Código 201: Creado correctamente
    }
}