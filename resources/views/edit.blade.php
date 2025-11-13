@extends("layouts.app")

@section("content")
<h1>データ編集 - Data Edit</h1>

<form method="POST" action="{{ route("data.update", $data->id) }}" id="editForm">
    @csrf
    @method("PUT")
    <div style="margin-bottom: 15px;">
        <label for="title">タイトル (Title):</label><br>
        <input type="text" id="title" name="title" value="{{ old("title", $data->title) }}" required maxlength="20" style="width: 100%; padding: 8px;">
        @error("title")
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="category">カテゴリ (Category):</label><br>
        <select id="category" name="category" required style="width: 100%; padding: 8px;">
            <option value="">選択してください</option>
            <option value="カテゴリ１" {{ old("category", $data->category) == "カテゴリ１" ? "selected" : "" }}>カテゴリ１</option>
            <option value="カテゴリ２" {{ old("category", $data->category) == "カテゴリ２" ? "selected" : "" }}>カテゴリ２</option>
            <option value="カテゴリ３" {{ old("category", $data->category) == "カテゴリ３" ? "selected" : "" }}>カテゴリ３</option>
        </select>
        @error("category")
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="content">本文 (Content):</label><br>
        <textarea id="content" name="content" required maxlength="200" style="width: 100%; padding: 8px; height: 100px;">{{ old("content", $data->content) }}</textarea>
        @error("content")
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer;">編集</button>
</form>

<script>
document.getElementById("editForm").addEventListener("submit", function(e) {
    if(!confirm("データを更新します。よろしいですか？")) {
        e.preventDefault();
    }
});
</script>
@endsection
