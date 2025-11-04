<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-table td {
            vertical-align: middle;
            text-align: center;
        }
        .kop-logo {
            width: 80px;
        }
        .kop-text h2, .kop-text h3, .kop-text div {
            margin: 2px 0;
            line-height: 1.4;
        }
        hr {
            border: 1px solid #000;
            margin-top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="kop-container">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
            <tr>
                <td style="width: 80px; border: none; text-align: left; padding-left: 140px;">
                    <img src="{{ public_path('images/logo-kiri.png') }}" style="width: 80px;">
                </td>

                <td style="text-align: center; border: none;">
                    <h3 style="margin: 0;">PEMERINTAH KABUPATEN OGAN KOMERING ULU TIMUR</h3>
                    <h2 style="margin: 0;">DINAS KESEHATAN</h2>
                    <h2 style="margin: 0;">UPTD PUSKESMAS TRIMOHARJO</h2>
                    <div style="margin-top: 4px;">Desa Trimoharjo Kec. Semendawai Suku III Kab. OKU Timur Sum-Sel Kode pos 32386</div>
                    <div>Phone: 082150877497 | Email: uptdpkmtrimoharjo@gmail.com | Facebook: uptd Puskesmas Trimoharjo</div>
                </td>

                <td style="width: 80px; border: none; text-align: right; padding-right: 140px;">
                    <img src="{{ public_path('images/logo-kanan.jpg') }}" style="width: 80px;">
                </td>
            </tr>
        </table>

        <div style="margin-top: 10px; margin-bottom: 20px;">
            <div style="border-bottom: 3px solid #000; height: 0;"></div>
            <div style="border-bottom: 1px solid #000; margin-top: 2px; height: 0;"></div>
        </div>

    </div>
        <h3 style="text-align: center;">
            @if (empty($tahunPerolehan) || $tahunPerolehan === 'all')
                LAPORAN SELURUH DATA INVENTARIS
            @else
                LAPORAN INVENTARIS<br>TAHUN {{ $tahunPerolehan }}
            @endif
        </h3>
    <table>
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
    <br><br><br><br><br>
    <div style="text-align: center; margin-top: 40px;">
        <!-- Kolom Kiri -->
        <div style="display: inline-block; width: 200px; margin-right: 350px;">
            <div style="text-align: left;">
                Dibuat Oleh,<br>
                PJ.Bangunan Sarana dan Prasarana<br><br><br><br><br><br><br><br>
                 <strong><u>{{ $penanggungJawab?->name ?? '..................................................' }}</u></strong><br>
                 <strong>NIP: {{ $penanggungJawab->nip ?? '-' }}</strong>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div style="display: inline-block; width: 200px;">
            <div style="text-align: left;">
                Palembang,{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}<br>
                Kepala UPTD Puskesmas Trimoharjo<br><br><br><br><br><br><br><br>
                 <strong><u>{{ $kepala?->name ?? '...................................................' }}</u></strong><br>
                  <strong>NIP: {{ $kepala->nip ?? '-' }}</strong>
            </div>
        </div>
    </div>
</body>
</html>
