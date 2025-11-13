@extends("layouts.app")

@section("content")
<h1>データ一覧 - Data List</h1>

@if(session("success"))
    <div style="color: green; margin-bottom: 15px;">{{ session("success") }}</div>
@endif

<a href="{{ route("export.csv") }}" style="background-color: #17a2b8; color: white; padding: 10px 15px; text-decoration: none; margin-bottom: 15px; display: inline-block;">CSV出力</a>

<table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #ddd; padding: 8px;">タイトル</th>
            <th style="border: 1px solid #ddd; padding: 8px;">カテゴリ</th>
            <th style="border: 1px solid #ddd; padding: 8px;">本文</th>
            <th style="border: 1px solid #ddd; padding: 8px;">操作</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dataList as $data)
        <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">{{ $data->title }}</td>
            <td style="border: 1px solid #ddd; padding: 8px;">{{ $data->category }}</td>
            <td style="border: 1px solid #ddd; padding: 8px;">{{ $data->content }}</td>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                <a href="{{ route("data.edit", $data->id) }}" style="color: #007bff; text-decoration: none; margin-right: 10px;">編集</a>
                
                <form method="POST" action="{{ route("data.destroy", $data->id) }}" style="display: inline;" onsubmit="return confirm("削除しますか？");">
                    @csrf
                    @method("DELETE")
                    <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; margin: 0; font: inherit;">削除</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="border: 1px solid #ddd; padding: 8px; text-align: center;">データがありません</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
