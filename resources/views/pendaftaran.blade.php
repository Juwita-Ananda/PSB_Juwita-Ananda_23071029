<h1>Form Pendaftaran PSB</h1>

<form method="POST" action="/daftar">
@csrf
<input name="nik" placeholder="NIK"><br>
<input name="nama_lengkap" placeholder="Nama Lengkap"><br>
<input name="asal_sekolah" placeholder="Asal Sekolah"><br>
<textarea name="alamat" placeholder="Alamat"></textarea><br>
<button>Daftar</button>
</form>
