<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\User;

class BarangPdfController extends Controller
{
    public function export(Request $request)
    {
        // Hanya admin yang boleh mengakses
        if (auth()->user()?->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Ambil parameter tahun dari request
        $tahunPerolehan = $request->input('tahun_perolehan');

        // Query data berdasarkan tahun jika ada
        $query = Barang::query();

        if ($tahunPerolehan) {
            $query->where('tahun_perolehan', $tahunPerolehan);
        }

        $barangs = $query->get();

        $kepala = User::where('role', 'kepala')->first();
        $penanggungJawab = User::where('role', 'admin')->first();

        // Buat file PDF dari view
        $pdf = Pdf::loadView('pdf.barangs', [
            'barangs' => $barangs,
            'tahunPerolehan' => $tahunPerolehan,
            'kepala' => $kepala,
            'penanggungJawab' => $penanggungJawab,
        ])->setPaper('a4', 'landscape');

        // Nama file dinamis berdasarkan tahun
        $fileName = $tahunPerolehan
            ? "laporan-barang-{$tahunPerolehan}.pdf"
            : 'laporan-barang-semua.pdf';

        return $pdf->download($fileName);
    }
}
