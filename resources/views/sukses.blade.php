<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 text-center">
    <div class="card shadow">
        <div class="card-body">

            <h3 class="text-success">✅ Pendaftaran Berhasil</h3>

            <p class="mt-3">
                Nomor Pendaftaran Anda:
            </p>

            <h4 class="fw-bold">{{ $noPendaftaran }}</h4>

            <a href="/upload/{{ $pendaftaranId }}" class="btn btn-primary mt-3">
                Upload Berkas
            </a>

        </div>
    </div>
</div>

</body>
</html>
