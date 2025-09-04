@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Pasien</h4>
        <a href="{{ route('pasien.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <label for="filter-rs" class="form-label">Filter berdasarkan Rumah Sakit:</label>
        <select class="form-select" id="filter-rs">
            <option value="">-- Tampilkan Semua --</option>
            @foreach ($rumahsakit as $rs)
                <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
            @endforeach
        </select>
    </div>

    <table class="table table-bordered table-striped" id="pasien-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No. Telepon</th>
                <th>Rumah Sakit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="pasien-table-body">
            @foreach ($pasiens as $pasien)
            <tr id="row-{{ $pasien->id }}">
                <td>{{ $pasien->id }}</td>
                <td>{{ $pasien->nama_pasien }}</td>
                <td>{{ $pasien->alamat }}</td>
                <td>{{ $pasien->no_telpon }}</td>
                <td>
                    {{ optional($pasien->rumahsakit)->nama_rumah_sakit ?? 'N/A' }}
                </td>
                <td>
                    <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $pasien->id }}">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Skrip AJAX untuk Hapus Data
        $('#pasien-table').on('click', '.delete-btn', function() {
            var pasienId = $(this).data('id');
            var row = $('#row-' + pasienId);
            
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                $.ajax({
                    url: '/pasien/' + pasienId,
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

        // Skrip AJAX untuk Filter Dropdown
        $('#filter-rs').on('change', function() {
            var rumahSakitId = $(this).val();

            $.ajax({
                url: '{{ route("pasien.index") }}',
                type: 'GET',
                data: {
                    rumahsakit: rumahSakitId
                },
                success: function(response) {
                    var tableBody = $('#pasien-table-body');
                    tableBody.empty();

                    response.forEach(function(pasien) {
                        var newRow = '<tr id="row-' + pasien.id + '">' +
                            '<td>' + pasien.id + '</td>' +
                            '<td>' + pasien.nama_pasien + '</td>' +
                            '<td>' + pasien.alamat + '</td>' +
                            '<td>' + pasien.no_telpon + '</td>' +
                            '<td>' + (pasien.rumahsakit ? pasien.rumahsakit.nama_rumah_sakit : 'N/A') + '</td>' +
                            '<td>' +
                                '<a href="/pasien/' + pasien.id + '/edit" class="btn btn-warning btn-sm">Edit</a> ' +
                                '<button class="btn btn-danger btn-sm delete-btn" data-id="' + pasien.id + '">Hapus</button>' +
                            '</td>' +
                        '</tr>';
                        tableBody.append(newRow);
                    });
                },
                error: function(xhr, status, error) {
                    alert('Terjadi kesalahan saat memfilter data.');
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
@endsection