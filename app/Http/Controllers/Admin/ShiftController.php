<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $daftar = Shift::withCount('presensi')->orderBy('jam_mulai')->get();

        return view('admin.shift.index', compact('daftar'));
    }

    public function create()
    {
        return view('admin.shift.form', ['shift' => new Shift()]);
    }

    public function store(Request $request)
    {
        Shift::create($this->validasi($request));

        return redirect()->route('admin.shift.index')->with('success', 'Shift berhasil ditambahkan.');
    }

    public function edit(Shift $shift)
    {
        return view('admin.shift.form', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $shift->update($this->validasi($request));

        return redirect()->route('admin.shift.index')->with('success', 'Shift berhasil diperbarui.');
    }

    public function destroy(Shift $shift)
    {
        if ($shift->presensi()->exists()) {
            return back()->with('error', 'Shift ini sudah dipakai di data presensi, jadi tidak bisa dihapus.');
        }

        $shift->delete();

        return back()->with('success', 'Shift berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        // jam selesai boleh lebih kecil dari jam mulai (shift yang melewati tengah malam), tapi tidak boleh sama
        return $request->validate([
            'nama_shift' => 'required|string|max:50',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|different:jam_mulai',
        ], [
            'jam_selesai.different' => 'Jam selesai tidak boleh sama dengan jam mulai.',
        ]);
    }
}
