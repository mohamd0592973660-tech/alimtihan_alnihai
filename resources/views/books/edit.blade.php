@extends('layouts.app')

@section('content')
<div class="container">
    <h1>تعديل كتاب</h1>
    <form action="{{ url('/books/update/'.$book->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>العنوان</label>
            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
        </div>
        <div class="mb-3">
            <label>المؤلف</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
        </div>
        <div class="mb-3">
            <label>السنة</label>
            <input type="number" name="year_published" class="form-control" value="{{ $book->year_published }}" required>
        </div>
        <button type="submit" class="btn btn-success">حفظ التغييرات</button>
    </form>
</div>
@endsection