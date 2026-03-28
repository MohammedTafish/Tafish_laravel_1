<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>عرض الكتب</title>
</head>
<body>
    <h2>قائمة الكتب</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('books.create') }}">إضافة كتاب جديد</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>#</th>
            <th>العنوان</th>
            <th>المؤلف</th>
            <th>سنة النشر</th>
            <th>العمليات</th>
        </tr>

        @foreach($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->year_published }}</td>
                <td>
                    <a href="{{ route('books.edit', $book->id) }}">تعديل</a>

                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">حذف</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>