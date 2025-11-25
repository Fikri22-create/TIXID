@extends('template.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center my-3">Buat data staff</h5>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-lable">Nama Lengkap</label>
                <input type="text" class="form-control" @error('name') is-invalid @enderror id="name" name="name">
            </div>
            <div class="mb-3">
                <label for="email" class="form-lable">Email</label>
                <input type="email" class="form-control" @error('email') is-invalid @enderror id="email" name="email">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-lable">Password</label>
                <input type="password" class="form-control" @error('password') is-invalid @enderror id="password" name="password">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Tambah Data</button>
        </form>
    </div>
@endsection
