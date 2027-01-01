{{-- Foto tampil utuh (tegak atau mendatar). Sisi kosong diisi foto yang sama, diburamkan. --}}
<span class="bingkai {{ $kelas }}">
    <img class="bingkai-latar" src="{{ asset('storage/'.$foto) }}" alt="" aria-hidden="true">
    <img class="bingkai-foto" src="{{ asset('storage/'.$foto) }}" alt="{{ $teks }}">
</span>
