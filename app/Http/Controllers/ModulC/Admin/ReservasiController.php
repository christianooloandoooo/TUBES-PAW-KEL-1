<?php

namespace App\Http\Controllers\ModulC\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use App\Models\Reservasi;
use App\Support\ReservasiMeja;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));

        $query = Reservasi::with('meja')
            ->when(in_array($request->input('status'), ReservasiMeja::STATUS, true), fn ($x) => $x->where('status_reservasi', $request->input('status')))
            ->when($request->filled('tanggal'), fn ($x) => $x->whereDate('tanggal_reservasi', $request->input('tanggal')))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('nama_pelanggan', 'like', "%{$q}%")->orWhere('no_hp', 'like', "%{$q}%")));

        match ($request->input('urut')) {
            'terlama' => $query->orderBy('tanggal_reservasi')->orderBy('waktu_reservasi'),
            default => $query->orderByDesc('tanggal_reservasi')->orderByDesc('waktu_reservasi'),
        };

        return view('modul_c.admin.reservasi.index', [
            'daftar' => $query->paginate(10)->withQueryString(),
            'daftarStatus' => ReservasiMeja::STATUS,
        ]);
    }

    /** Input manual oleh staf (pelanggan reservasi lewat telepon atau datang langsung). */
    public function create()
    {
        return view('modul_c.admin.reservasi.form', ['daftarMeja' => Meja::orderBy('nomor_meja')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'waktu_reservasi' => 'required|date_format:H:i|after_or_equal:'.ReservasiMeja::JAM_BUKA.'|before_or_equal:'.ReservasiMeja::JAM_TUTUP,
            'jumlah_orang' => 'required|integer|min:1|max:50',
            'meja_id' => 'required|exists:meja,id',
        ], [
            'no_hp.regex' => 'Nomor HP tidak valid (contoh: 081234567890).',
            'waktu_reservasi.after_or_equal' => 'Jam reservasi minimal '.ReservasiMeja::JAM_BUKA.'.',
            'waktu_reservasi.before_or_equal' => 'Jam reservasi maksimal '.ReservasiMeja::JAM_TUTUP.'.',
        ]);

        $meja = Meja::findOrFail($data['meja_id']);
        if ($meja->kapasitas < $data['jumlah_orang']) {
            return back()->withInput()->withErrors(['meja_id' => 'Kapasitas meja '.$meja->nomor_meja.' hanya '.$meja->kapasitas.' orang.']);
        }
        if (! ReservasiMeja::mejaBebas($meja->id, $data['tanggal_reservasi'], $data['waktu_reservasi'])) {
            return back()->withInput()->withErrors(['meja_id' => 'Meja '.$meja->nomor_meja.' sudah dipesan di sekitar jam tersebut.']);
        }

        $data['status_reservasi'] = 'dikonfirmasi'; // dibuat staf, langsung terkonfirmasi
        Reservasi::create($data);

        return redirect()->route('admin.reservasi.index')->with('success', 'Reservasi berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $data = $request->validate(['status_reservasi' => 'required|in:'.implode(',', ReservasiMeja::STATUS)]);

        if (! ReservasiMeja::bolehPindah($reservasi->status_reservasi, $data['status_reservasi'])) {
            return back()->with('error', 'Status tidak bisa diubah dari '.$reservasi->status_reservasi.' ke '.$data['status_reservasi'].'.');
        }

        $reservasi->update($data);

        return back()->with('success', 'Reservasi #'.$reservasi->id.' sekarang berstatus '.$data['status_reservasi'].'.');
    }
}
