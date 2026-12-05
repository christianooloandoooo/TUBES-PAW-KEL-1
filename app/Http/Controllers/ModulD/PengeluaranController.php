<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public const KATEGORI = ['Bahan baku', 'Gaji', 'Listrik & air', 'Gas', 'Peralatan', 'Lainnya'];

    public function index(Request $request)
    {
        $query = Pengeluaran::with('user');

        if ($request->filled('kategori')) {
            $query->where('kategori_pengeluaran', $request->kategori);
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pengeluaran', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pengeluaran', '<=', $request->sampai);
        }
        $request->input('urut') === 'nominal'
            ? $query->orderByDesc('nominal')
            : $query->latest('tanggal_pengeluaran')->latest('id');

        $total = (clone $query)->reorder()->sum('nominal');

        return view('modul_d.pengeluaran.index', [
            'daftar' => $query->paginate(10)->withQueryString(),
            'total' => $total,
            'kategori' => self::KATEGORI,
        ]);
    }

    public function create()
    {
        return view('modul_d.pengeluaran.form', [
            'pengeluaran' => new Pengeluaran(['tanggal_pengeluaran' => today()]),
            'kategori' => self::KATEGORI,
        ]);
    }

    public function store(Request $request)
    {
        Pengeluaran::create($this->validasi($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('admin.pengeluaran.index')->with('success', 'Pengeluaran tercatat.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('modul_d.pengeluaran.form', ['pengeluaran' => $pengeluaran, 'kategori' => self::KATEGORI]);
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $pengeluaran->update($this->validasi($request));

        return redirect()->route('admin.pengeluaran.index')->with('success', 'Pengeluaran diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return back()->with('success', 'Pengeluaran dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'tanggal_pengeluaran' => 'required|date|before_or_equal:today',
            'kategori_pengeluaran' => 'required|in:'.implode(',', self::KATEGORI),
            'nominal' => 'required|numeric|gt:0|max:9999999999',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'nominal.gt' => 'Nominal harus lebih dari 0.',
            'tanggal_pengeluaran.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
        ]);
    }
}
