<div class="col-md-6 col-lg-4">
    <div class="card h-100">
        @if ($item->foto)
            @include('partials.bingkai', ['foto' => $item->foto, 'teks' => $item->judul, 'kelas' => 'foto-kartu card-img-top'])
        @else
            <div class="foto-kartu kosong">Belum ada foto</div>
        @endif
        <div class="card-body p-4">
            <div class="label-berita">Kec. {{ $item->kecamatan->nama }} · {{ $item->kategori->nama }}</div>
            <h3 class="judul-kartu mt-2"><a class="stretched-link link-body-emphasis text-decoration-none" href="{{ route('berita.detail', $item) }}">{{ $item->judul }}</a></h3>
            <p class="text-secondary mb-0">{{ $item->tanggal->format('d-m-Y') }}</p>
        </div>
    </div>
</div>
