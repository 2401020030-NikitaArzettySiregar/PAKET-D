@extends('layouts.app')

@section('isi')
    <h2>Detail {{ $permintaan->kode }}</h2>
    <p>Pemohon: {{ $permintaan->user->name }}</p>
    <p>Jadwal: {{ $permintaan->jadwal->nama }}</p>
    <p>Catatan: {{ $permintaan->catatan }}</p>
    <p>Status: {{ $permintaan->status }}</p>
    <p>Catatan admin: {{ $permintaan->catatan_admin }}</p>

    @if (auth()->user()->role === 'admin' && $permintaan->status === 'menunggu')
        <form method="POST" action="{{ route('permintaan.putuskan', $permintaan) }}">
            @csrf
            @method('PATCH')
            <select name="status">
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>
            <p>Catatan keputusan:<br><textarea name="catatan_admin"></textarea></p>
            <button>Simpan keputusan</button>
        </form>
    @endif

    <a href="{{ route('permintaan.index') }}">Kembali</a>
@endsection