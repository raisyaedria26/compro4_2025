@extends('admin.app')
@section('title', 'Edit Instructor')
@section('content')
@if ($errors->any())
    @foreach ( $errors->all() as $error)
    <h1>{{ $error }}</h1>
    @endforeach
@endif
<form action="{{ route ('instructoradmin.update', $instructor->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label class="form-label">Image</label>
        <div>
            <img src="{{ asset('storage/'.$instructor->photo) }}" width="120" alt="">
        </div><br>
        <input type="file" class="form-control" name="photo" accept=".jpg,.png,.jpeg">
    </div>
    <div class="mb-2">
        <label class="form-label">sosmed</label>
        <input type="text" class="form-control" name="sosmed" data-role="tagsinput" value="{{ implode(',', $instructor->sosmed) }}">
    </div>
    <div class="mb-2">
        <label for="" class="form-label">Sosmed Urls</label>
                <input type="text" class="form-control" data-role="tagsinput" name="sosmed_urls" placeholder="Input url here">
    </div>
    <div class="mb-2">
        <label class="form-label">name</label>
        <input type="text" class="form-control" name="name" value="{{ $instructor->name }}">
    </div>
    <div class="mb-2">
        <label class="form-label">major</label>
        <input type="text" class="form-control" name="major" value="{{ $instructor->major }}">
    </div>
    <button type="submit" class="btn btn-info" id="addFeature">Changes</button>
    <a href="{{ url ('instructoradmin') }}" class="btn btn-secondary">Back</a>
</form>

@endsection
