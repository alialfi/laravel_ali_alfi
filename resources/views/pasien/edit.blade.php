<!DOCTYPE html>
<html>
<head>
    <title>Edit Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h4 class="mb-3">Edit Pasien</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="/pasien/{{ $pasien->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">No RM</label>
                    <input type="text" name="no_rm" class="form-control" inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ $pasien->no_rm }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Pasien</label>
                    <input type="text" name="nama" class="form-control"
                        value="{{ $pasien->nama }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required>{{ $pasien->alamat }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">No Telpon</label>
                    <input type="text" name="no_telepon" class="form-control" inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ $pasien->no_telepon }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Rumah Sakit</label>
                    <select name="rumah_sakit_id" class="form-select" required>
                        @foreach($rumahSakit as $rs)
                            <option value="{{ $rs->id }}"
                                {{ $pasien->rumah_sakit_id == $rs->id ? 'selected' : '' }}>
                                {{ $rs->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="/pasien" class="btn btn-secondary me-2">Kembali</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
