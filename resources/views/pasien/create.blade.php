@extends('layouts.app')

@section('title', 'Tambah Data Pasien')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Tambah Data Pasien</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('pasien.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_pasien" class="form-label">Nama Pasien</label>
                <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" required>
            </div>
            <div class="mb-3">
                <label for="no_telpon" class="form-label">No. Telepon</label>
                <input type="text" class="form-control" id="no_telpon" name="no_telpon" required>
            </div>
            <div class="mb-3">
                <label for="rumah_sakit_id" class="form-label">Rumah Sakit</label>
                <select class="form-select" id="rumah_sakit_id" name="rumah_sakit_id" required>
                    <option value="">-- Pilih Rumah Sakit --</option>
                    @foreach($rumahsakit as $rs)
                        <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection