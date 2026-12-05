<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengeluaran::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', 'like', '%' . $request->input('kategori') . '%');
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pengeluaran', '>=', $request->input('dari'));
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pengeluaran', '<=', $request->input('sampai'));
        }

        $totalPengeluaran = (float) (clone $query)->sum('nominal');
        $pengeluaran = $query->latest('tanggal_pengeluaran')->paginate(10)->withQueryString();

        return view('modul_d.pengeluaran.index', compact('pengeluaran', 'totalPengeluaran'));
    }

    public function create()
    {
        return view('modul_d.pengeluaran.form', ['pengeluaran' => new Pengeluaran()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_pengeluaran' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'tanggal_pengeluaran' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        Pengeluaran::create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('modul_d.pengeluaran.form', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $validated = $request->validate([
            'judul_pengeluaran' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'tanggal_pengeluaran' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $pengeluaran->update($validated);

        return redirect()->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}