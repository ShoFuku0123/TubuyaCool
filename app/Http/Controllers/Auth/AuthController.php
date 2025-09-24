<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ログイン画面表示
    public function showLogin()
    {
        return view('auth.login');
    }
    
    // 登録画面表示
    public function showRegister()
    {
        return view('auth.register');
    }
    
    // ログイン処理
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', 'ログインしました！');
        }
        
        return back()->withErrors([
            'email' => 'メールアドレスまたはパスワードが間違っています。'
        ])->onlyInput('email');
    }
    
    // 登録処理
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)],
            'username' => 'required|string|max:255'
        ]);
        
        $user = User::create([
            'name' => $request->username, // nameカラムにusernameを保存
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'username' => $request->username
        ]);
        
        Auth::login($user);
        
        return redirect()->route('home')->with('success', 'アカウントを作成しました！');
    }
    
    // ログアウト処理
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home')->with('success', 'ログアウトしました。');
    }
}