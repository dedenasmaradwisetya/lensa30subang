<div class="col-md-6 col-lg-4">
    <div class="card h-100">
        @if ($item->foto)
            <img src="{{ asset('storage/'.$item->foto) }}" class="card-img-top foto-kartu" alt="{{ $item->judul }}">
        @else
            <div class="foto-kartu kosong">Belum ada foto</div>
        @endif
        <div class="card-body">
            <div class="label-berita">Kec. {{ $item->kecamatan->nama }} · {{ $item->kategori->nama }}</div>
            <h3 class="h5 mt-1"><a class="stretched-link link-dark text-decoration-none" href="{{ route('berita.detail', $item) }}">{{ $item->judul }}</a></h3>
            <p class="small text-secondary mb-0">{{ $item->tanggal->format('d-m-Y') }}</p>
        </div>
    </div>
</div>
