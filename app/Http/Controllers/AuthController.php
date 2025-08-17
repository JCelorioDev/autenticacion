<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthController extends Controller
{
    public function register(Request $request){

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:10|max:100',
            'role' => 'required|string|in:admin,user',
            'email' => 'required|string|email|min:10|max:50|unique:users',
            'password' => 'required|string|min:10|max:30|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $user = new User();
        $user->name = $request->name;
        $user->role = $request->role;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();

        return response()->json([
            'msj' => 'El usuario se creo correctamente'
        ], 201);

    }

    public function login (Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|min:10|max:100',
            'password' => 'required|string|min:10'
        ]);


        if ($validator->fails()) {
            return response->json(['error' => $validator->erros(), 422]);
        }

        $credentials = $request->only(['email', 'password']);

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'error' => 'Credenciales invalidas'
                ], 401);
            }

            return response()->json([
                'token' => $token
            ], 200);

        } catch (JWTException $e) {
             return response()->json([
                'msj' => 'Error al generar el token',
                'data' => $e,
                'error' => true
             ], 500);
        }
    }

    public function getUser(){
        $user = Auth::user();

        return response()->json([
            'msj' => 'Usuario encontrado',
            'data' => $user,
            'error' => false
        ], 200);
    }

    public function logout(){
        JWTAuth::invalidate(JWTAuth::getToken());
        return response()->json([
            'msj' => 'Cerraste sesion correctamente'
        ], 200);
    }
}
