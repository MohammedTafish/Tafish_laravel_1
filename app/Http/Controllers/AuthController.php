<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
    
        // بيانات ثابتة
        if ($request->email === 'admin' && $request->password === '123456') {
    
            session([
                'user_id' => 1,
                'user_name' => 'Admin',
            ]);
    
            return redirect()->route('books.index');
        }
    
        return redirect()->back()->with('error', 'بيانات الدخول غير صحيحة');
    }
}