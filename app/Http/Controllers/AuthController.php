<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Usert;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function registrasi (Request $request){

        $validator = Validator::make($request->all(),[
             'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'no_telp' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        if($validator->fails()) return response()->json($validator->errors(), 422);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'password' => Hash::make($request->password),
        ]);
        
        // $token = JWTAuth::fromUser($user);

        return response()->json(compact('user'));
        
    }

    public function login (Request $request){
        
        $credentials = $request->only('email','password');

        if(!$token = JWTAuth::attempt($credentials)){
            return response()->json(['error'=> 'email dan password salah'],401);
        }

        return response()->json([
        'access_token' => $token,
        'token_type' => 'bearer',
        'expires_in' => JWTAuth::factory()->getTTL() * 60,
    ]);
    }

        public function index()
    {
        // return response()->json(auth()->user());
          return response()->json(User::all(), 200);
    }

    public function logout(){
        auth()->logout();
        return response()->json(['message'=> 'Berhasil Logout']);
    }


     public function refresh()
    {
        try {
        $newToken = JWTAuth::refresh(JWTAuth::getToken());

        return response()->json([
            'token' => $newToken
        ]);
    } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
        return response()->json(['error' => 'Invalid token'], 401);
    }
    }
}