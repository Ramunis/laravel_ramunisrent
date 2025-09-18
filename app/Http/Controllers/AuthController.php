<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Userprofiles;
use App\Models\Contracts;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\DB;



class AuthController extends Controller
{
     public function register(Request $request)
    {

      DB::transaction(function () use ($request): void {
      $user = User::create([
          'name' => $request->input('name'),
          'email' => $request->input('email'),
          'password'=> Hash::make($request->input('password'))
      ]);
      
      $userprofile = Userprofiles::create([
          'email' => $request->input('email'),
          'name' => $request->input('name'),
          'surname' => $request->input('surname'),
          'city' => $request->input('city'),
          'phone' => $request->input('phone')
      ]);

    //$user->roles()->attach(Role::where('name', 'general')->first());
     });

      return response([
                'message'=>'Register success!'
            ],status: Response::HTTP_OK);
    }

    public function login(Request $request)
    {
       if (!Auth::attempt($request->only('email','password'))) {
            return response([
                'message'=>'Invalid credentils!'
            ],status: Response::HTTP_UNAUTHORIZED);
       }

       $user = Auth::user();

       $token = $user->createToken('token')->plainTextToken;

       $cookie = cookie('jwt',$token,60);

       return response([
        'username' => $user->email,
        'name' => $user->name,
        'token'=>$token
       ])->withCookie($cookie);
    }

    public function user()
    {
        return Auth::user();
    }

    public function userdata()
    {
        $user = Auth::user()->email;

        $userdata = Userprofiles::where('email', $user)
            ->get();

        return $userdata;
    }


    public function logout(Request $request)
    {
       $cookie = Cookie::forget('jwt');

        return response([
        'message' => 'success exit'
       ])->withCookie($cookie);
    }
}
