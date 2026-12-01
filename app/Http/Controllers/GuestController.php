<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class GuestController extends Controller
{
    public function login()
    {
        return view("login");
    }


    public function loginPost(Request $request)
    {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        $employee=User::with([
            "employee"
        ])->where("email",$request->email)
        ->first();
     if ($employee->employee->employment_status != "active") {

    return redirect()->back()->with(
        "error",
        "Your Account is {$employee->employee->employment_status}. You cannot login."
    );
}

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();
            $messagecount=Message::where("sender_id",'!=',auth::id())
            ->where("receiver_id",auth::id())
            ->where("delete_for_everyone",true)
            ->where("is_read",false)->count();


            return redirect('/')->with("messagecount",$messagecount);
        }

        return redirect()->back()->with("error","invalid Email / Password.");
    }
    public function logout(Request $request)
    {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route("login");
    }



}
