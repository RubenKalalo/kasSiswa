<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KasController extends Controller
{
    public function index()
    {
        $kas = Kas::with('siswa')->latest()->get();
        return view('kas.index', compact('kas'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        return view('kas.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id'   => 'required|exists:siswas,id',
            'tanggal'    => 'required|date',
            'jumlah'     => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Kas::create($validated);

        return redirect()->route('ka.index')->with('success', 'Data kas berhasil ditambahkan.');
    }

    public function edit(Kas $ka)
    {
        $siswas = Siswa::all();
        return view('kas.edit', compact('ka', 'siswas'));
    }
    public function update(Request $request, Kas $ka)
    {
        $validated = $request->validate([
            'siswa_id'   => 'required|exists:siswas,id',
            'tanggal'    => 'required|date',
            'jumlah'     => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);
        $ka->update($validated);
        return redirect()->route('ka.index')->with('success', 'Data kas berhasil diperbarui.');
    }

    public function destroy(Request $request, Kas $ka)
    {
        $ka->delete();
        return redirect()->route('ka.index')->with('success', 'Data kas berhasil dihapus.');
    }

}
