@extends('layouts.public')
@section('title', 'Reservasi Meja')
@section('content')
    <div class="mx-auto" style="max-width: 640px">
        <div class="mb-3">
            <h2 class="fw-bold mb-1">Reservasi Meja</h2>
            <p class="text-muted mb-0">
                Isi data berikut, sistem akan memilihkan meja yang sesuai dan mencegah bentrok jadwal.
                Jam buka <strong>{{ $jamBuka }}–{{ $jamTutup }}</strong> (last seating <strong>{{ $lastSeating }}</strong>).
            </p>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                @include('modul_c._errors')
                @if ($kapasitasMaks === 0)
                    <div class="alert alert-warning">Data meja belum tersedia, reservasi belum bisa dilakukan.</div>
                @endif

                <form method="POST" action="{{ route('reservasi.store') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="nama_pelanggan">Nama Lengkap</label>
                        <input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                            class="form-control" maxlength="100" placeholder="Contoh: Andi Pratama" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="no_hp">No HP / WhatsApp</label>
                        <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}"
                            class="form-control" placeholder="081234567890" required>
                        <div class="form-text">
                            Format <code>08...</code> atau <code>+62...</code> diterima. Nomor ini dipakai staf untuk konfirmasi reservasi.
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="tanggal_reservasi">Tanggal Kunjungan</label>
                            <input id="tanggal_reservasi" type="date" name="tanggal_reservasi"
                                min="{{ today()->toDateString() }}"
                                value="{{ old('tanggal_reservasi', today()->toDateString()) }}"
                                class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="waktu_reservasi">Slot Jam Kedatangan</label>
                            <select id="waktu_reservasi" name="waktu_reservasi" class="form-select" required>
                                <option value="">Pilih slot jam</option>
                                @foreach ($slotJam as $slot)
                                    <option value="{{ $slot }}" @selected(old('waktu_reservasi') === $slot)>{{ $slot }} WITA</option>
                                @endforeach
                            </select>
                            <div class="form-text">Slot tersedia tiap 30 menit ({{ $jamBuka }}–{{ $lastSeating }}).</div>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="jumlah_orang">
                                Jumlah Orang
                                @if ($kapasitasMaks)
                                    <span class="text-muted fw-normal small">(maks. {{ $kapasitasMaks }})</span>
                                @endif
                            </label>
                            <input id="jumlah_orang" type="number" min="1" max="{{ $kapasitasMaks ?: 50 }}"
                                name="jumlah_orang" value="{{ old('jumlah_orang', 2) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="durasi_menit">Perkiraan Durasi Kunjungan</label>
                            <select id="durasi_menit" name="durasi_menit" class="form-select" required>
                                @foreach ($durasiPilihan as $menit => $labelDurasi)
                                    <option value="{{ $menit }}" @selected((int) old('durasi_menit', 120) === $menit)>{{ $labelDurasi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-3 mb-4">
                        <label class="form-label fw-semibold" for="catatan">
                            Catatan Khusus / Pre-order <span class="text-muted fw-normal small">(opsional)</span>
                        </label>
                        <textarea id="catatan" name="catatan" rows="3" maxlength="500" class="form-control"
                            placeholder="Contoh: butuh kursi anak, alergi kacang, rombongan keluarga, atau rencana pre-order menu...">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-danger btn-lg" @disabled($kapasitasMaks === 0)>
                            <i class="bi bi-calendar-check me-1"></i>
                            Kirim Reservasi
                        </button>
                        <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary btn-lg">
                            Lihat Menu
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tanggalInput = document.getElementById('tanggal_reservasi');
    const waktuSelect = document.getElementById('waktu_reservasi');
    if (!tanggalInput || !waktuSelect) return;

    const todayStr = '{{ today()->toDateString() }}';

    function updateSlotAvailability() {
        const isToday = tanggalInput.value === todayStr;
        const now = new Date();
        const currentHHMM = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');

        Array.from(waktuSelect.options).forEach(function (opt) {
            if (!opt.value) return;
            const passed = isToday && opt.value <= currentHHMM;
            opt.disabled = passed;
        });

        if (waktuSelect.selectedOptions[0] && waktuSelect.selectedOptions[0].disabled) {
            waktuSelect.value = '';
        }
    }

    tanggalInput.addEventListener('change', updateSlotAvailability);
    updateSlotAvailability();
});
</script>
@endpush
