<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // 1. REGISTER API
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $validator->errors()], 422);
            }

            //  User Create
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => 'customer'
            ]);

            //  Token Generate
            $token = $user->createToken('API Token')->plainTextToken;

            return response()->json(['status' => true, 'message' => 'User created successfully', 'token' => $token, 'user' => $user], 201);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => 'Something went wrong', 'error' => $th->getMessage()], 500);
        }
    }


    // 2. LOGIN API
    public function login(Request $request)
    {
        try {
            // 🔹 Validation
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation Error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // 🔹 Credentials Check
            if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email & Password does not match',
                ], 401);
            }

            // 🔹 Find User & Generate Token
            $user = User::where('email', $request->email)->first();
            $token = $user->createToken('API Token')->plainTextToken;

            // 🔹 Success Response
            return response()->json([
                'status' => true,
                'message' => 'User logged in successfully',
                'token' => $token,
                'user' => $user
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $th->getMessage()
            ], 500);
        }
    }


    // 3. LOGOUT API
    public function logout(Request $request)
    {
        try {
            $request->user()->tokens()->delete();

            return response()->json([
                'status' => true,
                'message' => 'Logged out successfully',
            ], 200);
        } catch (\Exception $th) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
