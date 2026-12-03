<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Shift;
use Illuminate\Http\Request;

class PresensiSayaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('admin.presensi_saya.index', [
            'hariIni' => $user->presensi()->with('shift')->whereDate('tanggal', today())->first(),
            'daftarShift' => Shift::orderBy('jam_mulai')->get(),
            'riwayat' => $user->presensi()->with('shift')->orderByDesc('tanggal')->limit(30)->get(),
        ]);
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['shift_id' => 'required|exists:shift,id']);

        if ($this->presensiHariIni($request)) {
            return back()->with('error', 'Kamu sudah mengisi presensi hari ini.');
        }

        Presensi::create([
            'user_id' => $request->user()->id,
            'shift_id' => $data['shift_id'],
            'tanggal' => today()->toDateString(),
            'jam_masuk' => now()->format('H:i:s'),
            'status_kehadiran' => 'hadir',
        ]);

        return back()->with('success', 'Absen masuk tercatat pukul '.now()->format('H:i').'.');
    }

    public function pulang(Request $request)
    {
        $presensi = $this->presensiHariIni($request);

        if (! $presensi || $presensi->status_kehadiran !== 'hadir' || ! $presensi->jam_masuk) {
            return back()->with('error', 'Kamu belum absen masuk hari ini.');
        }
        if ($presensi->jam_pulang) {
            return back()->with('error', 'Kamu sudah absen pulang hari ini.');
        }

        $presensi->update(['jam_pulang' => now()->format('H:i:s')]);

        return back()->with('success', 'Absen pulang tercatat pukul '.now()->format('H:i').'.');
    }

    /** Staf melaporkan izin atau sakit untuk hari ini. */
    public function izin(Request $request)
    {
        $data = $request->validate([
            'shift_id' => 'required|exists:shift,id',
            'status_kehadiran' => 'required|in:izin,sakit',
        ]);

        if ($this->presensiHariIni($request)) {
            return back()->with('error', 'Kamu sudah mengisi presensi hari ini.');
        }

        Presensi::create([
            'user_id' => $request->user()->id,
            'shift_id' => $data['shift_id'],
            'tanggal' => today()->toDateString(),
            'status_kehadiran' => $data['status_kehadiran'],
        ]);

        return back()->with('success', 'Keterangan '.$data['status_kehadiran'].' hari ini tercatat.');
    }

    private function presensiHariIni(Request $request): ?Presensi
    {
        return $request->user()->presensi()->whereDate('tanggal', today())->first();
    }
}
