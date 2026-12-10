<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class AdminAuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Validation Check
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Please fix the validation errors',
                'data' => [
                    'errors' => $validator->errors()
                ]
            ], 422);
        }

        // Check Login Credentials
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {

            $user = Auth::user();
            if($user->role != 'admin'){
                 return response()->json([
                'status' => false,
                'message' => 'You are not Acces This Page.',
                'data' => []
            ], 404);   
            }

            // Generate Sanctum Token
            $token = $user->createToken('token')->plainTextToken;

            // Success Response
            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $user->name,
                    'token' => $token
                ]
            ], 200);

        } else {

            return response()->json([
                'status' => false,
                'message' => 'Either email/password is incorrect.',
                'data' => []
            ], 401);
        }
    }
}