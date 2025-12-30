@extends('layouts.app')
@section('title', 'Data Rumah Sakit')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Rumah Sakit</h4>
    <a href="/rumah-sakit/create" class="btn btn-success">Tambah</a>
</div>
@if(session('success'))
    <div class="alert alert-success" id="alert-success">
        {{ session('success') }}
    </div>
@endif
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $rs)
                    <tr id="row-{{ $rs->id }}">
                        <td class="row-number">{{ $loop->iteration }}</td>
                        <td>{{ $rs->nama }}</td>
                        <td>{{ $rs->alamat }}</td>
                        <td>{{ $rs->email }}</td>
                        <td>{{ $rs->telepon }}</td>
                        <td class="text-center">
                            <a href="/rumah-sakit/{{ $rs->id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $rs->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Data belum tersedia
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
        url: '/rumah-sakit/' + id,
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

setTimeout(() => $('#alert-success').fadeOut(), 2000);

function updateRowNumber() {
    $('.row-number').each(function (i) {
        $(this).text(i + 1);
    });
}
</script>
@endpush
