<?php

namespace App\Http\Controllers\ModulC\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MejaController extends Controller
{
    public const STATUS = [
        'kosong' => 'Kosong',
        'dipesan' => 'Dipesan',
        'terpakai' => 'Terpakai',
        'perlu_dibersihkan' => 'Perlu dibersihkan',
    ];

    public const STATUS_MANUAL = [
        'kosong' => 'Kosong',
        'terpakai' => 'Terpakai',
        'perlu_dibersihkan' => 'Perlu dibersihkan',
    ];

    /**
     * Menampilkan daftar meja dan filter status tampilan.
     */
    public function index(Request $request)
    {
        $status = $request->input('status');

        $meja = Meja::query()
            ->orderByRaw('CAST(nomor_meja AS UNSIGNED), nomor_meja')
            ->get();

        // Filter berdasarkan status_tampilan,
        // bukan kolom status_meja di database.
        if (array_key_exists((string) $status, self::STATUS)) {
            $meja = $meja
                ->filter(fn ($item) => $item->status_tampilan === $status)
                ->values();
        }

        return view('modul_c.admin.meja.index', [
            'meja' => $meja,
            'daftarStatus' => self::STATUS,
        ]);
    }

    public function create()
    {
        return view('modul_c.admin.meja.form', [
            'meja' => new Meja([
                'status_meja' => 'kosong',
            ]),
            'daftarStatus' => self::STATUS_MANUAL,
        ]);
    }

    public function store(Request $request)
    {
        Meja::create($this->validasi($request));

        return redirect()
            ->route('admin.meja.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(Meja $meja)
    {
        return view('modul_c.admin.meja.form', [
            'meja' => $meja,
            'daftarStatus' => self::STATUS_MANUAL,
        ]);
    }

    public function update(Request $request, Meja $meja)
    {
        $meja->update($this->validasi($request, $meja));

        return redirect()
            ->route('admin.meja.index')
            ->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Meja $meja)
    {
        if (
            $meja->reservasi()->exists()
            || $meja->pesanan()->exists()
        ) {
            return back()->with(
                'error',
                'Meja ini sudah punya riwayat reservasi atau pesanan, jadi tidak bisa dihapus.'
            );
        }

        $meja->delete();

        return back()->with(
            'success',
            'Meja berhasil dihapus.'
        );
    }

    /**
     * Mengubah status meja secara manual.
     * Status Dipesan dikelola otomatis oleh sistem.
     */
    public function updateStatus(Request $request, Meja $meja)
    {
        $data = $request->validate([
            'status_meja' => [
                'required',
                Rule::in(array_keys(self::STATUS_MANUAL)),
            ],
        ]);

        $meja->update($data);

        return back()->with(
            'success',
            'Meja '.$meja->nomor_meja.' sekarang '
            .strtolower(self::STATUS[$data['status_meja']]).'.'
        );
    }

    /**
     * Validasi tambah dan edit meja.
     */
    private function validasi(
        Request $request,
        ?Meja $meja = null
    ): array {
        return $request->validate([
            'nomor_meja' => [
                'required',
                'string',
                'max:20',
                Rule::unique('meja', 'nomor_meja')
                    ->ignore($meja?->id),
            ],

            'kapasitas' => 'required|integer|min:1|max:50',

            'status_meja' => [
                'required',
                Rule::in(array_keys(self::STATUS_MANUAL)),
            ],
        ]);
    }
}
