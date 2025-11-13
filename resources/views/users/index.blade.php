@extends("layouts.app")

@section("content")
<h1>ユーザー管理 - User Management</h1>

@if(session("success"))
    <div style="color: green; margin-bottom: 15px;">{{ session("success") }}</div>
@endif

<a href="{{ route("user.register") }}" style="background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; margin-bottom: 15px; display: inline-block;">ユーザー登録</a>

<table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #ddd; padding: 8px;">氏名</th>
            <th style="border: 1px solid #ddd; padding: 8px;">メールアドレス</th>
            <th style="border: 1px solid #ddd; padding: 8px;">操作</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
        <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">{{ $user->name }}</td>
            <td style="border: 1px solid #ddd; padding: 8px;">{{ $user->email }}</td>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                <form method="POST" action="{{ route("user.destroy", $user->id) }}" style="display: inline;" onsubmit="return confirm("削除しますか？");">
                    @csrf
                    @method("DELETE")
                    <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; margin: 0; font: inherit;">削除</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" style="border: 1px solid #ddd; padding: 8px; text-align: center;">ユーザーがいません</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
