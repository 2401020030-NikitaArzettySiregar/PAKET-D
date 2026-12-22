<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [];
        foreach (['admin' => 'admin', 'pemohon_1' => 'pemohon', 'pemohon_2' => 'pemohon'] as $nama => $role) {
            $akun[$nama] = User::create([
                'name' => $nama, 'username' => $nama,
                'password' => 'password', 'role' => $role,
            ]);
        }

        $jl01 = Jadwal::create(['kode' => 'JL01', 'nama' => 'Senin 09.00']);
        $jl02 = Jadwal::create(['kode' => 'JL02', 'nama' => 'Rabu 13.00']);

        foreach ([['KS01', 'pemohon_1', $jl01], ['KS02', 'pemohon_2', $jl02]] as [$kode, $nama, $jadwal]) {
            Permintaan::forceCreate([
                'kode' => $kode,
                'user_id' => $akun[$nama]->id,
                'jadwal_id' => $jadwal->id,
                'catatan' => 'Permintaan awal',
                'status' => 'menunggu',
            ]);
        }
    }
}