<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h3>Upload Berkas</h3>

    <form method="POST" action="/upload-berkas" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaranId }}">

        <select name="jenis_berkas" class="form-control mb-2" required>
            <option value="">-- Pilih Berkas --</option>
            <option value="Ijazah">Ijazah/SKL</option>
            <option value="Rapor">Rapor</option>
            <option value="KK">Kartu Keluarga</option>
            <option value="Foto">Pas Foto</option>
        </select>

        <input type="file" name="file" class="form-control mb-3" required>

        <button class="btn btn-primary">Upload</button>
    </form>

    <hr>

    <h5>Preview Berkas</h5>
    <table class="table table-bordered">
        <tr>
            <th>Jenis</th>
            <th>File</th>
            <th>Status</th>
            <th>Catatan</th>
        </tr>
        @foreach($berkas as $b)
        <tr>
            <td>{{ $b->jenis_berkas }}</td>
            <td>
                <a href="{{ asset('storage/'.$b->file_path) }}" target="_blank">Lihat</a>
            </td>
            <td>
                <span class="badge bg-{{ $b->status=='diterima'?'success':'danger' }}">
                    {{ $b->status ?? 'menunggu' }}
                </span>
            </td>
            <td>{{ $b->catatan }}</td>
        </tr>
        @endforeach
    </table>
</div>
