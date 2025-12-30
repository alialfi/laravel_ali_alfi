<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="container mt-4">
    <h4 class="mb-3">Tambah Pasien</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="/pasien" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">No RM</label>
                    <input type="text" name="no_rm" class="form-control" inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Pasien</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rumah Sakit</label>
                    <select name="rumah_sakit_id" class="form-select" required>
                        <option value="">-- Pilih Rumah Sakit --</option>
                        @foreach($rumahSakit as $rs)
                            <option value="{{ $rs->id }}">{{ $rs->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="/pasien" class="btn btn-secondary me-2">Kembali</a>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
