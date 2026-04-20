<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Service;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar transaksi
     */
    public function index()
    {
        $transaksis = Transaksi::with('service')
            ->latest()
            ->paginate(10);

        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Form tambah transaksi
     */
    public function create()
    {
        $services = Service::all();
        return view('transaksi.create', compact('services'));
    }

    /**
     * Simpan transaksi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_customer' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
            'berat' => 'required|numeric|min:0.1',
            'harga_per_kilo' => 'required|numeric',
            'total_harga' => 'required|numeric',
            'status' => 'required|in:proses,selesai,diambil',
            'keterangan' => 'nullable|string',
        ]);

        Transaksi::create([
            'kode_transaksi' => 'TRX-' . time(),
            'nama_customer' => $request->nama_customer,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'service_id' => $request->service_id,
            'berat' => $request->berat,
            'harga_per_kilo' => $request->harga_per_kilo,
            'total_harga' => $request->total_harga,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    /**
     * Form edit transaksi
     */
    public function edit(Transaksi $transaksi)
    {
        $services = Service::all();
        return view('transaksi.edit', compact('transaksi', 'services'));
    }

    /**
     * Update transaksi
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'nama_customer' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
            'berat' => 'required|numeric|min:0.1',
            'status' => 'required|in:proses,selesai,diambil',
            'keterangan' => 'nullable|string',
        ]);

        $service = Service::findOrFail($request->service_id);
        $totalHarga = $service->harga_per_kilo * $request->berat;

        $transaksi->update([
            'nama_customer' => $request->nama_customer,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'service_id' => $service->id,
            'berat' => $request->berat,
            'harga_per_kilo' => $service->harga_per_kilo,
            'total_harga' => $totalHarga,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Hapus transaksi
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    /**
     * Update status menjadi selesai
     */
    public function updateStatusSelesai($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        if ($transaksi->status === 'selesai') {
            return redirect()->back()->with('info', 'Transaksi sudah selesai');
        }

        // Ubah status transaksi
        $transaksi->status = 'selesai';
        $transaksi->save();

        return redirect()->back()->with('success', 'Status transaksi berhasil diubah menjadi selesai');
    }

    public function cetak($id)
    {
        $transaksi = Transaksi::with('service')->findOrFail($id);
        
        return view('transaksi.cetak', compact('transaksi'));
    }

}