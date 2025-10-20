<?php

namespace App\Http\Controllers;

use App\Models\User;
use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator as FacadesValidator;

class Authcontroller extends Controller
{
    public function register(Request $request) {
        // 1. setttup validator
        $validator = FacadesValidator::make($request->all(), [
            'name' => 'required|string|max:225',
            'email' => 'required|max:225|unique:users',
            'password' => 'required|min:8'
        ]);

        // 2. cekk validator
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 3. creatte user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        // 4. cek keberhasilan
        if ($user) {
            return response()->json([
                'succes' => true,
                'message' => 'User created succesfully',
                'data' => $user
            ], 201);
        }

        // 5. cekk gagal
        return response()->json([
            'succes' => false,
            'message' => 'User creation faild'
        ], 409); //conflict
    }

    public function login(Request $request) {
        // 1. Setup validator
        $validator = FacadesValidator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'reuired'
        ]);

        // 2. cekk validator
        if ($validator->fails()) {
            return response()->json($validator->errors(),422);
        }

        // 3. gett kredensial dari required
        $credentials = $request->only('email', 'password');

        // 4. cekk isfailed
        if (!$istoken = auth()->guard('api')->attempt($credentials)) {
            return response()->json([
                'succes' => false,
                'message' => 'Email atau password anda salah!'
            ], 401);
        }

        // 5. cek isSucces
        return response()->json([
            'success' => true,
            'message' => 'Login successfully',
            'user' => auth()->guard('api')->user(),
            'token' => $token,
        ], 200);

    }
}
