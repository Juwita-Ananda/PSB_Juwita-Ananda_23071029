<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Berkas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Verifikasi Berkas</h3>

    <table class="table table-bordered">
        <tr>
            <th>Jenis</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $b)
        <tr>
            <td>{{ $b->jenis }}</td>
            <td>{{ $b->status }}</td>
            <td>
                <form method="POST" action="/admin/berkas/{{ $b->id }}">
                    @csrf
                    <select name="status">
                        <option value="diterima">Terima</option>
                        <option value="ditolak">Tolak</option>
                    </select>
                    <input name="catatan" placeholder="Catatan">
                    <button>Submit</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
