@extends('admin.app')
@section('title', 'Home Create')
@section('content')
@if ($errors->any())
    @foreach ( $errors->all() as $error)
    <h1>{{ $error }}</h1>
    @endforeach
@endif
<form action="{{ route ('homeadmin.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-2">
        <label class="form-label">Image</label>
        <input type="file" class="form-control" name="image" accept=".jpg,.png,.jpeg">
    </div>
    <div class="mb-2">
        <label for="" class="form-label">Subtitle</label>
        <input type="text" class="form-control" name="subtitle">
    </div>
    <div class="mb-2">
        <label class="form-label">Title</label>
        <input type="text" class="form-control" name="title">
    </div>
    <div class="mb-2">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" id="" cols="30" rows="5"></textarea>
    </div>
    <button type="submit" class="btn btn-info">Add</button>
    <a href="{{ url('homeadmin') }}" class="btn btn-secondary">Back</a>
</form>
@endsection