@extends("layouts.app")

@section("content")
<h1>ユーザー登録 - User Registration</h1>

<form method="POST" action="{{ route("user.store") }}">
    @csrf
    <div style="margin-bottom: 15px;">
        <label for="name">氏名 (Name):</label><br>
        <input type="text" id="name" name="name" value="{{ old("name") }}" required maxlength="20" style="width: 100%; padding: 8px;">
        @error("name")
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="email">メールアドレス (Email Address):</label><br>
        <input type="email" id="email" name="email" value="{{ old("email") }}" required maxlength="255" style="width: 100%; padding: 8px;">
        @error("email")
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="password">パスワード (Password):</label><br>
        <input type="password" id="password" name="password" required minlength="8" style="width: 100%; padding: 8px;">
        @error("password")
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="password_confirmation">パスワード確認 (Confirm Password):</label><br>
        <input type="password" id="password_confirmation" name="password_confirmation" required style="width: 100%; padding: 8px;">
    </div>
    
    <button type="submit" style="background-color: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer;">登録</button>
</form>
@endsection
