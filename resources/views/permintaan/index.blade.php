@extends('layouts.app')

@section('isi')
    <h2>{{ auth()->user()->role === 'admin' ? 'Dasbor Admin' : 'Permintaan Saya' }}</h2>

    @if (auth()->user()->role === 'pemohon')
        <a href="{{ route('permintaan.create') }}">Buat permintaan</a>
    @endif

    <table border="1" cellpadding="5">
        <tr>
            <th>Kode</th><th>Pemohon</th><th>Jadwal</th><th>Catatan</th>
            <th>Status</th><th>Catatan admin</th><th>Aksi</th>
        </tr>
        @foreach ($permintaans as $p)
            <tr>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->jadwal->nama }}</td>
                <td>{{ $p->catatan }}</td>
                <td>{{ $p->status }}</td>
                <td>{{ $p->catatan_admin }}</td>
                <td>
                    <a href="{{ route('permintaan.show', $p) }}">Detail</a>
                    @if (auth()->id() === $p->user_id && $p->status === 'menunggu')
                        <form method="POST" action="{{ route('permintaan.batal', $p) }}">
                            @csrf
                            @method('PATCH')
                            <button>Batalkan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection