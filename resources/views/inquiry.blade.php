@extends("layouts.app")

@section("content")
<h1>お問い合わせ - Inquiry</h1>

@if(session("success"))
    <div style="color: green; margin-bottom: 15px;">{{ session("success") }}</div>
@endif

<form method="POST" action="{{ route("inquiry.submit") }}">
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
        <label for="content">本文 (Content):</label><br>
        <textarea id="content" name="content" required maxlength="200" style="width: 100%; padding: 8px; height: 100px;">{{ old("content") }}</textarea>
        @error("content")
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" style="background-color: #ffc107; color: black; padding: 10px 20px; border: none; cursor: pointer;">送信</button>
</form>
@endsection
