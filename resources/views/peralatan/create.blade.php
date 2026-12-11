
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Peralatan Dapur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Tambah Data Peralatan Dapur</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('peralatan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kode Alat</label>
                    <input type="text" name="kode_alat" class="form-control" value="{{ old('kode_alat') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Alat</label>
                    <input type="text" name="nama_alat" class="form-control" value="{{ old('nama_alat') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Memasak">Memasak</option>
                        <option value="Pendingin">Pendingin</option>
                        <option value="Penyimpanan">Penyimpanan</option>
                        <option value="Penyajian">Penyajian</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pembelian</label>
                    <input type="date" name="tanggal_pembelian" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="Baik">Baik</option>
                        <option value="Perlu Perawatan">Perlu Perawatan</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jadwal Perawatan Berikutnya</label>
                    <input type="date" name="jadwal_perawatan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Biaya Perawatan (Rp)</label>
                    <input type="number" name="biaya_perawatan" class="form-control" min="0" value="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Simpan Data</button>
                <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
