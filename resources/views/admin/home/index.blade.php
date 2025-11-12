@extends('admin.app')
@section('title', 'Home Menu')
@section('content')
<div class="table-responsive">
    <div class="d-flex justify-content-end">
        <a href="{{route ('homeadmin.create')}}" class="btn btn-info my-2">Add</a>
    </div>
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Image</th>
                <th>Subtitle</th>
                <th>Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($homes as $index => $v)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><img src="{{asset('storage/' . $v->image)}}" width="120" alt=""></td>
                <td>{{ $v->subtitle }}</td>
                <td>{{ $v->title }}</td>
                <td><a href="{{ route ('homeadmin.edit', $v->id) }}" class="btn btn-outline-warning">Edit</a>
                    <form class="d-inline" method="post" action="{{ route ('homeadmin.destroy', $v->id) }}" onsubmit="return confirm('r u sure wanna delete?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
