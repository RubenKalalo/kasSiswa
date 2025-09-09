<?php

namespace App\Http\Controllers;

use App\Models\BulanKas;
use Illuminate\Http\Request;

class BulanKasController extends Controller
{
    public function index()
    {
        $bulanKas = BulanKas::all();
        return view('bulan_kas.index', compact('bulanKas'));
    }

    public function create()
    {
        return view('bulan_kas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bulan'          => 'required|string|max:50',
            'jumlah_target'  => 'nullable|integer|min:0',
        ]);

        BulanKas::create($validated);
        return redirect()->route('bulan_ka.index')->with('success', 'Target bulan berhasil ditambahkan.');
    }

    public function edit(BulanKas $bulan_ka)
    {
        return view('bulan_kas.edit', compact('bulan_ka'));
    }
    public function update(Request $request, BulanKas $bulan_ka)
    {
        $validated = $request->validate([
            'bulan'          => 'required|string|max:50',
            'jumlah_target'  => 'nullable|integer|min:0',
        ]);
        $bulan_ka->update($validated);
        return redirect()->route('bulan_ka.index')->with('success', 'Target bulan berhasil diupdate.');
    }
    public function destroy(BulanKas $bulan_ka)
    {
        $bulan_ka->delete();
        return redirect()->route('bulan_ka.index')->with('success', 'Target bulan berhasil dihapus.');
    }
}
