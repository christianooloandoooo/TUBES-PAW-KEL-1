<?php

namespace App\Http\Controllers\ModulC\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MejaController extends Controller
{
    public const STATUS = ['kosong' => 'Kosong', 'terpakai' => 'Terpakai', 'perlu_dibersihkan' => 'Perlu dibersihkan'];

    public function index(Request $request)
    {
        $meja = Meja::query()
            ->when(array_key_exists((string) $request->input('status'), self::STATUS), fn ($q) => $q->where('status_meja', $request->input('status')))
            ->orderByRaw('CAST(nomor_meja AS UNSIGNED), nomor_meja')
            ->get();

        return view('modul_c.admin.meja.index', ['meja' => $meja, 'daftarStatus' => self::STATUS]);
    }

    public function create()
    {
        return view('modul_c.admin.meja.form', ['meja' => new Meja(['status_meja' => 'kosong']), 'daftarStatus' => self::STATUS]);
    }

    public function store(Request $request)
    {
        Meja::create($this->validasi($request));

        return redirect()->route('admin.meja.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(Meja $meja)
    {
        return view('modul_c.admin.meja.form', ['meja' => $meja, 'daftarStatus' => self::STATUS]);
    }

    public function update(Request $request, Meja $meja)
    {
        $meja->update($this->validasi($request, $meja));

        return redirect()->route('admin.meja.index')->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Meja $meja)
    {
        if ($meja->reservasi()->exists() || $meja->pesanan()->exists()) {
            return back()->with('error', 'Meja ini sudah punya riwayat reservasi atau pesanan, jadi tidak bisa dihapus.');
        }

        $meja->delete();

        return back()->with('success', 'Meja berhasil dihapus.');
    }

    /** Ubah status meja (kosong, terpakai, perlu dibersihkan). Boleh oleh Staf. */
    public function updateStatus(Request $request, Meja $meja)
    {
        $data = $request->validate(['status_meja' => ['required', Rule::in(array_keys(self::STATUS))]]);
        $meja->update($data);

        return back()->with('success', 'Meja '.$meja->nomor_meja.' sekarang '.strtolower(self::STATUS[$data['status_meja']]).'.');
    }

    private function validasi(Request $request, ?Meja $meja = null): array
    {
        return $request->validate([
            'nomor_meja' => ['required', 'string', 'max:20', Rule::unique('meja', 'nomor_meja')->ignore($meja?->id)],
            'kapasitas' => 'required|integer|min:1|max:50',
            'status_meja' => ['required', Rule::in(array_keys(self::STATUS))],
        ]);
    }
}
