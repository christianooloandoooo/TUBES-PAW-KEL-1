@extends('layouts.public')
@section('title', 'Ulasan')
@use('App\Models\Ulasan')

@push('styles')
<style>
    .star-rating {
        display: inline-flex;
        align-items: center;
        gap: .25rem;
    }
    .star-rating input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .star-rating label {
        font-size: 1.85rem;
        line-height: 1;
        color: #d1d5db;
        cursor: pointer;
        transition: transform .12s ease, color .12s ease;
        user-select: none;
    }
    .star-rating label:hover {
        transform: scale(1.1);
    }
    .star-rating label.is-active {
        color: #f59e0b;
    }
    .honeypot-field {
        position: absolute;
        left: -9999px;
        width: 1px;
        height: 1px;
        overflow: hidden;
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Ulasan Pengunjung</h2>
            <p class="text-muted mb-0">
                Rata-rata <strong>{{ $rataRata }}</strong> / 5 dari <strong>{{ $total }}</strong> ulasan terverifikasi.
            </p>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Ringkasan Distribusi Bintang + Form Ulasan --}}
        <div class="col-lg-5">
            {{-- Ringkasan Distribusi Bintang --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="text-center px-3 py-2 bg-light rounded-3">
                            <div class="fs-2 fw-bold text-danger lh-1">{{ number_format($rataRata, 1) }}</div>
                            <div class="text-warning small mt-1">
                                @for ($s = 1; $s <= 5; $s++)
                                    {{ $s <= round($rataRata) ? '★' : '☆' }}
                                @endfor
                            </div>
                            <div class="small text-muted">{{ $total }} ulasan</div>
                        </div>
                        <div class="flex-grow-1">
                            @foreach ($distribusi as $bintang => $info)
                                <div class="d-flex align-items-center gap-2 small mb-1">
                                    <span class="text-nowrap" style="width: 34px;">{{ $bintang }} <span class="text-warning">&#9733;</span></span>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar"
                                            style="width: {{ $info['persen'] }}%"
                                            aria-valuenow="{{ $info['persen'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="text-muted text-end" style="width: 26px;">{{ $info['jumlah'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Tulis Ulasan --}}
            <div class="card shadow-sm" id="form-ulasan-card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Tulis Ulasan</h5>
                    @include('modul_c._errors')

                    <form method="POST" action="{{ route('ulasan.store') }}" novalidate>
                        @csrf

                        {{-- Honeypot anti-bot --}}
                        <div class="honeypot-field" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="nama_pengunjung">Nama Anda</label>
                            <input id="nama_pengunjung" name="nama_pengunjung" value="{{ old('nama_pengunjung') }}"
                                class="form-control" maxlength="100" placeholder="Contoh: Rina" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block mb-1">Rating</label>
                            @php
                                $ratingLabels = [
                                    1 => '1 - Kurang',
                                    2 => '2 - Cukup',
                                    3 => '3 - Baik',
                                    4 => '4 - Memuaskan',
                                    5 => '5 - Sangat Puas',
                                ];
                                $oldRating = (int) old('rating');
                            @endphp
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="star-rating" id="star-rating-group" role="radiogroup" aria-label="Pilih rating 1 sampai 5 bintang">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <input type="radio" name="rating" id="rating-{{ $i }}" value="{{ $i }}" @checked($oldRating === $i) required>
                                        <label for="rating-{{ $i }}" data-star="{{ $i }}" title="{{ $ratingLabels[$i] }}">&#9733;</label>
                                    @endfor
                                </div>
                                <span class="small fw-semibold text-muted" id="rating-label-text">
                                    {{ $ratingLabels[$oldRating] ?? 'Klik bintang untuk memberi nilai' }}
                                </span>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small" for="jenis_kunjungan">
                                    Tipe Kunjungan <span class="text-muted fw-normal">(opsional)</span>
                                </label>
                                <select id="jenis_kunjungan" name="jenis_kunjungan" class="form-select">
                                    <option value="">Pilih tipe</option>
                                    @foreach (Ulasan::JENIS_KUNJUNGAN as $kode => $label)
                                        <option value="{{ $kode }}" @selected(old('jenis_kunjungan') === $kode)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small" for="menu_favorit">
                                    Menu Favorit <span class="text-muted fw-normal">(opsional)</span>
                                </label>
                                <input id="menu_favorit" name="menu_favorit" list="daftar-menu-favorit"
                                    value="{{ old('menu_favorit') }}" class="form-control" maxlength="100"
                                    placeholder="mis. Coto Makassar">
                                <datalist id="daftar-menu-favorit">
                                    @foreach ($daftarMenu as $namaMenu)
                                        <option value="{{ $namaMenu }}"></option>
                                    @endforeach
                                </datalist>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="komentar">
                                Komentar <span class="text-muted fw-normal small">(opsional)</span>
                            </label>
                            <textarea id="komentar" name="komentar" rows="3" maxlength="500" class="form-control"
                                placeholder="Ceritakan pengalaman rasa, pelayanan, atau suasana tempat...">{{ old('komentar') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100">
                            <i class="bi bi-send me-1"></i>
                            Kirim Ulasan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Sorting & Daftar Ulasan --}}
        <div class="col-lg-7">
            @if ($total > 0)
                <form method="GET" action="{{ route('ulasan.index') }}" class="card shadow-sm mb-3">
                    <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="fw-semibold small text-muted">Menampilkan {{ $daftar->total() }} ulasan</span>
                        <div class="d-flex flex-wrap gap-2">
                            <select name="kunjungan" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()" aria-label="Filter tipe kunjungan">
                                <option value="">Semua kunjungan</option>
                                @foreach (Ulasan::JENIS_KUNJUNGAN as $kode => $label)
                                    <option value="{{ $kode }}" @selected($kunjunganAktif === $kode)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <select name="urut" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()" aria-label="Urutkan ulasan">
                                <option value="terbaru" @selected($urutAktif === 'terbaru')>Terbaru</option>
                                <option value="rating_desc" @selected($urutAktif === 'rating_desc')>Rating Tertinggi</option>
                                <option value="rating_asc" @selected($urutAktif === 'rating_asc')>Rating Terendah</option>
                            </select>
                        </div>
                    </div>
                </form>

                @forelse ($daftar as $u)
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <div>
                                    <strong class="fs-6">{{ $u->nama_pengunjung }}</strong>
                                    @if ($u->labelJenisKunjungan())
                                        <span class="badge text-bg-light border text-dark ms-1">{{ $u->labelJenisKunjungan() }}</span>
                                    @endif
                                    @if ($u->menu_favorit)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1">
                                            Favorit: {{ $u->menu_favorit }}
                                        </span>
                                    @endif
                                </div>
                                <span class="text-muted small text-nowrap">{{ $u->tanggal_ulasan->format('d-m-Y') }}</span>
                            </div>
                            <div class="text-warning mb-1">
                                {{ str_repeat('★', $u->rating) }}<span class="text-muted">{{ str_repeat('★', 5 - $u->rating) }}</span>
                                <span class="small text-muted ms-1">({{ $u->rating }}/5)</span>
                            </div>
                            @if ($u->komentar)
                                <p class="mb-0">{{ $u->komentar }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-4">
                            <p class="text-muted mb-2">Belum ada ulasan yang cocok dengan filter ini.</p>
                            <a href="{{ route('ulasan.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua Ulasan</a>
                        </div>
                    </div>
                @endforelse

                {{ $daftar->links('pagination::bootstrap-5') }}
            @else
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5 px-4">
                        <div class="fs-1 text-warning mb-2">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <h5 class="fw-bold mb-2">Belum ada ulasan pengunjung</h5>
                        <p class="text-muted mb-4">
                            Jadilah pengunjung pertama yang membagikan pengalaman menikmati Coto Makassar Gowa.
                            Ulasanmu membantu tamu lain memilih menu terbaik!
                        </p>
                        <button type="button" class="btn btn-danger" id="btn-cta-tulis-ulasan">
                            <i class="bi bi-pencil-square me-1"></i>
                            Tulis Ulasan Pertama
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ratingLabels = {
        1: '1 - Kurang',
        2: '2 - Cukup',
        3: '3 - Baik',
        4: '4 - Memuaskan',
        5: '5 - Sangat Puas'
    };

    const starGroup = document.getElementById('star-rating-group');
    const labelText = document.getElementById('rating-label-text');
    const ctaBtn = document.getElementById('btn-cta-tulis-ulasan');
    const namaInput = document.getElementById('nama_pengunjung');

    if (starGroup) {
        const starLabels = Array.from(starGroup.querySelectorAll('label[data-star]'));
        const radioInputs = Array.from(starGroup.querySelectorAll('input[name="rating"]'));

        function selectedRating() {
            const checked = radioInputs.find((r) => r.checked);
            return checked ? parseInt(checked.value, 10) : 0;
        }

        function paintStars(nilai) {
            starLabels.forEach((lbl) => {
                const starVal = parseInt(lbl.dataset.star, 10);
                lbl.classList.toggle('is-active', starVal <= nilai);
            });
            if (labelText) {
                labelText.textContent = ratingLabels[nilai] || 'Klik bintang untuk memberi nilai';
            }
        }

        starLabels.forEach((lbl) => {
            const val = parseInt(lbl.dataset.star, 10);
            lbl.addEventListener('mouseenter', () => paintStars(val));
            lbl.addEventListener('click', () => {
                const target = document.getElementById('rating-' + val);
                if (target) target.checked = true;
                paintStars(val);
            });
        });

        starGroup.addEventListener('mouseleave', () => paintStars(selectedRating()));
        radioInputs.forEach((r) => {
            r.addEventListener('change', () => paintStars(selectedRating()));
        });

        paintStars(selectedRating());
    }

    if (ctaBtn && namaInput) {
        ctaBtn.addEventListener('click', () => {
            namaInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => namaInput.focus(), 200);
        });
    }
});
</script>
@endpush
