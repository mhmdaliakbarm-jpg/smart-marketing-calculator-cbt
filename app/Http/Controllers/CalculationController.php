<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use App\Models\Category;
use Illuminate\Http\Request;

class CalculationController extends Controller
{
    // Halaman kalkulator. ?load=ID membuka lagi perhitungan dari riwayat.
    public function calculator(Request $request)
    {
        $load = null;
        if ($request->filled('load')) {
            $load = $request->user()->calculations()->findOrFail($request->query('load'));
        }

        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('hpp', compact('load', 'categories'));
    }

    // Daftar riwayat milik pengguna: ORM filter + urut + eager loading terbatas
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'category_id', 'sort', 'dir']);

        $items = $request->user()->calculations()
            ->withLite()
            ->filter($filters)
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get(['id', 'name']);

        // Data grafik Chart.js (HPP vs harga jual pada halaman yang tampil)
        $chart = [
            'labels' => $items->pluck('product_name')->values(),
            'hpp'    => $items->map(fn ($c) => round($c->results['hpp']))->values(),
            'price'  => $items->map(fn ($c) => round($c->results['price']))->values(),
        ];

        return view('riwayat', compact('items', 'categories', 'filters', 'chart'));
    }

    // Simpan perhitungan ke riwayat (dipanggil lewat fetch dari JavaScript)
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_name' => 'nullable|string|max:80',
            'category_id'  => 'nullable|exists:categories,id',
            'inputs'       => 'required|array',
            'inputs.bb'    => 'required|numeric|min:0',
            'inputs.kem'   => 'required|numeric|min:0',
            'inputs.tk'    => 'required|numeric|min:0',
            'inputs.ovh'   => 'required|numeric|min:0',
            'inputs.vol'   => 'required|numeric|min:1',
            'inputs.mg'    => 'required|numeric|between:10,80',
            'inputs.tv'    => 'required|numeric|between:0,1000',
            'inputs.ad'    => 'required|numeric|min:0',
        ]);

        // Hasil dihitung ulang di server; calculations + calculation_items
        // disimpan dalam satu transaksi (lihat Calculation::createWithItems)
        $calc = Calculation::createWithItems(
            $request->user(),
            $data['product_name'] ?? null,
            $data['category_id'] ?? null,
            $data['inputs']
        );
        
        return response()->json([
            'id'        => $calc->id,
            'share_url' => route('share', $calc->share_token),
            'pdf_url'   => route('riwayat.pdf.one', $calc->id),
            'excel_url' => route('riwayat.excel.one', $calc->id),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        // Baris terkait di calculation_items ikut terhapus (cascade); trigger mencatat log
        $request->user()->calculations()->findOrFail($id)->delete();

        return back()->with('status', 'Riwayat dihapus.');
    }

    // Halaman publik untuk hasil yang dibagikan
    public function share($token)
    {
        $calc = Calculation::where('share_token', $token)->withLite()->firstOrFail();

        return view('share', compact('calc'));
    }
}
