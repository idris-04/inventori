<?php

namespace App\Http\Controllers;

use App\Exports\BarangExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BarangExcelController extends Controller
{
    public function export(Request $request)
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $tahun = $request->input('tahun_perolehan');
        $fileName = $tahun ? "laporan-barang-{$tahun}.xlsx" : 'laporan-barang-semua.xlsx';

        return Excel::download(new BarangExport($tahun), $fileName);
    }
}
