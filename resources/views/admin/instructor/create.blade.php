@extends('admin.app')
@section('title', 'Instructor Create')
@section('content')
@if ($errors->any())
    @foreach ( $errors->all() as $error)
    <h1>{{ $error }}</h1>
    @endforeach
@endif
<form action="{{ route ('instructoradmin.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-2">
        <label class="form-label">Image</label>
        <input type="file" class="form-control" name="photo" accept=".jpg,.png,.jpeg">
    </div>
    <div class="mb-2">
        <label for="" class="form-label">Sosmed</label>
                <input type="text" class="form-control" data-role="tagsinput" name="sosmed" placeholder="Input Sosmed here">
    </div>
    <div class="mb-2">
        <label for="" class="form-label">Sosmed Urls</label>
                <input type="text" class="form-control" data-role="tagsinput" name="sosmed_urls" placeholder="Input url here">
    </div>
    <div class="mb-2">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" name="name">
    </div>
    <div class="mb-2">
        <label class="form-label">Major</label>
        <input type="text" class="form-control" name="major">
    </div>
    <button type="submit" class="btn btn-info" id="addFeature">Add</button>
    <a href="{{ url ('instructoradmin') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
