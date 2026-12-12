<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業を登録</title>
</head>
<body>
    <h1>授業を登録</h1>

    <form method="POST" action="/entries">
        @csrf

        <div>
            <label for="day">曜日</label>
            <select id="day" name="day">
                <option value="1" {{ old('day') == '1' ? 'selected' : '' }}>月</option>
                <option value="2" {{ old('day') == '2' ? 'selected' : '' }}>火</option>
                <option value="3" {{ old('day') == '3' ? 'selected' : '' }}>水</option>
                <option value="4" {{ old('day') == '4' ? 'selected' : '' }}>木</option>
                <option value="5" {{ old('day') == '5' ? 'selected' : '' }}>金</option>
            </select>
            @error('day')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="period">時限</label>
            <select id="period" name="period">
                <option value="1" {{ old('period') == '1' ? 'selected' : '' }}>1限</option>
                <option value="2" {{ old('period') == '2' ? 'selected' : '' }}>2限</option>
                <option value="3" {{ old('period') == '3' ? 'selected' : '' }}>3限</option>
                <option value="4" {{ old('period') == '4' ? 'selected' : '' }}>4限</option>
                <option value="5" {{ old('period') == '5' ? 'selected' : '' }}>5限</option>
                <option value="6" {{ old('period') == '6' ? 'selected' : '' }}>6限</option>
            </select>
            @error('period')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="title">授業名</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}">
            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="room">教室</label>
            <input id="room" name="room" type="text" value="{{ old('room') }}">
            @error('room')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">登録する</button>
    </form>

    <a href="/entries">一覧へ戻る</a>
</body>
</html>
