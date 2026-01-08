@extends('layouts.app')

@section('content')

    <h2>Tambah Mahasiswa</h2>

    <form action="{{ url('mahasiswa/' . $row->mahasiswa_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="mahasiswa_nim" class="form-label fw-bold">NIM</label>
            <input type="text" class="form-control" name="mahasiswa_nim" id="mahasiswa_nim" value="{{$row->mahasiswa_nim}}" required>
        </div>
        <div class="mb-3">
            <label for="mahasiswa_nama" class="form-label fw-bold">Nama</label>
            <input type="text" class="form-control" name="mahasiswa_nama" id="mahasiswa_nama" value="{{$row->mahasiswa_nama}}" required>
        </div>
        <div class="mb-3">
            <label for="mahasiswa_alamat" class="form-label fw-bold">Alamat</label>
            <input type="text" class="form-control" name="mahasiswa_alamat" id="mahasiswa_alamat" value="{{$row->mahasiswa_alamat}}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
    @endsection
