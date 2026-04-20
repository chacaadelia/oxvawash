<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->paginate(10);
        return view('service.index', compact('services'));
    }

    public function create()
    {
        return view('service.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_service'   => 'required|string|max:255',
            'harga_per_kilo' => 'required|numeric',
            'estimasi'       => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
        ]);

        Service::create([
            'nama_service'   => $request->nama_service,
            'harga_per_kilo' => $request->harga_per_kilo,
            'estimasi'       => $request->estimasi,
            'deskripsi'      => $request->deskripsi,
        ]);

        return redirect()->route('service.index')
            ->with('success', 'Service berhasil ditambahkan');
    }

    public function edit(Service $service)
    {
        return view('service.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nama_service'   => 'required|string|max:255',
            'harga_per_kilo' => 'required|numeric',
            'estimasi'       => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
        ]);

        $service->update([
            'nama_service'   => $request->nama_service,
            'harga_per_kilo' => $request->harga_per_kilo,
            'estimasi'       => $request->estimasi,
            'deskripsi'      => $request->deskripsi,
        ]);

        return redirect()->route('service.index')
            ->with('success', 'Service berhasil diupdate');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('service.index')
            ->with('success', 'Service berhasil dihapus');
    }
}