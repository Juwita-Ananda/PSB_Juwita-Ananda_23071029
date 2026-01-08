<!DOCTYPE html>
<html>
<head>
    <title>Pengumuman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Pengumuman Hasil Seleksi</h3>

    <table class="table table-bordered">
        <tr>
            <th>Nama</th>
            <th>Status</th>
        </tr>
        @foreach($data as $d)
        <tr>
            <td>{{ $d->nama_lengkap }}</td>
            <td>{{ strtoupper($d->status) }}</td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
