@extends('admin.app')
@section('title', 'Edit About')
@section('content')
@if ($errors->any())
    @foreach ( $errors->all() as $error)
    <h1>{{ $error }}</h1>
    @endforeach
@endif
<form action="{{ route ('aboutadmin.update', $about->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label class="form-label">Image</label>
        <div>
            <img src="{{ asset('storage/'.$about->image) }}" width="120" alt="">
        </div><br>
        <input type="file" class="form-control" name="image" accept=".jpg,.png,.jpeg">
    </div>
    <div class="mb-2">
        <label class="form-label">Title</label>
        <input type="text" class="form-control" name="title" value="{{ $about->title }}">
    </div>
    <div class="mb-2">
        <label for="" class="form-label">Features</label>
            {{-- <div class="div-feature-item d-flex w-50"> --}}
                <input type="text" class="form-control" data-role="tagsinput" value="{{ implode(',', $about->features) }}" name="features" placeholder="Input Feature here">
                {{-- <button type="button" class="removeFeature btn btn-outline-danger">Remove</button>
                <button type="button" class="btn btn-outline-info" id="addFeature">Add</button> --}}
            {{-- </div> --}}
    </div>
    <div class="mb-2">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" id="" cols="30" rows="5">{{ $about->description }}</textarea>
    </div>
    <button type="submit" class="btn btn-info" id="addFeature">Changes</button>
    <a href="{{ url ('aboutadmin') }}" class="btn btn-secondary">Back</a>
</form>

{{-- <script>
    const wrapper = document.querySelector('#featurewrap');
    const addBtn = document.querySelector('#addFeature');

    addBtn.addEventListener('click', function () {
        const newInpt = document.createElement('div');
        newInpt.classList.add('feature-item');
        newInpt.innerHTML = `
        <br><input type="text" class="form-control feature w-50 d-inline" placeholder="Input Feature here">
                <button type="button" class="removeFeature btn btn-danger">Remove</button>
        `;
        wrapper.appendChild(newInpt);
    });

    wrapper.addEventListener('click', function (e) {
        if(e.target.classList.contains('removeFeature')) {
            e.target.parentElement.remove();
        }

    });
</script> --}}
@endsection
