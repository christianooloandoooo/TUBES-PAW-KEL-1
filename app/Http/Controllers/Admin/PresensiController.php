<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class PresensiController extends Controller
{
    public const STATUS = ['hadir', 'izin', 'sakit', 'alpa'];

    public function index(Request $request)
    {
        $query = Presensi::with(['user', 'shift'])
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->input('dari')))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->input('sampai')))
            ->when($request->filled('user'), fn ($q) => $q->where('user_id', $request->integer('user')))
            ->when(in_array($request->input('status'), self::STATUS, true), fn ($q) => $q->where('status_kehadiran', $request->input('status')));

        return view('admin.presensi.index', [
            'daftar' => $query->orderByDesc('tanggal')->orderBy('user_id')->paginate(15)->withQueryString(),
            'daftarUser' => User::orderBy('name')->get(),
            'daftarStatus' => self::STATUS,
        ]);
    }

    /** Rekap kehadiran per orang untuk satu bulan. */
    public function rekap(Request $request)
    {
        $bulan = preg_match('/^\d{4}-\d{2}$/', (string) $request->input('bulan')) ? $request->input('bulan') : now()->format('Y-m');
        $awal = Carbon::createFromFormat('Y-m-d', $bulan.'-01')->startOfMonth();

        $data = Presensi::whereBetween('tanggal', [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()])
            ->get()
            ->groupBy('user_id');

        $baris = User::orderBy('name')->get()->map(function ($u) use ($data) {
            $p = $data->get($u->id, collect());

            return (object) [
                'user' => $u,
                'hadir' => $p->where('status_kehadiran', 'hadir')->count(),
                'izin' => $p->where('status_kehadiran', 'izin')->count(),
                'sakit' => $p->where('status_kehadiran', 'sakit')->count(),
                'alpa' => $p->where('status_kehadiran', 'alpa')->count(),
            ];
        });

        return view('admin.presensi.rekap', ['baris' => $baris, 'bulan' => $bulan, 'awal' => $awal]);
    }

    public function create()
    {
        return view('admin.presensi.form', $this->dataForm(new Presensi(['tanggal' => today(), 'status_kehadiran' => 'hadir'])));
    }

    public function store(Request $request)
    {
        Presensi::create($this->validasi($request));

        return redirect()->route('admin.presensi.index')->with('success', 'Data presensi berhasil ditambahkan.');
    }

    public function edit(Presensi $presensi)
    {
        return view('admin.presensi.form', $this->dataForm($presensi));
    }

    public function update(Request $request, Presensi $presensi)
    {
        $presensi->update($this->validasi($request, $presensi));

        return redirect()->route('admin.presensi.index')->with('success', 'Data presensi berhasil diperbarui.');
    }

    public function destroy(Presensi $presensi)
    {
        $presensi->delete();

        return back()->with('success', 'Data presensi berhasil dihapus.');
    }

    private function dataForm(Presensi $presensi): array
    {
        return [
            'presensi' => $presensi,
            'daftarUser' => User::orderBy('name')->get(),
            'daftarShift' => Shift::orderBy('jam_mulai')->get(),
            'daftarStatus' => self::STATUS,
        ];
    }

    private function validasi(Request $request, ?Presensi $presensi = null): array
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'shift_id' => 'required|exists:shift,id',
            'tanggal' => [
                'required', 'date',
                // satu orang hanya boleh punya satu presensi per tanggal
                function ($attribute, $value, $fail) use ($request, $presensi) {
                    $ada = Presensi::where('user_id', $request->input('user_id'))
                        ->whereDate('tanggal', $value)
                        ->when($presensi, fn ($q) => $q->where('id', '!=', $presensi->id))
                        ->exists();
                    if ($ada) {
                        $fail('Orang ini sudah punya data presensi di tanggal tersebut.');
                    }
                },
            ],
            'status_kehadiran' => ['required', Rule::in(self::STATUS)],
            'jam_masuk' => 'nullable|date_format:H:i|required_if:status_kehadiran,hadir',
            'jam_pulang' => 'nullable|date_format:H:i',
        ], [
            'jam_masuk.required_if' => 'Jam masuk wajib diisi untuk status hadir.',
        ]);

        // izin, sakit, alpa tidak punya jam masuk dan pulang
        if ($data['status_kehadiran'] !== 'hadir') {
            $data['jam_masuk'] = null;
            $data['jam_pulang'] = null;
        }

        return $data;
    }
}
