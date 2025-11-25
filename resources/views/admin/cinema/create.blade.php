@extends('template.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center my-3">Tambah Data Bioskop</h5>
        <form method="POST" action="{{ route('admin.cinemas.store') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-lable">Nama Bioskop</label>
                <input type="text" class="form-control" @error('name') is-invalid @enderror id="name" name="name">
            </div>
            <div class="mb-3">
                <label for="location" class="form-lable">Lokasi</label>
                <textarea id="location" cols="30" rows="5" class="form-control" @error('location') is-invalid @enderror name="location"></textarea>
                @error('location')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Tambah Data</button>
        </form>
    </div>
@endsection
