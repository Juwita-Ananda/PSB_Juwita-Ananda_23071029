<div class="container mt-5 text-center">
    <h2>PENGUMUMAN HASIL PSB</h2>

    <div class="card mt-4">
        <div class="card-body">
            <h4>{{ $data->calonSiswa->nama_lengkap }}</h4>
            <p>No Pendaftaran: <b>{{ $data->no_pendaftaran }}</b></p>

            <h3 class="mt-3 
                text-{{ $data->status=='lulus'?'success':($data->status=='cadangan'?'warning':'danger') }}">
                {{ strtoupper($data->status) }}
            </h3>

            <p>Total Nilai: <b>{{ $data->nilai->total }}</b></p>
        </div>
    </div>
</div>
