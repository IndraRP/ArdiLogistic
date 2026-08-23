<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>

<body>
    @if ($EmailData['status'] == 'masuk')
    <h2>Pemberitahuan Penambahan Stok Barang</h2>
    @else
    <h2>Pemberitahuan Pengeluaran/Pengurangan Stok Barang</h2>
    @endif
    <p>Halo,</p>
    <p>
        Terdapat pengajuan 
        @if ($EmailData['status'] == 'masuk')
            <strong>penambahan stok barang</strong>
        @else
            <strong>pengeluaran/pengurangan stok barang</strong>
        @endif
        yang telah dibuat. Berikut detail pengajuannya:
    </p>
    <table cellpadding="6" cellspacing="0" border="1" style="border-collapse: collapse;">
        <tr>
            <td><strong>Nama Barang</strong></td>
            <td>{{ $EmailData['barang_name'] }}</td>
        </tr>
        <tr>
            <td><strong>Jumlah</strong></td>
            <td>{{ $EmailData['jumlah'] }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td>{{ ucfirst($EmailData['status']) }}</td>
        </tr>
        <tr>
            <td><strong>Keterangan Kerusakan</strong></td>
            <td>{{ $EmailData['kerusakan'] ?: '-' }}</td>
        </tr>
        <tr>
            <td><strong>Diajukan Oleh</strong></td>
            <td>{{ $EmailData['requested_by'] }}</td>
        </tr>
    </table>
    <br>
    <p>
        Mohon untuk melakukan pengecekan untuk memastikan data
        tersebut sudah sesuai.
    </p>
    <p>
        Terima kasih.
    </p>
    <hr>
    <small>
        Email ini dikirim secara otomatis oleh Sistem Manajemen Gudang.
        Mohon untuk tidak membalas email ini.
    </small>
</body>
</html>