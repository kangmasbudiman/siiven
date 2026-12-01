<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockBarang;
use App\Models\Kondisis;
use App\Models\Barang;
use App\Models\Ruangan;




class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
     

        $inventories = StockBarang::where('ruangan_id', auth()->user()->ruangan_id)->with('kondisi')->get();
        $kondisis = Kondisis::all();
        $barangs = Barang::all();
        return view('inventory.index', compact('inventories', 'kondisis', 'barangs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
        public function store(Request $request)
    {
        $ruangan_id = auth()->user()->ruangan_id;
        $namaRuangan = Ruangan::where('id', $ruangan_id)->value('nama_ruangan');

        try {
            $validatedData = $request->validate([
                'barang_id' => 'required|integer',
                'harga' => 'required|integer',
                'kondisi_id' => 'required|integer',
                'jumlah' => 'required|integer|min:1',
                'keterangan' => 'nullable|string|max:255',
                'tanggalPembelian' => 'nullable|date',
                'merk' => 'nullable|string|max:255',
                'type' => 'nullable|string|max:255',
                'nomorSeri' => 'nullable|string|max:255',
                'kondisiPembelian' => 'nullable|string|max:255',
                'tanggalPenerimaan' => 'nullable|date',
            ]);

            $jumlah = (int) $validatedData['jumlah'];
            $baseNomor = 'RPJ/' . $request->barang_id . '/' . $namaRuangan . '/' . date('YmdHis');
            $unitData = collect($validatedData)->except('jumlah')->toArray();
            $unitData['ruangan_id'] = $ruangan_id;
            $unitData['user_id'] = auth()->user()->idUser;
            $unitData['jumlah'] = 1;

            for ($i = 1; $i <= $jumlah; $i++) {
                $unitData['nomorInventaris'] = StockBarang::nomorUnit($baseNomor, $i);
                StockBarang::create($unitData);
            }

            return redirect()->route('inventory.index')->with('success', $jumlah . ' unit inventory berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
        public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'barang_id' => 'required|integer',
                'kondisi_id' => 'required|integer',
                'jumlah' => 'required|integer|min:1|max:1',
                'harga' => 'required|integer',
                'keterangan' => 'nullable|string|max:255',
                'tanggalPembelian' => 'nullable|date',
                'merk' => 'nullable|string|max:255',
                'type' => 'nullable|string|max:255',
                'nomorSeri' => 'nullable|string|max:255',
                'kondisiPembelian' => 'nullable|string|max:255',
                'tanggalPenerimaan' => 'nullable|date',
            ]);

             $inventory = StockBarang::findOrFail($id);
            $inventory->update($validatedData);

            return redirect()->route('inventory.index')->with('success', 'Data inventory berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $inventory = StockBarang::findOrFail($id);
            $inventory->delete();

            return redirect()->route('inventory.index')->with('success', 'Data inventory berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
