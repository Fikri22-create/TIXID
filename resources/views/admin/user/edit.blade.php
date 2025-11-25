@extends('template.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center my-3">Edit Data staff</h5>
        <form method="POST" action="{{ route('admin.users.update', $user['id']) }}">
            @csrf
            {{-- mengubah method="POST" jadi put seperti route nya --}}
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama staff :</label>
                <input type="text" class="form-control @error ('name') is-invalid
                @enderror" id="name" name="name" value="{{ $user['name'] }}">
                @error('name')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email :</label>
                <input type="email" class="form-control @error ('email') is-invalid
                @enderror" id="email" name="email" value="{{ $user['email'] }}">
                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error ('password') is-invalid
                @enderror" id="password" name="password">
                @error('password')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Data</button>
        </form>
    </div>
@endsection
