@extends('layouts.app')

@section('content')
<div class="container">
    <h1>إضافة كتاب جديد</h1>
    <form action="{{ url('/books/store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>العنوان</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>المؤلف</label>
            <input type="text" name="author" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>السنة</label>
            <input type="number" name="year_published" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">إضافة</button>
    </form>
</div>
@endsection