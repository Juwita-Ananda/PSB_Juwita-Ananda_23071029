<div class="container mt-5">
    <h3>Hasil Penilaian</h3>

    <table class="table table-striped">
        <tr>
            <th>Nilai Rapor</th>
            <td>{{ $nilai->nilai_rapor }}</td>
        </tr>
        <tr>
            <th>Nilai Tes</th>
            <td>{{ $nilai->nilai_tes }}</td>
        </tr>
        <tr>
            <th>Total</th>
            <td><b>{{ $nilai->total }}</b></td>
        </tr>
    </table>
</div>
