<!DOCTYPE html>
<html>
<head>
    <title>Upload Berkas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Upload Berkas</h3>

    <form method="POST" action="/upload" enctype="multipart/form-data">
        @csrf

        <select name="jenis" class="form-control mb-2">
            <option value="ijazah">Ijazah</option>
            <option value="rapor">Rapor</option>
            <option value="kk">KK</option>
            <option value="foto">Pas Foto</option>
        </select>

        <input type="file" name="file" class="form-control mb-2" required>

        <button class="btn btn-success">Upload</button>
    </form>
</div>

</body>
</html>
