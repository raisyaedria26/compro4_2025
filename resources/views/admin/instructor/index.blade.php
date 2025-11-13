@extends('admin.app')
@section('title', 'Instructor')
@section('content')
<div class="table-responsive">
    <div class="d-flex justify-content-end">
        <a href="{{route ('instructoradmin.create')}}" class="btn btn-info my-2">Add</a>
    </div>
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Image</th>
                <th>Sosmed</th>
                <th>Sosmed url</th>
                <th>Name</th>
                <th>Major</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($instructor as $index => $i)
            <tr>
                <td><img src="{{asset('storage/' . $i->photo)}}" width="120" alt=""></td>
                <td>
                    <ul>
                        @php
                            $instructor = $i->sosmed ?? [];
                        @endphp
                        @foreach ($i->sosmed as $r)
                        <li>{{ $r }}</li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    <ul>
                        @php
                            $i_urls = $i->sosmed_urls ?? [];
                        @endphp
                        @foreach ($i_urls as $r_url)
                        <li>{{ $r_url }}</li>
                        @endforeach
                    </ul>
                </td>
                <td>{{ $i->name }}</td>
                <td>{{ $i->major }}</td>
                <td><a href="{{ route ('instructoradmin.edit', $i->id) }}" class="btn btn-outline-warning">Edit</a>
                    <form class="d-inline" method="post" action="{{ route ('instructoradmin.destroy', $i->id) }}" onsubmit="return confirm('r u sure wanna delete?')">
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
