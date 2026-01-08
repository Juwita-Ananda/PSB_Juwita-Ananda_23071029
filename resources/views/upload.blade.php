<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Berkas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">

            <h4 class="mb-4">📂 Upload Berkas Pendaftaran</h4>

            <form method="POST" action="/upload/{{ $id }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Jenis Berkas</label>
                    <select name="jenis" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option value="Ijazah / SKL">Ijazah / SKL</option>
                        <option value="Rapor">Rapor</option>
                        <option value="Kartu Keluarga">Kartu Keluarga</option>
                        <option value="Pas Foto">Pas Foto</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>File (PDF / JPG / PNG)</label>
                    <input type="file" name="file" class="form-control" required>
                </div>

                <button class="btn btn-primary">Upload</button>
                <a href="/" class="btn btn-secondary">Selesai</a>
            </form>

            <hr>

            <p class="text-muted">
                Upload semua berkas satu per satu sesuai jenisnya.
            </p>

        </div>
    </div>
</div>

</body>
</html>
