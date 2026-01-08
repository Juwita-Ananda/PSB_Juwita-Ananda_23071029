<div class="container mt-5">
    <h3>Laporan Rekap PSB</h3>

    <div class="row text-center mb-4">
        <div class="col bg-light p-3">Total<br><b>4</b></div>
        <div class="col bg-success text-white p-3">Lulus<br><b>2</b></div>
        <div class="col bg-warning text-white p-3">Cadangan<br><b>1</b></div>
        <div class="col bg-danger text-white p-3">Tidak Lulus<br><b>1</b></div>
    </div>

    <table class="table table-striped">
        <tr>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Status</th>
        </tr>
        @foreach($data as $d)
        <tr>
            <td>{{ $d['nama'] }}</td>
            <td>{{ $d['jurusan'] }}</td>
            <td>{{ $d['status'] }}</td>
        </tr>
        @endforeach
    </table>
</div>
