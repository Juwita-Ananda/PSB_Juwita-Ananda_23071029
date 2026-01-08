<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengumuman Hasil PSB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-4">📢 Pengumuman Hasil Seleksi</h3>

    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->nama_lengkap }}</td>
                <td>
                    @if($d->status == 'lulus')
                        <span class="badge bg-success">LULUS</span>
                    @elseif($d->status == 'tidak lulus')
                        <span class="badge bg-danger">TIDAK LULUS</span>
                    @else
                        <span class="badge bg-warning text-dark">PROSES</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="/" class="btn btn-secondary mt-3">⬅ Kembali</a>
</div>

</body>
</html>
