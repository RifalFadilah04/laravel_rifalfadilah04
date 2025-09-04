@extends('layouts.app')

@section('title', 'Data Rumah Sakit')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Rumah Sakit</h4>
        <a href="{{ route('rumahsakit.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Rumah Sakit</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rumahsakit as $rs)
            <tr id="row-{{ $rs->id }}">
                <td>{{ $rs->id }}</td>
                <td>{{ $rs->nama_rumah_sakit }}</td>
                <td>{{ $rs->alamat }}</td>
                <td>{{ $rs->email }}</td>
                <td>{{ $rs->telepon }}</td>
                <td>
                    <a href="{{ route('rumahsakit.edit', $rs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $rs->id }}">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.delete-btn').on('click', function() {
            var rumahSakitId = $(this).data('id');
            var row = $('#row-' + rumahSakitId);

            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                $.ajax({
                    url: '/rumahsakit/' + rumahSakitId,
                    type: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        '_method': 'DELETE'
                    },
                    success: function(response) {
                        row.remove();
                        alert('Data berhasil dihapus.');
                    },
                    error: function(xhr, status, error) {
                        alert('Terjadi kesalahan saat menghapus data.');
                        console.error(xhr.responseText);
                    }
                });
            }
        });
    });
</script>
@endsection