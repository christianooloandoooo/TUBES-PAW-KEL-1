<?php

namespace App\Http\Controllers\ModulC\Publik;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use App\Models\Reservasi;
use App\Support\ReservasiMeja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;

class ReservasiPublikController extends Controller
{
    public function create()
    {
        return view('modul_c.publik.reservasi', [
            'kapasitasMaks' => (int) Meja::max('kapasitas'),
            'jamBuka' => ReservasiMeja::JAM_BUKA,
            'lastSeating' => ReservasiMeja::LAST_SEATING,
            'jamTutup' => ReservasiMeja::JAM_TUTUP,
            'slotJam' => ReservasiMeja::slotJam(),
            'durasiPilihan' => ReservasiMeja::DURASI_PILIHAN,
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'no_hp' => ReservasiMeja::bersihkanNoHp($request->input('no_hp')),
        ]);

        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'waktu_reservasi' => ['required', 'date_format:H:i', Rule::in(ReservasiMeja::slotJam())],
            'jumlah_orang' => 'required|integer|min:1|max:50',
            'durasi_menit' => ['required', 'integer', Rule::in(array_keys(ReservasiMeja::DURASI_PILIHAN))],
            'catatan' => 'nullable|string|max:500',
        ], [
            'no_hp.regex' => 'Nomor HP tidak valid (contoh: 081234567890 atau +6281234567890).',
            'tanggal_reservasi.after_or_equal' => 'Tanggal reservasi tidak boleh sebelum hari ini.',
            'waktu_reservasi.in' => 'Pilih jam reservasi yang tersedia antara '.ReservasiMeja::JAM_BUKA.' s.d. '.ReservasiMeja::LAST_SEATING.'.',
            'durasi_menit.in' => 'Pilihan durasi kunjungan tidak valid.',
        ]);

        // Reservasi hari ini harus untuk jam yang belum lewat
        if ($data['tanggal_reservasi'] === today()->toDateString() && $data['waktu_reservasi'] <= now()->format('H:i')) {
            return back()->withInput()->withErrors(['waktu_reservasi' => 'Jam reservasi sudah lewat. Pilih jam yang masih ke depan.']);
        }

        $data['no_hp'] = ReservasiMeja::normalisasiNoHp($data['no_hp']);
        $data['catatan'] = isset($data['catatan']) && trim($data['catatan']) !== '' ? trim($data['catatan']) : null;

        $meja = ReservasiMeja::cariMeja(
            $data['tanggal_reservasi'],
            $data['waktu_reservasi'],
            (int) $data['jumlah_orang'],
            (int) $data['durasi_menit']
        );

        if (! $meja) {
            return back()->withInput()->withErrors([
                'jumlah_orang' => 'Maaf, tidak ada meja yang tersedia untuk '.$data['jumlah_orang'].' orang pada tanggal, jam, dan durasi tersebut. Silakan pilih jam lain.',
            ]);
        }

        $reservasi = Reservasi::create($data + [
            'meja_id' => $meja->id,
            'status_reservasi' => 'menunggu',
        ]);

        // Link bertanda tangan: hanya pemesan yang memegang link ini yang bisa melihat reservasinya
        return redirect()->to(URL::signedRoute('reservasi.sukses', ['reservasi' => $reservasi->id]));
    }

    public function sukses(Reservasi $reservasi)
    {
        $reservasi->load('meja');

        return view('modul_c.publik.reservasi_sukses', compact('reservasi'));
    }
}
