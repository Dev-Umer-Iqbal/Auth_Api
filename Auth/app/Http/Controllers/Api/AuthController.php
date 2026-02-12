<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Naya User (Lisa ya koi B2B Client) banane ke liye
    public function register(Request $request)
    {
        $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
    ]);


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Token banana taake user login reh sake
        

        return response()->json([
            'message' => 'Account created successfully! Please login to continue.',
        ], 201);
    }

    // Login karne ke liye
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid login details'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login success!',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }


    public function logout(Request $request)
{
    // User ka maujooda token delete karna
    $request->user()->tokens()->delete();

    return response()->json([
        'message' => 'Successfully logged out!.'
    ]);
}


// 1. Login User ka data dikhane ke liye (Fetch Profile)
public function profile(Request $request)
{
    return response()->json([
        'user' => $request->user()
    ]);
}

// 2. User ka data update karne ke liye (Update)
public function update(Request $request)
{
    $user = $request->user();

    $request->validate([
        'name' => 'string|max:255',
        'email' => 'string|email|max:255|unique:users,email,' . $user->id,
    ]);

    $user->update($request->only('name', 'email'));

    return response()->json([
        'message' => 'Profile updated successfully!',
        'user' => $user
    ]);
}

// 3. Account delete karne ke liye (Delete)
public function destroy(Request $request)
{
    $user = $request->user();
    
    // Tokens delete karein phir user
    $user->currentAccessToken()->delete();
    $user->delete();

    return response()->json([
        'message' => 'Account deleted successfully!'
    ]);
}



}