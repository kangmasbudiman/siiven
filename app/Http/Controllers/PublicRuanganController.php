<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\StockBarang;
use Illuminate\Http\Request;

class PublicRuanganController extends Controller
{
    public function scan(Request $request)
    {
        $code = trim($request->query('code', ''));

        if ($code !== '') {
            $ruangan = Ruangan::where('kode_ruangan', $code)->first();
            if (!$ruangan && ctype_digit($code)) {
                $ruangan = Ruangan::find((int) $code);
            }

            if ($ruangan) {
                return redirect()->route('public.ruangan.show', $ruangan->id);
            }

            return redirect()->route('public.ruangan.scan')
                ->with('error', "Ruangan dengan kode \"{$code}\" tidak ditemukan.");
        }

        return view('ruangan.public_scan');
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $code = trim($request->input('code'));
        $ruangan = Ruangan::where('kode_ruangan', $code)->first();
        if (!$ruangan && ctype_digit($code)) {
            $ruangan = Ruangan::find((int) $code);
        }

        if (!$ruangan) {
            return redirect()->route('public.ruangan.scan')
                ->with('error', "Ruangan dengan kode \"{$code}\" tidak ditemukan.")
                ->withInput();
        }

        return redirect()->route('public.ruangan.show', $ruangan->id);
    }

    public function show($id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $inventaris = StockBarang::with(['barang.kategori', 'kondisi'])
            ->where('ruangan_id', $ruangan->id)
            ->orderByDesc('id')
            ->paginate(50);

        $totalUnit = StockBarang::where('ruangan_id', $ruangan->id)->count();
        $totalNilai = (int) StockBarang::where('ruangan_id', $ruangan->id)->sum(\DB::raw('harga * jumlah'));

        return view('ruangan.public_show', compact('ruangan', 'inventaris', 'totalUnit', 'totalNilai'));
    }
}
