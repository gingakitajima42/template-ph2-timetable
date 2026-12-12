<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業を編集</title>
</head>
<body>
    <h1>授業を編集</h1>

    <p>曜日：{{ [1 => '月', 2 => '火', 3 => '水', 4 => '木', 5 => '金'][$entry->day] ?? $entry->day }}</p>
    <p>時限：{{ $entry->period }}限</p>

    <form method="POST" action="/entries/{{ $entry->id }}">
        @csrf
        @method('PUT')

        <div>
            <label for="title">授業名</label>
            <input id="title" name="title" type="text"
                   value="{{ old('title', $entry->title) }}">
            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="room">教室</label>
            <input id="room" name="room" type="text"
                   value="{{ old('room', $entry->room) }}">
            @error('room')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">保存する</button>
    </form>

    <a href="/entries">一覧へ戻る</a>
</body>
</html>
