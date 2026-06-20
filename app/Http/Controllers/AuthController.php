<?php

namespace App\Http\Controllers;

use App\Http\Resources\AuthResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (User::where('email', '=', $request->email)->count() > 0) {
            if (Auth::attempt($request->only('email', 'password'))) {
                $user = Auth::user();
                $user['token'] = $user->createToken('main')->plainTextToken;

                return sendResponse('Login successful', new AuthResource($user), []);
            } else {
                return sendResponse('Password is incorrect.', [], [], 402);
            }
        } else {
            return sendResponse('No account found with this email.', [], [], 402);
        }
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();
        Auth::guard('web')->logout();
        return sendResponse("Logout Successfull", [], []);
    }
}
