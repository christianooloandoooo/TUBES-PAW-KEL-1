<?php

namespace App\Http\Controllers\ModulC\Publik;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class UlasanPublikController extends Controller
{
    private const KATA_TERLARANG = [
        'anjing',
        'bangsat',
        'bajingan',
        'kontol',
        'memek',
        'ngentot',
        'tolol',
        'goblok',
        'babi',
        'judi',
        'slot',
        'gacor',
        'togel',
    ];

    public function index(Request $request)
    {
        $urut = $request->input('urut', 'terbaru');
        $kunjungan = $request->input('kunjungan');

        $baseTampil = Ulasan::tampil();
        $total = (clone $baseTampil)->count();
        $rataRata = $total > 0 ? round((float) (clone $baseTampil)->avg('rating'), 1) : 0.0;

        $countsPerRating = (clone $baseTampil)
            ->selectRaw('rating, COUNT(*) as jumlah')
            ->groupBy('rating')
            ->pluck('jumlah', 'rating');

        $distribusi = [];
        for ($bintang = 5; $bintang >= 1; $bintang--) {
            $jumlah = (int) ($countsPerRating[$bintang] ?? 0);
            $distribusi[$bintang] = [
                'jumlah' => $jumlah,
                'persen' => $total > 0 ? round(($jumlah / $total) * 100) : 0,
            ];
        }

        $query = (clone $baseTampil)
            ->when(
                array_key_exists((string) $kunjungan, Ulasan::JENIS_KUNJUNGAN),
                fn ($q) => $q->where('jenis_kunjungan', $kunjungan)
            );

        match ($urut) {
            'rating_desc' => $query->orderByDesc('rating')->orderByDesc('tanggal_ulasan')->orderByDesc('id'),
            'rating_asc' => $query->orderBy('rating')->orderByDesc('tanggal_ulasan')->orderByDesc('id'),
            default => $query->orderByDesc('tanggal_ulasan')->orderByDesc('id'),
        };

        return view('modul_c.publik.ulasan', [
            'daftar' => $query->paginate(10)->withQueryString(),
            'rataRata' => $rataRata,
            'total' => $total,
            'distribusi' => $distribusi,
            'urutAktif' => $urut,
            'kunjunganAktif' => $kunjungan,
            'daftarMenu' => Menu::orderBy('nama_menu')->pluck('nama_menu'),
        ]);
    }

    public function store(Request $request)
    {
        // Honeypot: bot yang mengisi field tersembunyi ditolak sebelum validasi biasa
        if ($request->filled('website')) {
            return back()->withInput()->withErrors([
                'nama_pengunjung' => 'Permintaan tidak valid.',
            ]);
        }

        $rateKey = 'ulasan-publik:'.$request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $detik = RateLimiter::availableIn($rateKey);

            return back()->withInput()->withErrors([
                'nama_pengunjung' => 'Terlalu banyak kiriman ulasan dalam waktu singkat. Coba lagi dalam '.$detik.' detik.',
            ]);
        }

        $data = $request->validate([
            'nama_pengunjung' => 'required|string|max:100',
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:500',
            'jenis_kunjungan' => ['nullable', Rule::in(array_keys(Ulasan::JENIS_KUNJUNGAN))],
            'menu_favorit' => 'nullable|string|max:100',
        ], [
            'rating.required' => 'Pilih rating 1 sampai 5 bintang.',
            'rating.between' => 'Rating harus antara 1 sampai 5.',
            'jenis_kunjungan.in' => 'Pilihan tipe kunjungan tidak valid.',
        ]);

        RateLimiter::hit($rateKey, 600);

        $data['nama_pengunjung'] = trim($data['nama_pengunjung']);
        $data['komentar'] = isset($data['komentar']) && trim($data['komentar']) !== '' ? trim($data['komentar']) : null;
        $data['jenis_kunjungan'] = ! empty($data['jenis_kunjungan']) ? $data['jenis_kunjungan'] : null;
        $data['menu_favorit'] = isset($data['menu_favorit']) && trim($data['menu_favorit']) !== '' ? trim($data['menu_favorit']) : null;

        $perluModerasi = $this->perluModerasi($data['nama_pengunjung'], $data['komentar'], $data['menu_favorit']);

        Ulasan::create($data + [
            'status_moderasi' => $perluModerasi ? Ulasan::STATUS_MENUNGGU : Ulasan::STATUS_TAMPIL,
            'tanggal_ulasan' => today()->toDateString(),
        ]);

        if ($perluModerasi) {
            return redirect()->route('ulasan.index')->with('success', 'Terima kasih, ulasan kamu sudah diterima dan menunggu peninjauan staf.');
        }

        return redirect()->route('ulasan.index')->with('success', 'Terima kasih, ulasan kamu sudah tersimpan.');
    }

    private function perluModerasi(?string ...$teks): bool
    {
        $gabungan = mb_strtolower(implode(' ', array_filter($teks)));
        if ($gabungan === '') {
            return false;
        }

        if (preg_match('/(https?:\/\/|www\.)/i', $gabungan)) {
            return true;
        }

        foreach (self::KATA_TERLARANG as $kata) {
            if (preg_match('/\b'.preg_quote($kata, '/').'\b/u', $gabungan)) {
                return true;
            }
        }

        return false;
    }
}
