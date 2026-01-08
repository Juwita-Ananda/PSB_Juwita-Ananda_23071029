<div class="container mt-5 text-center">
    <h2>Pengumuman Hasil PSB</h2>

    <div class="card mt-4">
        <div class="card-body">
            <h4>Nama Calon Siswa</h4>
            <p>No Pendaftaran: <b>PSB-2026-0001</b></p>

            <h3 class="mt-3 
                text-{{ $status=='LULUS'?'success':($status=='CADANGAN'?'warning':'danger') }}">
                {{ $status }}
            </h3>

            <p class="mt-2">Silakan cek dashboard untuk informasi selanjutnya</p>
        </div>
    </div>
</div>
