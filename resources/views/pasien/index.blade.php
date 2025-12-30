@extends('layouts.app')
@section('title', 'Data Pasien')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Pasien</h4>
    <a href="/pasien/create" class="btn btn-success">
        Tambah
    </a>
</div>
@if(session('success'))
    <div class="alert alert-success" id="alert-success">
        {{ session('success') }}
    </div>
@endif
<div class="row mb-3 align-items-center">
    <label class="col-md-2">Rumah Sakit</label>
    <div class="col-md-4">
        <select id="rumah-sakit" class="form-select">
            <option value="">-- Semua --</option>
            @foreach($rumahSakit as $rs)
                <option value="{{ $rs->id }}"
                    {{ request('rumah_sakit_id') == $rs->id ? 'selected' : '' }}>
                    {{ $rs->nama }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>No RM</th>
                    <th>Nama</th>
                    <th>Rumah Sakit</th>
                    <th>No Telpon</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $pasien)
                    <tr id="row-{{ $pasien->id }}">
                        <td class="row-number">{{ $loop->iteration }}</td>
                        <td>{{ $pasien->no_rm }}</td>
                        <td>{{ $pasien->nama }}</td>
                        <td>{{ $pasien->rumahSakit->nama }}</td>
                        <td>{{ $pasien->no_telepon }}</td>
                        <td class="text-center">
                            <a href="/pasien/{{ $pasien->id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $pasien->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Data pasien belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).on('click', '.btn-delete', function () {
    let id = $(this).data('id');

    if (!confirm('Yakin hapus data ini?')) return;

    $.ajax({
        url: '/pasien/' + id,
        type: 'DELETE',
        data: { _token: '{{ csrf_token() }}' },
        success: function (res) {
            if (res.success) {
                $('#row-' + id).fadeOut(300, function () {
                    $(this).remove();
                    updateRowNumber();
                });
            }
        }
    });
});

$('#rumah-sakit').change(function () {
    let id = $(this).val();
    window.location.href = id ? '/pasien?rumah_sakit_id=' + id : '/pasien';
});

setTimeout(() => $('#alert-success').fadeOut(), 2000);

function updateRowNumber() {
    $('.row-number').each(function (i) {
        $(this).text(i + 1);
    });
}
</script>
@endpush
