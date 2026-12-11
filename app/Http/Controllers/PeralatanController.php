<?php
namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatan = Peralatan::latest()->get();
        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required|unique:peralatan,kode_alat',
            'nama_alat' => 'required',
            'kategori' => 'required',
            'tanggal_pembelian' => 'required|date',
            'kondisi' => 'required',
            'jadwal_perawatan' => 'required|date',
            'biaya_perawatan' => 'required|numeric|min:0',
            'keterangan' => 'nullable',
        ]);

        Peralatan::create($request->all());

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil ditambahkan.');
    }

    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan)
    {
        $request->validate([
            'kode_alat' => 'required|unique:peralatan,kode_alat,' . $peralatan->id,
            'nama_alat' => 'required',
            'kategori' => 'required',
            'tanggal_pembelian' => 'required|date',
            'kondisi' => 'required',
            'jadwal_perawatan' => 'required|date',
            'biaya_perawatan' => 'required|numeric|min:0',
            'keterangan' => 'nullable',
        ]);

        $peralatan->update($request->all());

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil diperbarui.');
    }

    public function destroy(Peralatan $peralatan)
    {
        $peralatan->delete();

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil dihapus.');
    }
}