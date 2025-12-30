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
            <form action="/rumah-sakit/{{ $rs->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label>Nama Rumah Sakit</label>
                    <input type="text" name="nama" value="{{ $rs->nama }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" required>{{ $rs->alamat }}</textarea>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $rs->email }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Telepon</label>
                    <input type="text" name="telepon" class="form-control" inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ $rs->telepon }}" required>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="/rumah-sakit" class="btn btn-secondary me-2">Kembali</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
