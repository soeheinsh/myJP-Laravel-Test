<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SocialAuthController extends Controller
{
    public function redirectToGoogle($userType = 'user')
    {
        session(['auth_user_type' => $userType]);
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $userType = session('auth_user_type', 'user');
            
            $googleUser = Socialite::driver('google')->user();

            if ($userType === 'admin') {
                // For admin login, check if the user is an admin
                $adminUser = AdminUser::where('email', $googleUser->email)->first();

                if (!$adminUser) {
                    return redirect()->route('admin.login')
                        ->withErrors(['email' => '登録されている管理者メールアドレスのGoogleアカウントでログインをしてください']);
                }

                // Login as admin
                Auth::guard('admin')->login($adminUser);

                // Redirect to dashboard
                return redirect()->route('dashboard');
            } else {
                // For regular user login, check if user exists
                $existingUser = User::where('email', $googleUser->email)->first();

                if (!$existingUser) {
                    return redirect()->route('login')
                        ->withErrors(['email' => '登録されているメールアドレスのGoogleアカウントでログインをしてください']);
                }

                // Login the user
                Auth::login($existingUser);

                // Redirect to dashboard
                return redirect()->route('dashboard');
            }

        } catch (\Exception $e) {
            return redirect()->route(session('auth_user_type', 'user') === 'admin' ? 'admin.login' : 'login')
                ->withErrors(['error' => 'Google認証中にエラーが発生しました']);
        }
    }
}

