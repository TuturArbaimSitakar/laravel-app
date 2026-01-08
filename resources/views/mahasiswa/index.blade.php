@extends('layouts.app')

@section('content')

<h2>Mahasiswa</h2>

<a href="{{ url('mahasiswa/create') }}" class="btn btn-primary mb-3">Tambah Data</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rows as $row)
        <tr>
            <td>{{ $row->mahasiswa_nim}}</td>
            <td>{{ $row->mahasiswa_nama}}</td>
            <td>{{ $row->mahasiswa_alamat}}</td>
            <td>
                <a href="{{ url('mahasiswa/' . $row->mahasiswa_id . '/edit') }}"
                    class="btn btn-primary btn-sm">Edit</a>

                <form action="{{ url('mahasiswa/'. $row->mahasiswa_id)}}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach

    </tbody>
</table>
@endsection