<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة كتاب</title>
</head>
<body>
    <h2>إضافة كتاب</h2>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label>اسم الكتاب:</label><br>
        <input type="text" name="title"><br><br>

        <label>اسم المؤلف:</label><br>
        <input type="text" name="author"><br><br>

        <label>سنة النشر:</label><br>
        <input type="number" name="year_published"><br><br>

        <button type="submit">إضافة</button>
    </form>

    <br>
    <a href="{{ route('books.index') }}">عرض الكتب</a>
</body>
</html>