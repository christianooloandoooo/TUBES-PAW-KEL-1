@extends('layouts.public')

@section('title', 'Menu')

@push('styles')
<style>
    input.no-spinner::-webkit-outer-spin-button,
    input.no-spinner::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input.no-spinner[type="number"] {
        -moz-appearance: textfield;
        appearance: textfield;
    }

    /* Kontrol jumlah pesanan */
    .qty-control {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 5px;
        background: #fff8f8;
        border: 1px solid #f0d3d8;
        border-radius: 12px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .qty-control:focus-within {
        border-color: #a80024;
        box-shadow: 0 0 0 3px rgba(168, 0, 36, .08);
    }

    .qty-control .qty-btn {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 9px;
        background: #a80024;
        color: #fff;
        font-size: 20px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition:
            background .2s ease,
            transform .15s ease,
            box-shadow .2s ease;
    }

    .qty-control .qty-btn:hover:not(:disabled) {
        background: #80001b;
        box-shadow: 0 3px 8px rgba(168, 0, 36, .2);
    }

    .qty-control .qty-btn:active:not(:disabled) {
        transform: scale(.88);
        background: #600018;
    }

    .qty-control .qty-btn:focus-visible {
        outline: 3px solid rgba(168, 0, 36, .25);
        outline-offset: 2px;
    }

    .qty-control .qty-btn:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .qty-control .qty-input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        color: #80001b;
        font-size: 16px;
        font-weight: 700;
        box-shadow: none !important;
    }

    .qty-control .qty-input:focus {
        outline: none;
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1">Menu</h2>
            <p class="text-muted mb-0">Pilih menu favoritmu dan pesan langsung dari katalog.</p>
        </div>
    </div>

    {{-- Pencarian, kategori, dan sorting harga --}}
    <form method="GET" action="{{ route('menu.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-sm-6 col-md-4">
            <label class="visually-hidden" for="q">Cari menu</label>
            <input id="q" name="q" value="{{ request('q') }}"
                class="form-control" placeholder="Cari menu, mis. coto">
        </div>

        <div class="col-6 col-sm-3 col-md-3">
            <label class="visually-hidden" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="form-select" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $k)
                    <option value="{{ $k->id }}"
                        @selected((string) request('kategori') === (string) $k->id)>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-sm-3 col-md-3">
            <label class="visually-hidden" for="sort">Urutkan</label>
            <select id="sort" name="sort" class="form-select" onchange="this.form.submit()">
                <option value="" @selected(request('sort') === null || request('sort') === '')>Urutkan harga</option>
                <option value="harga_asc" @selected(request('sort') === 'harga_asc')>Harga Terendah</option>
                <option value="harga_desc" @selected(request('sort') === 'harga_desc')>Harga Tertinggi</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark flex-grow-1">Cari</button>
            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Pesanan belum bisa dikirim:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($daftarMeja->isEmpty())
        <div class="alert alert-warning">
            Data meja belum tersedia. Silakan hubungi staf.
        </div>
    @endif

    {{-- Form pemesanan --}}
    <form id="form-pemesanan" method="POST" action="{{ route('pesan.store') }}">
        @csrf
        <div id="hidden-items-container"></div>

        @forelse ($kelompok as $kat)
            <h4 class="mt-4 mb-3">{{ $kat->nama_kategori }}</h4>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                @foreach ($kat->menu as $m)
                    @php
                        $habis = $m->status_menu === 'habis';
                    @endphp

                    <div class="col">
                        <div class="card h-100 shadow-sm {{ $habis ? 'opacity-75' : '' }}">

                            @if ($m->foto)
                                <img src="{{ asset('storage/'.$m->foto) }}"
                                    alt="{{ $m->nama_menu }}"
                                    class="card-img-top"
                                    style="height:180px;object-fit:cover">
                            @else
                                <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center"
                                    style="height:180px">
                                    Foto belum tersedia
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h5 class="card-title mb-1">{{ $m->nama_menu }}</h5>

                                    @if ($habis)
                                        <span class="badge bg-secondary">Habis</span>
                                    @endif
                                </div>

                                @if ($m->deskripsi)
                                    <p class="card-text text-muted small">
                                        {{ $m->deskripsi }}
                                    </p>
                                @endif

                                <div class="mt-auto">
                                    <div class="fw-bold text-danger fs-5 mb-2">
                                        Rp {{ number_format($m->harga, 0, ',', '.') }}
                                    </div>

                                    {{-- Daftar line item terpisah untuk menu ini --}}
                                    <div class="d-flex flex-column gap-1 mb-2"
                                        data-saved-list="{{ $m->id }}"></div>

                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-semibold mb-0"
                                            for="qty-{{ $m->id }}">
                                            Jumlah pesanan
                                        </label>

                                        <button type="button"
                                            class="btn btn-link btn-sm p-0 text-decoration-none text-danger toggle-note-btn"
                                            data-note-toggle="{{ $m->id }}"
                                            @disabled($habis)>
                                            + Catatan
                                        </button>
                                    </div>

                                    {{-- Tombol jumlah pesanan minimalis --}}
                                    <div class="qty-control">
                                        <button type="button"
                                            class="qty-btn"
                                            aria-label="Kurangi jumlah"
                                            data-target="qty-{{ $m->id }}"
                                            data-step="-1"
                                            @disabled($habis)>
                                            −
                                        </button>

                                        <input
                                            id="qty-{{ $m->id }}"
                                            type="number"
                                            class="form-control text-center qty qty-input no-spinner"
                                            value="0"
                                            min="0"
                                            max="50"
                                            data-menu-id="{{ $m->id }}"
                                            data-nama="{{ $m->nama_menu }}"
                                            data-harga="{{ (float) $m->harga }}"
                                            @disabled($habis)
                                        >

                                        <button type="button"
                                            class="qty-btn"
                                            aria-label="Tambah jumlah"
                                            data-target="qty-{{ $m->id }}"
                                            data-step="1"
                                            @disabled($habis)>
                                            +
                                        </button>
                                    </div>

                                    {{-- Panel catatan opsional per item --}}
                                    <div class="mt-2 p-2 bg-light rounded border d-none"
                                        data-note-box="{{ $m->id }}">
                                        <input type="text"
                                            class="form-control form-control-sm mb-2 item-note-input"
                                            data-note-input="{{ $m->id }}"
                                            maxlength="150"
                                            placeholder="Catatan (opsional)...">

                                        <button type="button"
                                            class="btn btn-outline-danger btn-sm w-100 split-item-btn"
                                            data-split-menu="{{ $m->id }}">
                                            + Pisah dengan catatan berbeda
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="alert alert-info">
                Tidak ada menu yang cocok.
            </div>
        @endforelse

        {{-- Informasi pelanggan --}}
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Informasi Pemesanan</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_pelanggan" class="form-label">
                            Nama Pelanggan
                        </label>

                        <input type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            class="form-control"
                            value="{{ old('nama_pelanggan') }}"
                            maxlength="100"
                            placeholder="Masukkan nama pelanggan">
                    </div>

                    <div class="col-md-6">
                        <label for="meja_id" class="form-label">
                            Nomor Meja
                        </label>

                        <select name="meja_id" id="meja_id"
                            class="form-select" required>
                            <option value="">Pilih nomor meja</option>

                            @foreach ($daftarMeja as $meja)
                                <option value="{{ $meja->id }}"
                                    @selected((string) old('meja_id') === (string) $meja->id)>
                                    Meja {{ $meja->nomor_meja }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan pesanan --}}
        <div class="position-sticky bottom-0 bg-white border rounded shadow p-3 mt-4"
            style="z-index:10">
            <div id="summary-badges" class="d-flex flex-wrap gap-2 mb-2 d-none"></div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="text-muted small">
                        Jumlah item: <span id="jumlah-item">0</span>
                    </div>

                    <div class="fw-bold fs-4 text-danger" id="total">
                        Rp 0
                    </div>
                </div>

                <button type="submit"
                    class="btn btn-danger btn-lg"
                    id="btn-pesan"
                    @disabled($daftarMeja->isEmpty() || $kelompok->isEmpty())>
                    <i class="bi bi-cart-check"></i>
                    Buat Pesanan
                </button>
            </div>
        </div>
    </form>

    {{-- Modal Konfirmasi Pesanan --}}
    <div class="modal fade" id="modalKonfirmasiPesanan" tabindex="-1"
        aria-labelledby="modalKonfirmasiPesananLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">

                <div class="modal-header text-white" style="background: #a80024;">
                    <h5 class="modal-title text-white fw-bold" id="modalKonfirmasiPesananLabel">
                        <i class="bi bi-receipt-cutoff me-1"></i>
                        Konfirmasi Pesanan
                    </h5>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Tutup">
                    </button>
                </div>

                <div class="modal-body">
                    <div class="bg-light rounded-3 p-3 mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Nama Pelanggan</span>
                            <span class="fw-semibold" id="konfirmasi-nama">-</span>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Nomor Meja</span>
                            <span class="fw-semibold" id="konfirmasi-meja">-</span>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Daftar Menu yang Dipesan</h6>
                    <ul class="list-group mb-3" id="konfirmasi-daftar-menu"></ul>

                    <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <span class="text-muted small">
                            Total (<span id="konfirmasi-jumlah-item">0</span> item)
                        </span>

                        <span class="fw-bold fs-5 text-danger" id="konfirmasi-total">
                            Rp 0
                        </span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                        Ubah Lagi
                    </button>

                    <button type="button"
                        class="btn btn-danger"
                        id="btn-konfirmasi-pesan">
                        <i class="bi bi-check2-circle me-1"></i>
                        Ya, Pesan Sekarang
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formPemesanan = document.getElementById('form-pemesanan');
    const hiddenContainer = document.getElementById('hidden-items-container');
    const qtyInputs = document.querySelectorAll('.qty');
    const totalEl = document.getElementById('total');
    const itemEl = document.getElementById('jumlah-item');
    const summaryBadgesEl = document.getElementById('summary-badges');
    const tombolPesan = document.getElementById('btn-pesan');

    const konfirmasiModalEl = document.getElementById('modalKonfirmasiPesanan');
    const konfirmasiModal = (konfirmasiModalEl && typeof bootstrap !== 'undefined')
        ? new bootstrap.Modal(konfirmasiModalEl)
        : null;

    const konfirmasiNamaEl = document.getElementById('konfirmasi-nama');
    const konfirmasiMejaEl = document.getElementById('konfirmasi-meja');
    const konfirmasiDaftarEl = document.getElementById('konfirmasi-daftar-menu');
    const konfirmasiJumlahItemEl = document.getElementById('konfirmasi-jumlah-item');
    const konfirmasiTotalEl = document.getElementById('konfirmasi-total');
    const tombolKonfirmasi = document.getElementById('btn-konfirmasi-pesan');
    const namaInput = document.getElementById('nama_pelanggan');
    const mejaSelect = document.getElementById('meja_id');

    // Line item tersimpan untuk catatan yang dipisah per item
    let savedLineItems = [];
    let manualNoteOpen = {};
    let sudahKonfirmasi = false;

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka || 0).toLocaleString('id-ID');
    }

    function qtyAman(val) {
        const n = parseInt(val, 10) || 0;
        return Math.max(0, Math.min(50, n));
    }

    function getNoteBox(menuId) {
        return document.querySelector(`[data-note-box="${menuId}"]`);
    }

    function getNoteInput(menuId) {
        return document.querySelector(`[data-note-input="${menuId}"]`);
    }

    function getQtyInput(menuId) {
        return document.getElementById(`qty-${menuId}`);
    }

    function updateNoteVisibility(menuId) {
        const qty = qtyAman(getQtyInput(menuId)?.value);
        const box = getNoteBox(menuId);

        if (!box) return;

        const shouldShow = qty > 0 || Boolean(manualNoteOpen[menuId]);
        box.classList.toggle('d-none', !shouldShow);
    }

    function kumpulkanSemuaItem() {
        const all = [];

        savedLineItems.forEach((it, idx) => {
            all.push({
                ...it,
                source: 'saved',
                savedIndex: idx,
                subtotal: it.harga * it.qty,
            });
        });

        qtyInputs.forEach((input) => {
            const qty = qtyAman(input.value);
            if (qty <= 0) return;

            const menuId = parseInt(input.dataset.menuId, 10);
            const harga = parseFloat(input.dataset.harga) || 0;
            const note = (getNoteInput(menuId)?.value || '').trim();

            all.push({
                menu_id: menuId,
                nama: input.dataset.nama || 'Menu',
                harga,
                qty,
                note,
                source: 'active',
                subtotal: harga * qty,
            });
        });

        const total = all.reduce((acc, it) => acc + it.subtotal, 0);
        const jumlahItem = all.reduce((acc, it) => acc + it.qty, 0);

        return { items: all, total, jumlahItem };
    }

    function renderSavedListsAndSummary(ringkasan) {
        document.querySelectorAll('[data-saved-list]').forEach((container) => {
            const menuId = parseInt(
                container.dataset.menuList || container.dataset.savedList,
                10
            );

            container.innerHTML = '';

            savedLineItems.forEach((it, idx) => {
                if (it.menu_id !== menuId) return;

                const row = document.createElement('div');
                row.className = 'd-flex justify-content-between align-items-center gap-2 bg-light border rounded px-2 py-1 small';

                const text = document.createElement('span');
                text.textContent = `${it.qty}x` +
                    (it.note ? ` · ${it.note}` : ' · Tanpa catatan');

                const btns = document.createElement('div');
                btns.className = 'd-flex gap-1 flex-shrink-0';

                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'btn btn-sm btn-outline-secondary py-0 px-2';
                editBtn.textContent = 'Edit';
                editBtn.addEventListener('click', () => editSavedItem(idx));

                const delBtn = document.createElement('button');
                delBtn.type = 'button';
                delBtn.className = 'btn btn-sm btn-outline-danger py-0 px-2';
                delBtn.textContent = '×';

                delBtn.addEventListener('click', () => {
                    savedLineItems.splice(idx, 1);
                    hitungTotal();
                });

                btns.appendChild(editBtn);
                btns.appendChild(delBtn);
                row.appendChild(text);
                row.appendChild(btns);
                container.appendChild(row);
            });
        });

        summaryBadgesEl.innerHTML = '';

        if (ringkasan.items.length === 0) {
            summaryBadgesEl.classList.add('d-none');
            return;
        }

        summaryBadgesEl.classList.remove('d-none');

        ringkasan.items.forEach((it) => {
            const badge = document.createElement('button');
            badge.type = 'button';
            badge.className = 'btn btn-sm btn-light border text-start';
            badge.title = 'Klik untuk edit catatan';
            badge.textContent = `${it.qty}x ${it.nama}` +
                (it.note ? ` (${it.note})` : '');

            badge.addEventListener('click', () => {
                if (it.source === 'saved') {
                    editSavedItem(it.savedIndex);
                } else {
                    manualNoteOpen[it.menu_id] = true;
                    updateNoteVisibility(it.menu_id);

                    const noteInput = getNoteInput(it.menu_id);
                    noteInput?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    noteInput?.focus();
                }
            });

            summaryBadgesEl.appendChild(badge);
        });
    }

    function editSavedItem(idx) {
        const target = savedLineItems[idx];
        if (!target) return;

        const qtyInput = getQtyInput(target.menu_id);
        const noteInput = getNoteInput(target.menu_id);
        const curQty = qtyAman(qtyInput?.value);
        const curNote = (noteInput?.value || '').trim();

        savedLineItems.splice(idx, 1);

        if (curQty > 0) {
            savedLineItems.push({
                menu_id: target.menu_id,
                nama: target.nama,
                harga: target.harga,
                qty: curQty,
                note: curNote,
            });
        }

        if (qtyInput) qtyInput.value = target.qty;
        if (noteInput) noteInput.value = target.note;

        manualNoteOpen[target.menu_id] = true;
        updateNoteVisibility(target.menu_id);
        hitungTotal();

        noteInput?.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        noteInput?.focus();
    }

    function hitungTotal() {
        const ringkasan = kumpulkanSemuaItem();

        totalEl.textContent = formatRupiah(ringkasan.total);
        itemEl.textContent = ringkasan.jumlahItem;
        tombolPesan.disabled = ringkasan.jumlahItem === 0;

        renderSavedListsAndSummary(ringkasan);
    }

    function sinkronkanHiddenInputs(items) {
        hiddenContainer.innerHTML = '';

        items.forEach((item, index) => {
            const fields = {
                menu_id: item.menu_id,
                qty: item.qty,
                note: item.note || '',
            };

            Object.entries(fields).forEach(([key, val]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `items[${index}][${key}]`;
                input.value = val;
                hiddenContainer.appendChild(input);
            });
        });
    }

    function isiModalKonfirmasi(ringkasan) {
        const nama = namaInput ? namaInput.value.trim() : '';

        const mejaText = mejaSelect && mejaSelect.selectedIndex >= 0
            ? mejaSelect.options[mejaSelect.selectedIndex].text.trim()
            : '-';

        konfirmasiNamaEl.textContent = nama !== '' ? nama : 'Tidak diisi';
        konfirmasiMejaEl.textContent = mejaText || '-';
        konfirmasiJumlahItemEl.textContent = ringkasan.jumlahItem;
        konfirmasiTotalEl.textContent = formatRupiah(ringkasan.total);

        konfirmasiDaftarEl.innerHTML = '';

        ringkasan.items.forEach((item) => {
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-start gap-2';

            const kiri = document.createElement('div');

            const judul = document.createElement('div');
            judul.className = 'fw-semibold';
            judul.textContent = `${item.qty}x ${item.nama}`;

            kiri.appendChild(judul);

            if (item.note) {
                const noteEl = document.createElement('div');
                noteEl.className = 'small text-muted fst-italic';
                noteEl.textContent = `Catatan: "${item.note}"`;
                kiri.appendChild(noteEl);
            }

            const kanan = document.createElement('span');
            kanan.className = 'fw-semibold text-nowrap';
            kanan.textContent = formatRupiah(item.subtotal);

            li.appendChild(kiri);
            li.appendChild(kanan);
            konfirmasiDaftarEl.appendChild(li);
        });
    }

    // Tombol tambah dan kurangi jumlah
    document.querySelectorAll('[data-step]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.target);

            if (!input || input.disabled) return;

            const menuId = parseInt(input.dataset.menuId, 10);
            const perubahan = parseInt(button.dataset.step, 10);

            input.value = qtyAman(qtyAman(input.value) + perubahan);

            updateNoteVisibility(menuId);
            hitungTotal();

            // Efek tekan pada tombol
            button.animate(
                [
                    { transform: 'scale(1)' },
                    { transform: 'scale(.88)' },
                    { transform: 'scale(1)' }
                ],
                {
                    duration: 180,
                    easing: 'ease-out'
                }
            );
        });
    });

    qtyInputs.forEach((input) => {
        input.addEventListener('input', () => {
            const menuId = parseInt(input.dataset.menuId, 10);

            input.value = qtyAman(input.value);

            updateNoteVisibility(menuId);
            hitungTotal();
        });
    });

    document.querySelectorAll('[data-note-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const menuId = parseInt(btn.dataset.noteToggle, 10);

            manualNoteOpen[menuId] = !manualNoteOpen[menuId];

            updateNoteVisibility(menuId);

            if (manualNoteOpen[menuId]) {
                getNoteInput(menuId)?.focus();
            }
        });
    });

    document.querySelectorAll('.item-note-input').forEach((input) => {
        input.addEventListener('input', hitungTotal);
    });

    document.querySelectorAll('[data-split-menu]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const menuId = parseInt(btn.dataset.splitMenu, 10);
            const qtyInput = getQtyInput(menuId);
            const noteInput = getNoteInput(menuId);
            const qty = qtyAman(qtyInput?.value);

            if (qty <= 0) return;

            const note = (noteInput?.value || '').trim();

            const existingIdx = savedLineItems.findIndex(
                (it) => it.menu_id === menuId && it.note === note
            );

            if (existingIdx >= 0) {
                savedLineItems[existingIdx].qty = qtyAman(
                    savedLineItems[existingIdx].qty + qty
                );
            } else {
                savedLineItems.push({
                    menu_id: menuId,
                    nama: qtyInput.dataset.nama || 'Menu',
                    harga: parseFloat(qtyInput.dataset.harga) || 0,
                    qty,
                    note,
                });
            }

            qtyInput.value = 0;

            if (noteInput) noteInput.value = '';

            manualNoteOpen[menuId] = false;

            updateNoteVisibility(menuId);
            hitungTotal();
        });
    });

    formPemesanan?.addEventListener('submit', (e) => {
        if (sudahKonfirmasi) return;

        e.preventDefault();

        const ringkasan = kumpulkanSemuaItem();

        if (ringkasan.jumlahItem === 0) return;

        if (konfirmasiModal) {
            isiModalKonfirmasi(ringkasan);
            konfirmasiModal.show();
        }
    });

    tombolKonfirmasi?.addEventListener('click', () => {
        const ringkasan = kumpulkanSemuaItem();

        if (ringkasan.jumlahItem === 0) return;

        sinkronkanHiddenInputs(ringkasan.items);

        tombolKonfirmasi.disabled = true;
        sudahKonfirmasi = true;

        formPemesanan.submit();
    });

    hitungTotal();
});
</script>
@endpush
