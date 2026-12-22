<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Permintaan;
use App\Support\KodePermintaan;
use Illuminate\Http\Request;

class PermintaanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $permintaans = Permintaan::with(['user', 'jadwal'])
            ->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->get();

        return view('permintaan.index', compact('permintaans'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->role === 'pemohon', 403);

        return view('permintaan.create', ['jadwals' => Jadwal::all()]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'pemohon', 403);

        $data = $request->validate([
            'jadwal_id' => 'required|integer|exists:jadwals,id',
            'catatan' => 'required|string|max:200',
        ]);

        $p = new Permintaan();
        $p->kode = KodePermintaan::baru();
        $p->user_id = $request->user()->id;
        $p->jadwal_id = $data['jadwal_id'];
        $p->catatan = $data['catatan'];
        $p->status = 'menunggu';
        $p->save();

        return redirect()->route('permintaan.index')->with('sukses', 'Permintaan terkirim.');
    }

    public function show(Request $request, Permintaan $permintaan)
    {
        abort_unless(
            $request->user()->role === 'admin'
            || $permintaan->user_id === $request->user()->id,
            403
        );

        return view('permintaan.show', compact('permintaan'));
    }

    public function putuskan(Request $request, Permintaan $permintaan)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'required|string|max:200',
        ]);

        $jumlah = Permintaan::whereKey($permintaan->id)
            ->where('status', 'menunggu')
            ->update($data);

        abort_if($jumlah === 0, 409);

        return redirect()->route('permintaan.show', $permintaan)->with('sukses', 'Keputusan disimpan.');
    }

    public function batal(Request $request, Permintaan $permintaan)
    {
        abort_unless(
            $request->user()->role === 'pemohon'
            && $permintaan->user_id === $request->user()->id,
            403
        );

        $jumlah = Permintaan::whereKey($permintaan->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan']);

        abort_if($jumlah === 0, 409);

        return redirect()->route('permintaan.index')->with('sukses', 'Permintaan dibatalkan.');
    }
}