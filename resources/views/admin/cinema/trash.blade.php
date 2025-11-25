@extends('template.app')

@section('content')
    <div class="container my-3">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary">kembali</a>
        </div>

    </div>
    <h3 class="my-3">jadwal sampah</h3>
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Nama bioskop</th>
            <th>Alamat</th>
            <th>aksi</th>
        </tr>
        @foreach ($cinemaTrash as $key => $cinema)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $cinema->name }}</td>
                <td>{{ $cinema->location }}</td>
                <td class="d-flex">
                    <form action=" {{ route('admin.cinemas.restore', $cinema->id)}}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-danger ms-2" >kembalikan</button>
                    </form>
                    <form action=" {{ route('admin.cinemas.delete_permanent',  $cinema->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger ms-2">hapus permanen</button>
                    </form>
                </td>

                <td class="d-flex">
        @endforeach
    </table>
</div>
@endsection
