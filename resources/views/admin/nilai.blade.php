<!DOCTYPE html>
<html>
<head>
    <title>Input Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Input Nilai Seleksi</h3>

    <form method="POST" action="/admin/nilai">
        @csrf

        <input type="number" name="pendaftaran_id" class="form-control mb-2" placeholder="ID Pendaftaran" required>

        <input type="number" name="nilai_rapor" class="form-control mb-2" placeholder="Nilai Rapor" required>

        <input type="number" name="nilai_tes" class="form-control mb-2" placeholder="Nilai Tes" required>

        <button class="btn btn-primary">Simpan Nilai</button>
    </form>
</div>

</body>
</html>
