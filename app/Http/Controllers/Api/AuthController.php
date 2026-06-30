<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
        'username' => 'required',
        'password' => 'required',
        ]);
        
        
        $user = User::where('username', $request->username)->first();
        
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
            'username' => ['The provided credentials do not match our records.'],
            ]);
        }
        
     
        $driver = Driver::where('user_id', $user->id)->first();
        
        $token = $user->createToken('api-token')->plainTextToken;
        
        return response()->json([
        'user' => $user,
        'token' => $token,
        'driver_id' => $driver ? $driver->id : null, 
        ]);
    }
    
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json(['message' => 'Successfully logged out']);
    }
    
    
}
