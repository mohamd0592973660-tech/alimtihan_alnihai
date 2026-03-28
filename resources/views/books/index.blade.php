@extends('layouts.app')

@section('content')
<div class="container">
    <h1>الكتب</h1>
    <a href="{{ url('/books/create') }}" class="btn btn-primary mb-3">أضف كتاب جديد</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>العنوان</th>
                <th>المؤلف</th>
                <th>السنة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->year_published }}</td>
                <td>
                    <a href="{{ url('/books/edit/'.$book->id) }}" class="btn btn-warning">تعديل</a>
                    <a href="{{ url('/books/delete/'.$book->id) }}" class="btn btn-danger">حذف</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection