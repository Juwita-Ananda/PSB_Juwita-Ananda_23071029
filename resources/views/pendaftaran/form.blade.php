<!DOCTYPE html>
<html>
<head>
    <title>Form Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Form Pendaftaran Siswa</h3>

    <form method="POST" action="/pendaftaran">
        @csrf

        <input class="form-control mb-2" name="nik" placeholder="NIK" required>
        <input class="form-control mb-2" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input class="form-control mb-2" name="asal_sekolah" placeholder="Asal Sekolah" required>
        <textarea class="form-control mb-2" name="alamat" placeholder="Alamat"></textarea>

        <button class="btn btn-primary">Daftar</button>
    </form>
</div>

</body>
</html>
