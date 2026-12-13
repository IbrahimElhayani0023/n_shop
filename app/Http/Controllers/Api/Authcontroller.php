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
            "password" => "required|string|min:8"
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
        $validated = $request->validate([
            "email" => "required|email",
            "password" => "required|string|min:8"
        ]);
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
