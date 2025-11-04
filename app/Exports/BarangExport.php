<?php

namespace App\Exports;

use App\Models\Barang;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class BarangExport implements FromCollection, WithEvents, WithTitle, WithDrawings
{
    protected $tahunPerolehan;

    public function __construct($tahunPerolehan = null)
    {
        $this->tahunPerolehan = $tahunPerolehan;
    }

    public function collection(): Collection
    {
        $query = Barang::query();

        if ($this->tahunPerolehan) {
            $query->where('tahun_perolehan', $this->tahunPerolehan);
        }

        return $query->get([
            'kode_barang',
            'nama_barang',
            'merk_type',
            'no_sertifikat',
            'bahan',
            'asal_perolehan',
            'tahun_perolehan',
            'ukuran_konstruksi',
            'satuan',
            'lokasi',
            'jumlah_barang',
            'harga_barang',
            'keterangan',
        ]);
    }

    public function drawings()
    {
        $drawingLeft = new Drawing();
        $drawingLeft->setName('Logo Kiri');
        $drawingLeft->setDescription('Logo Kiri');
        $drawingLeft->setPath(public_path('images/logo-kiri.png'));
        $drawingLeft->setHeight(80);
        $drawingLeft->setCoordinates('C1');
        $drawingLeft->setOffsetX(100);

        $drawingRight = new Drawing();
        $drawingRight->setName('Logo Kanan');
        $drawingRight->setDescription('Logo Kanan');
        $drawingRight->setPath(public_path('images/logo-kanan.jpg'));
        $drawingRight->setHeight(80);
        $drawingRight->setCoordinates('N1');
        $drawingRight->setOffsetX(-100);

        return [$drawingLeft, $drawingRight];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;

                // KOP SURAT
                $sheet->mergeCells('A1:N1')->setCellValue('A1', 'PEMERINTAH KABUPATEN OGAN KOMERING ULU TIMUR');
                $sheet->mergeCells('A2:N2')->setCellValue('A2', 'DINAS KESEHATAN');
                $sheet->mergeCells('A3:N3')->setCellValue('A3', 'UPTD PUSKESMAS TRIMOHARJO');
                $sheet->mergeCells('A4:N4')->setCellValue('A4', 'Desa Trimoharjo Kec. Semendawai Suku III Kab. OKU Timur Sum-Sel Kode pos 32386');
                $sheet->mergeCells('A5:N5')->setCellValue('A5', 'Phone 082150877497 | e-mail: uptdpkmtrimoharjo@gmail.com | facebook : uptd Puskesmas Trimoharjo');

                // Ubah ukuran font masing-masing baris
                $sheet->getStyle('A1')->getFont()->setSize(14);
                $sheet->getStyle('A2')->getFont()->setSize(13);
                $sheet->getStyle('A3')->getFont()->setSize(12);
                $sheet->getStyle('A4')->getFont()->setSize(11);
                $sheet->getStyle('A5')->getFont()->setSize(10);

                $sheet->getStyle('A1:A5')->getFont()->setBold(true);
                $sheet->getStyle('A1:A5')->getAlignment()->setHorizontal('center');
                // Garis tebal horizontal setelah kop
                $sheet->mergeCells('A6:N6');
                $sheet->getStyle('A6:N6')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);

                $sheet->setCellValue('A6', '');
                $sheet->mergeCells('A9:N9')->setCellValue('A9', '');

                // JUDUL
                $sheet->mergeCells('A7:N7')->setCellValue('A7', 'BUKU INVENTARIS');
                $sheet->mergeCells('A8:N8')->setCellValue('A8', 'TAHUN ' . ($this->tahunPerolehan ?? 'SEMUA'));

                $sheet->getStyle('A7:A8')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A7:A8')->getAlignment()->setHorizontal('center');

                // HEADER TABEL 2 BARIS
                $sheet->mergeCells('A10:A11')->setCellValue('A10', 'No');
                $sheet->mergeCells('B10:B11')->setCellValue('B10', 'Kode Barang');
                $sheet->mergeCells('C10:C11')->setCellValue('C10', 'Nama Barang');
                $sheet->mergeCells('D10:D11')->setCellValue('D10', 'Merk/Type');
                $sheet->mergeCells('E10:E11')->setCellValue('E10', 'No Sertifikat/ No Pabrik');
                $sheet->mergeCells('F10:F11')->setCellValue('F10', 'Bahan');
                $sheet->mergeCells('G10:G11')->setCellValue('G10', 'Asal/ Cara Perolehan');
                $sheet->mergeCells('H10:H11')->setCellValue('H10', 'Tahun Perolehan');
                $sheet->mergeCells('I10:I11')->setCellValue('I10', 'Ukuran Barang/ Konstruksi (P,S,D)');
                $sheet->mergeCells('J10:J11')->setCellValue('J10', 'Satuan');
                $sheet->mergeCells('K10:K11')->setCellValue('K10', 'Lokasi');
                $sheet->mergeCells('L10:M10')->setCellValue('L10', 'Jumlah');
                $sheet->setCellValue('L11', 'Jumlah Barang');
                $sheet->setCellValue('M11', 'Harga (Rp)');
                $sheet->mergeCells('N10:N11')->setCellValue('N10', 'Keterangan');

                $sheet->getStyle('A10:N11')->getFont()->setBold(true);
                $sheet->getStyle('A10:N11')->getAlignment()->setHorizontal('center')->setWrapText(true);
                $sheet->getStyle('A10:N11')->getBorders()->getAllBorders()->setBorderStyle('thin');

                // ISI DATA
                $barangs = $this->collection();
                $row = 12;
                $no = 1;

                foreach ($barangs as $barang) {
                    $sheet->setCellValue('A' . $row, $no++);
                    $sheet->setCellValue('B' . $row, $barang->kode_barang);
                    $sheet->setCellValue('C' . $row, $barang->nama_barang);
                    $sheet->setCellValue('D' . $row, $barang->merk_type);
                    $sheet->setCellValue('E' . $row, $barang->no_sertifikat);
                    $sheet->setCellValue('F' . $row, $barang->bahan);
                    $sheet->setCellValue('G' . $row, $barang->asal_perolehan);
                    $sheet->setCellValue('H' . $row, $barang->tahun_perolehan);
                    $sheet->setCellValue('I' . $row, $barang->ukuran_konstruksi);
                    $sheet->setCellValue('J' . $row, $barang->satuan);
                    $sheet->setCellValue('K' . $row, $barang->lokasi);
                    $sheet->setCellValue('L' . $row, $barang->jumlah_barang);
                    $sheet->setCellValueExplicit('M' . $row, $barang->harga_barang, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
                    $sheet->setCellValue('N' . $row, $barang->keterangan);
                    $row++;
                }

                // BORDER DAN FORMAT ISI
                $sheet->getStyle('A12:N' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle('thin');
                $sheet->getStyle('A12:N' . ($row - 1))->getAlignment()->setVertical('top')->setWrapText(true);

                // AUTO UKURAN
                $sheet->getColumnDimension('A')->setWidth(4);
                $sheet->getColumnDimension('B')->setWidth(12);
                $sheet->getColumnDimension('C')->setWidth(22);
                $sheet->getColumnDimension('D')->setWidth(15);
                $sheet->getColumnDimension('E')->setWidth(18);
                $sheet->getColumnDimension('F')->setWidth(10);
                $sheet->getColumnDimension('G')->setWidth(20);
                $sheet->getColumnDimension('H')->setWidth(10);
                $sheet->getColumnDimension('I')->setWidth(15);
                $sheet->getColumnDimension('J')->setWidth(10);
                $sheet->getColumnDimension('K')->setWidth(10);
                $sheet->getColumnDimension('L')->setWidth(10);
                $sheet->getColumnDimension('M')->setWidth(15);
                $sheet->getColumnDimension('N')->setWidth(15);
            }
        ];
    }

    public function title(): string
    {
        return 'Laporan Inventaris';
    }
}
