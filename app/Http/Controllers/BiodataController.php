<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function biodata()
    {
        return view('view-biodata', [
            'nim' => '10522190',
            'nama' => 'Putri Ayu',
            'kelas' => 'IS-XX',
            'jurusan' => 'Sistem Informasi',
            'alamat' => 'Bandung'
        ]);
    }

    public function dosen()
    {
        return view('view-dosen', [
            'nip' => '123456',
            'nidn' => '654321',
            'nama' => 'Ferry Stephanus Suwita',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1990-01-01'
        ]);
    }

    public function produk()
    {
        return view('view-produk', [
            'nama_produk' => 'Sepatu Vans',
            'warna' => 'Hitam',
            'ukuran' => '42',
            'stok' => '10'
        ]);
    }
}
