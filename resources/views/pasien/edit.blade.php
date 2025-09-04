@extends('layouts.app')

@section('title', 'Edit Data Pasien')

@section()

@endsection

@endsection
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Edit Data Pasien</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama_pasien" class="form-label">Nama Pasien</label>
                    <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" value="{{ $pasien->nama_pasien }}" required>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $pasien->alamat }}" required>
                </div>
                <div class="mb-3">
                    <label for="no_telpon" class="form-label">No. Telepon</label>
                    <input type="text" class="form-control" id="no_telpon" name="no_telpon" value="{{ $pasien->no_telpon }}" required>
                </div>
                <div class="mb-3">
                    <label for="rumah_sakit_id" class="form-label">Rumah Sakit</label>
                    <select class="form-select" id="rumah_sakit_id" name="rumah_sakit_id" required>
                        <option value="">-- Pilih Rumah Sakit --</option>
                        @foreach($rumahsakit as $rs)
                            <option value="{{ $rs->id }}" {{ $rs->id == $pasien->rumah_sakit_id ? 'selected' : '' }}>
                                {{ $rs->nama_rumah_sakit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
