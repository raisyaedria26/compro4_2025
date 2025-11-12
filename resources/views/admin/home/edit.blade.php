@extends('admin.app')
@section('title', 'Home Edit')
@section('content')
@if ($errors->any())
    @foreach ( $errors->all() as $error)
    <h1>{{ $error }}</h1>
    @endforeach
@endif
<form action="{{ route('homeadmin.update', $home->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label class="form-label">Image</label>
        <div>
            <img src="{{ asset('storage/'. $home->image) }}" width="120" alt="">
        </div><br>
        <input type="file" class="form-control" name="image" accept=".jpg,.png,.jpeg">
    </div>
    <div class="mb-2">
        <label for="" class="form-label">Subtitle</label>
        <input type="text" class="form-control" value="{{ $home->subtitle }}" name="subtitle">
    </div>
    <div class="mb-2">
        <label class="form-label">Title</label>
        <input type="text" class="form-control" value="{{ $home->title }}" name="title">
    </div>
    <div class="mb-2">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" id="" cols="30" rows="5">{{ trim( $home->description ) }}</textarea>
    </div>
    <button type="submit" class="btn btn-info">Changes</button>
    <a href="{{ url('homeadmin') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
