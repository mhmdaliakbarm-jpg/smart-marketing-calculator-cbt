<?php

namespace App\Http\Controllers;

use App\Exports\CalculationsExport;
use App\Models\Calculation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Export laporan: Excel (Maatwebsite Excel) dan PDF (DomPDF).
 * Pengguna biasa hanya mengekspor miliknya; admin boleh semua (?semua=1).
 */
class ExportController extends Controller
{
    // Query dasar: milik sendiri, atau semua bila admin meminta
    private function baseQuery(Request $request)
    {
        $query = Calculation::query()->withLite();

        if (! ($request->user()->isAdmin() && $request->boolean('semua'))) {
            $query->where('user_id', $request->user()->id);
        }

        return $query;
    }

    // Excel: seluruh riwayat (ikut filter yang sedang aktif)
    public function excel(Request $request)
    {
        $query = $this->baseQuery($request)
            ->filter($request->only(['q', 'category_id', 'sort', 'dir']));

        return Excel::download(new CalculationsExport($query), 'riwayat-perhitungan.xlsx');
    }

    // Excel: satu perhitungan
    public function excelOne(Request $request, $id)
    {
        $query = $this->baseQuery($request)->whereKey($id);
        abort_unless($query->exists(), 404);

        return Excel::download(new CalculationsExport($this->baseQuery($request)->whereKey($id)), "hasil-{$id}.xlsx");
    }

    // PDF: seluruh riwayat (ikut filter)
    public function pdf(Request $request)
    {
        $items = $this->baseQuery($request)
            ->filter($request->only(['q', 'category_id', 'sort', 'dir']))
            ->get();

        return Pdf::loadView('exports.calculations-pdf', [
            'items' => $items,
            'owner' => $request->user()->name,
        ])->setPaper('a4', 'landscape')->download('riwayat-perhitungan.pdf');
    }

    // PDF: satu perhitungan lengkap dengan rincian biaya
    public function pdfOne(Request $request, $id)
    {
        $calc = $this->baseQuery($request)->whereKey($id)->firstOrFail();

        return Pdf::loadView('exports.calculation-pdf', compact('calc'))
            ->setPaper('a4')->download("hasil-{$id}.pdf");
    }
}
