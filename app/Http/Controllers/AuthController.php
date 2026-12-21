<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
         //dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required|email:rfc, dns',
            'password' => 'required|string|min:8|max:15'

        ]);

        if ($validator->fails()) {
            $message = [
                'error' => $validator->errors(),
                'status' => 422
            ];
            return response()->json(['error' => $message['error'], 'status' => $message['status']], 422);
        } else {

            $credentials = [
                'email' => $request->email,
                'password' => $request->password
            ];
            if (!Auth::attempt($credentials)) {
                return response->json([
                    'status' => 401,
                    'message' => 'Please check the credentials'
                ], 401);
            } else {

                $user = Auth::user();

                $token = $user->createToken('auth_token')->plainTextToken;

                return response()->json([
                    'message' => 'Login successful',
                    'data' => [
                        'user' => $user,
                        'token' => $token
                    ]
                ], 200);


            }
        }
    

    }
}
