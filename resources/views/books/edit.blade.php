<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل كتاب</title>
</head>
<body>
    <h2>تعديل كتاب</h2>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>اسم الكتاب:</label><br>
        <input type="text" name="title" value="{{ $book->title }}"><br><br>

        <label>اسم المؤلف:</label><br>
        <input type="text" name="author" value="{{ $book->author }}"><br><br>

        <label>سنة النشر:</label><br>
        <input type="number" name="year_published" value="{{ $book->year_published }}"><br><br>

        <button type="submit">حفظ التعديلات</button>
    </form>

    <br>
    <a href="{{ route('books.index') }}">رجوع</a>
</body>
</html>