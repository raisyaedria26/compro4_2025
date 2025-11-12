@extends('admin.app')
@section('title', 'About')
@section('content')
<div class="table-responsive">
    <div class="d-flex justify-content-end">
        <a href="{{route ('aboutadmin.create')}}" class="btn btn-info my-2">Add</a>
    </div>
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Image</th>
                <th>Title</th>
                <th>Features</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($abouts as $index => $s)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><img src="{{asset('storage/' . $s->image)}}" width="120" alt=""></td>
                <td>{{ $s->title }}</td>
                <td>
                    <ul>
                        @foreach ($s->features as $a)
                        <li>{{ $a }}</li>

                        @endforeach
                    </ul>
                </td>
                <td><a href="{{ route ('aboutadmin.edit', $s->id) }}" class="btn btn-outline-warning">Edit</a>
                    <form class="d-inline" method="post" action="{{ route ('aboutadmin.destroy', $s->id) }}" onsubmit="return confirm('r u sure wanna delete?')">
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
