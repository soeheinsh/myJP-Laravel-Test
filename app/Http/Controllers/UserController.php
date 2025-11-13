<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        // Check if the current authentication is admin
        if (!Auth::guard('admin')->check()) {
            // Non-admin users should be redirected
            return redirect()->route('dashboard');
        }
        
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        // Check if the current authentication is admin
        if (!Auth::guard('admin')->check()) {
            // Non-admin users should be redirected
            return redirect()->route('dashboard');
        }
        
        return view('users.create');
    }

    public function store(Request $request)
    {
        // Check if the current authentication is admin
        if (!Auth::guard('admin')->check()) {
            // Non-admin users should be redirected
            return redirect()->route('dashboard');
        }
        
        $request->validate([
            'name' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/'
        ], [
            'name.required' => '氏名を入力してください',
            'name.max' => '氏名は20文字以内で入力してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスは正しい形式で入力してください',
            'email.max' => 'メールアドレスは255文字以内で入力してください',
            'email.unique' => 'このメールアドレスは既に使用されています',
            'password.required' => 'パスワードを入力してください',
            'password.min' => 'パスワードは8文字以上で入力してください',
            'password.regex' => 'パスワードは英大文字、英小文字、数字を必ず含めてください'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user')->with('success', 'ユーザーが登録されました！');
    }

    public function destroy($id)
    {
        // Check if the current authentication is admin
        if (!Auth::guard('admin')->check()) {
            // Non-admin users should be redirected
            return redirect()->route('dashboard');
        }
        
        $user = User::findOrFail($id);
        
        // Don't allow deleting the current user
        if ($user->id == auth()->id()) {
            return redirect()->route('user')->with('error', '自分自身を削除することはできません。');
        }
        
        $user->delete();
        
        return redirect()->route('user')->with('success', 'ユーザーが削除されました！');
    }
}
