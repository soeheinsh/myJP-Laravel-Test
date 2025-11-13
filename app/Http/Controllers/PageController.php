<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Mail\InquiryMail;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    public function register()
    {
        return view('register');
    }

    public function inquiry()
    {
        return view('inquiry');
    }

    public function user()
    {
        return view('user');
    }
    
    public function inquirySubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'content' => 'required|string|max:200'
        ], [
            'name.required' => '氏名を入力してください',
            'name.max' => '氏名は20文字以内で入力してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスは正しい形式で入力してください',
            'email.max' => 'メールアドレスは255文字以内で入力してください',
            'content.required' => '本文を入力してください',
            'content.max' => '本文は200文字以内で入力してください'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        // Send email to the user who submitted the inquiry
        Mail::to($request->email)->send(new InquiryMail($request->name, $request->content));
        
        // Send email to the inquiry manager
        Mail::to('inquiry@mail.test')->send(new InquiryMail($request->name, $request->content));

        return redirect()->back()->with('success', 'お問い合わせを送信しました！');
    }
}

