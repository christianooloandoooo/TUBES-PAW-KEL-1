<?php

namespace App\Http\Controllers\ModulB;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Support\StatusPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $status = $request->input('status');

        $query = Pesanan::with('meja')
            ->withCount('detail')
            ->when(array_key_exists((string) $status, StatusPesanan::LABEL), fn ($x) => $x->where('status_pesanan', $status))
            ->when($request->filled('tanggal'), fn ($x) => $x->whereDate('waktu_pesan', $request->input('tanggal')))
            ->when($q !== '', function ($x) use ($q) {
                $x->where(function ($w) use ($q) {
                    $w->where('nama_pelanggan', 'like', "%{$q}%")
                        ->orWhereHas('meja', fn ($m) => $m->where('nomor_meja', 'like', "%{$q}%"));
                });
            });

        match ($request->input('urut')) {
            'terlama' => $query->orderBy('waktu_pesan'),
            'total_desc' => $query->orderByDesc('total'),
            'total_asc' => $query->orderBy('total'),
            default => $query->orderByDesc('waktu_pesan'),
        };

        return view('modul_b.admin.pesanan.index', [
            'daftar' => $query->paginate(15)->withQueryString(),
            'jumlahPerStatus' => Pesanan::select('status_pesanan', DB::raw('count(*) as n'))
                ->groupBy('status_pesanan')
                ->pluck('n', 'status_pesanan'),
        ]);
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['meja', 'detail.menu']);

        return view('modul_b.admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status_pesanan' => ['required', 'in:'.implode(',', array_keys(StatusPesanan::LABEL))],
        ]);

        if (! StatusPesanan::bolehPindah($pesanan->status_pesanan, $data['status_pesanan'])) {
            return back()->with('error', 'Status tidak bisa diubah dari '
                .StatusPesanan::label($pesanan->status_pesanan).' ke '
                .StatusPesanan::label($data['status_pesanan']).'.');
        }

        $pesanan->update(['status_pesanan' => $data['status_pesanan']]);

        return back()->with('success', 'Pesanan #'.$pesanan->id.' sekarang berstatus '
            .StatusPesanan::label($pesanan->status_pesanan).'.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $nomor = $pesanan->id;
        $pesanan->delete();

        return back()->with('success', 'Pesanan #'.$nomor.' berhasil dihapus.');
    }
}
