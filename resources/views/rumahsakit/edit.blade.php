@extends('layouts.app')

@section('title', 'Edit Data Rumah Sakit')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Data Rumah Sakit</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('rumahsakit.update', $rumahsakit->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_rumah_sakit" class="form-label">Nama Rumah Sakit</label>
                <input type="text" class="form-control" id="nama_rumah_sakit" name="nama_rumah_sakit" value="{{ $rumahsakit->nama_rumah_sakit }}" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $rumahsakit->alamat }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $rumahsakit->email }}" required>
            </div>
            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon" value="{{ $rumahsakit->telepon }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('rumahsakit.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection