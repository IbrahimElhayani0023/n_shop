<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Authcontroller extends Controller
{
    public function regester(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|min:3|max:255",
            "email" => "required|email|unique:users",
            "password" => "required|string|min:8|max:255|confirmed"
        ],[
            'name.required' => 'Le nom est obligatoire.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'name.max' => 'Le nom ne doit pas dépasser :max caractères.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.string' => 'L\'adresse email doit être une chaîne de caractères.',
            'email.lowercase' => 'L\'adresse email doit être en minuscules.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.max' => 'L\'adresse email ne doit pas dépasser :max caractères.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.max' => 'Le mot de passe ne doit pas dépasser :max caractères.',
        ]);

        $validated["password"] =  Hash::make($request->password);
        $user = User::create($validated);
        $token = $user->createToken("api");

        return response()->json([
            "token" => $token->plainTextToken
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate(
            [
                "email" => "required|email",
                "password" => "required|string|min:8"
            ],
            [
                'email.required' => 'L\'adresse email est obligatoire.',
                'email.string' => 'L\'adresse email doit être une chaîne de caractères.',
                'email.email' => 'L\'adresse email doit être valide.',
                'password.required' => 'Le mot de passe est obligatoire.',
                'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
            ]
        );
        $user = User::where("email", $validated["email"])->first();
        if (!$user || !Hash::check($validated["password"], $user->password)) {
            return response()->json(["message" => "Unautoriser"], 401);
        }
        $token = $user->createToken("api");
        return response()->json([
            "messsage" => "Connexion",
            "token" => $token->plainTextToken
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()
            ->currentAccessToken()
            ->delete();
        return response()->json([
            "message" => "Deconnexion"
        ]);
    }
}
