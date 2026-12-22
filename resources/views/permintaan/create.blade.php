@extends('layouts.app')

@section('isi')
    <h2>Buat Permintaan</h2>

    <form method="POST" action="{{ route('permintaan.store') }}">
        @csrf
        <p>Jadwal:
            <select name="jadwal_id">
                @foreach ($jadwals as $j)
                    <option value="{{ $j->id }}">{{ $j->kode }} - {{ $j->nama }}</option>
                @endforeach
            </select>
        </p>
        <p>Catatan:<br><textarea name="catatan"></textarea></p>
        <button>Kirim</button>
    </form>

    <a href="{{ route('permintaan.index') }}">Kembali</a>
@endsection