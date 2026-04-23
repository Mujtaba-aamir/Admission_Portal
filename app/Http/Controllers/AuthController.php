<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function ShowLoginPage()
    {
        return view('auth.login');
    }

    public function showRegisterPage()
    {
        return view('auth.register');
    }

    public function registerUser(Request $req)
    {
        $User = $req->validate([
            "name" => "required",
            "email" => "required|email|unique:users,email",
            "password" => "required|confirmed"
        ]);

        $User['password'] = Hash::make($User['password']);

        User::create($User);

        return redirect()->route("LoginPage");
    }

    public function loginUser(Request $req)
    {
        $Credential = $req->validate([
            "email" => "required|email",
            "password" => "required"
        ]);
        
        $user = User::where("email" , $Credential["email"])->first();
        if(!$user)
        {
            return back()->withErrors(["email" => "Email not Found"]);
        }

        if(!Hash::check($Credential["password"] , $user->password))
        {
            return back()->withErrors(["password" => "Incorrect Password"]);
        }

        Auth::login($user);
        return redirect()->route("DashboardPage");
    }

    public function showDashboardPage()
    {
        return view('portal.dashboardPage');
    }

    public function logoutUser()
    {
        Auth::logout();
        return redirect()->route("LoginPage");
    }
}