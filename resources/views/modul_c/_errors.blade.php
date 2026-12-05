@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Data belum bisa disimpan:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif
