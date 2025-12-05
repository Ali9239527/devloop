<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\User;
class AuthController extends Controller
{

    public function loginPage()
    {
        if(Auth::check())
        {
            if(auth()->user()->hasRole('admin'))
            {
                return redirect()->route('admin.dashboard');
            }
           elseif(auth()->user()->hasRole('user'))
            {
                return redirect()->route('user.dashboard');
            }
        }
        return view('main.auth.login');
    }
    public function registerPage()
    {
        return view('main.auth.register');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|exists:users,email',
            'password'=>'required',
        ]);

        $credentials=[
            'email'=>$request->email,
            'password'=>$request->password,
        ];

        if(Auth::attempt($credentials))
        {
            if(auth()->user()->hasRole('admin'))
            {
                return redirect()->route('admin.dashboard');
            }
           elseif(auth()->user()->hasRole('user'))
            {
                return redirect()->route('user.dashboard');
            }
            else
            {
                return back()->with('error','Something went wrong!');
            }

        }
        else{
            return back()->with('error','Credentials do not match!');
        }
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'user_name'=>'required|unique:users,user_name',
            'email'=>'required|unique:users,email',
            'password'=>'required',
        ]);

        $user=User::create($request->all());
        $user->assignRole('user');
        Auth::login($user);
        return redirect()->route('user.dashboard')->with('success','Registration successful! Please login.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('dashboard.loginPage');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        if ($request->filled('password')) {
            $user->password = $request->password;
        }
        $user->save();

        return redirect()->route('user.dashboard')->with('success', 'Profile updated successfully.');
    }
}
