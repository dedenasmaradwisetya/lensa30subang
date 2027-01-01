@extends('layouts.admin')
@section('judul', 'Pengguna')

@section('isi')
<h1 class="h3 mb-3">Kelola Pengguna</h1>
<form class="row g-2 mb-3" method="get">
    <div class="col-md-5"><input class="form-control" name="q" value="{{ $q }}" placeholder="Cari nama, email, atau nomor HP..." aria-label="Cari"></div>
    <div class="col-md-auto d-grid"><button class="btn btn-outline-success">Cari</button></div>
</form>
<div class="table-responsive bg-body rounded border">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nama</th><th>Email</th><th>Nomor HP</th><th>Berita</th><th>Peran</th><th>Hapus</th></tr></thead>
        <tbody>
        @foreach ($daftar as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->no_hp ?? '-' }}</td>
                <td>{{ $u->berita_count }}</td>
                @if ($u->is(auth()->user()))
                    <td>{{ ucfirst($u->role) }} (Anda)</td>
                    <td>-</td>
                @else
                    <td>
                        <form class="d-flex gap-2" method="post" action="{{ route('admin.pengguna.update', $u) }}">
                            @csrf @method('put')
                            <select class="form-select form-select-sm" name="role" aria-label="Peran">
                                <option value="penulis" @selected($u->role === 'penulis')>Penulis</option>
                                <option value="admin" @selected($u->role === 'admin')>Admin</option>
                            </select>
                            <button class="btn btn-sm btn-outline-primary">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <form method="post" action="{{ route('admin.pengguna.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna beserta beritanya?')">
                            @csrf @method('delete')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
