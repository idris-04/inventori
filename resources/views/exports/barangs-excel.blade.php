<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
</head>

<body>
    <table border="0" width="100%">
        <tr>
            <td align="center" colspan="13">
                <img src="{{ public_path('images/logo-kiri.png') }}" width="80" style="float: left;">
                <img src="{{ public_path('images/logo-kanan.jpg') }}" width="80" style="float: right;">
                <h3 style="margin-bottom: 0;">PEMERINTAH KABUPATEN OGAN KOMERING ULU TIMUR</h3>
                <h2 style="margin: 0;">DINAS KESEHATAN</h2>
                <h2 style="margin: 0;">UPTD PUSKESMAS TRIMOHARJO</h2>
                <div>Desa Trimoharjo Kec. Semendawai Suku III Kab. OKU Timur Sum-Sel Kode pos 32386</div>
                <div>Phone: 082150877497 | Email: uptdpkmtrimoharjo@gmail.com</div>
            </td>
        </tr>
        <tr><td colspan="13"><br></td></tr>
        <tr>
            <td colspan="13" align="center">
                <strong>
                    @if (empty($tahunPerolehan))
                        LAPORAN SELURUH DATA INVENTARIS
                    @else
                        LAPORAN INVENTARIS TAHUN {{ $tahunPerolehan }}
                    @endif
                </strong>
            </td>
        </tr>
        <tr><td colspan="13"><br></td></tr>
    </table>

    <table border="1" cellspacing="0" cellpadding="5" width="100%">
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Merk/Type</th>
                <th>No. Sertifikat</th>
                <th>Bahan</th>
                <th>Asal Perolehan</th>
                <th>Tahun</th>
                <th>Ukuran/Konstruksi</th>
                <th>Satuan</th>
                <th>Lokasi</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangs as $barang)
                <tr>
                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->merk_type }}</td>
                    <td>{{ $barang->no_sertifikat }}</td>
                    <td>{{ $barang->bahan }}</td>
                    <td>{{ $barang->asal_perolehan }}</td>
                    <td>{{ $barang->tahun_perolehan }}</td>
                    <td>{{ $barang->ukuran_konstruksi }}</td>
                    <td>{{ $barang->satuan }}</td>
                    <td>{{ $barang->lokasi }}</td>
                    <td>{{ $barang->jumlah_barang }}</td>
                    <td>{{ number_format($barang->harga_barang, 0, ',', '.') }}</td>
                    <td>{{ $barang->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
