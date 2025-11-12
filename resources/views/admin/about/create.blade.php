@extends('admin.app')
@section('title', 'About Create')
@section('content')
@if ($errors->any())
    @foreach ( $errors->all() as $error)
    <h1>{{ $error }}</h1>
    @endforeach
@endif
<form action="{{ route ('aboutadmin.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-2">
        <label class="form-label">Image</label>
        <input type="file" class="form-control" name="image" accept=".jpg,.png,.jpeg">
    </div>
    <div class="mb-2">
        <label class="form-label">Title</label>
        <input type="text" class="form-control" name="title">
    </div>
    <div class="mb-2">
        <label for="" class="form-label">Features</label>
            {{-- <div class="div-feature-item d-flex w-50"> --}}
                <input type="text" class="form-control" data-role="tagsinput" name="features" placeholder="Input Feature here">
                {{-- <button type="button" class="removeFeature btn btn-outline-danger">Remove</button>
                <button type="button" class="btn btn-outline-info" id="addFeature">Add</button> --}}
            {{-- </div> --}}
    </div>
    <div class="mb-2">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" id="" cols="30" rows="5"></textarea>
    </div>
    <button type="submit" class="btn btn-info" id="addFeature">Add</button>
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
