<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $data['result'] = Pelanggan::where(function ($query) use ($q) {
            if ($q) {
                $query->whereAny(['nama_lengkap', 'jenis_kelamin', 'nomor_hp', 'alamat_email'], 'LIKE', '%' . $q . '%')
                      ->orWhereHas('kategori', function ($queryKategori) use ($q) {
                          $queryKategori->where('nama_kategori', 'LIKE', '%' . $q . '%');
                      });
            }
        })->paginate(10);

        $data['q'] = $q;

        return view('pelanggan.index', $data);
    }

    public function create()
    {
        $data['kategori'] = Kategori::all();
        return view('pelanggan.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nomor_hp' => 'required|string|max:15',
            'alamat_email' => 'required|email|unique:pelanggan,alamat_email',
            'foto_pelanggan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'id_kategori' => 'nullable|exists:kategori,id'
        ]);

        $input = $request->all();

        if ($request->hasFile('foto_pelanggan')) {
            $fileName = time() . '_' . $request->foto_pelanggan->getClientOriginalName();
            $request->foto_pelanggan->storeAs('pelanggan', $fileName, 'public');
            $input['foto_pelanggan'] = $fileName;
        }

        Pelanggan::create($input);
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambah!');
    }

    public function show(string $id)
    {
    }

    public function edit(string $id)
    {
        $data['pelanggan'] = Pelanggan::findOrFail($id);
        $data['kategori'] = Kategori::all();
        return view('pelanggan.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $rules = [
            'nama_lengkap' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nomor_hp' => 'required|string|max:15',
            'alamat_email' => 'required|email|unique:pelanggan,alamat_email,' . $id,
            'foto_pelanggan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'id_kategori' => 'nullable|exists:kategori,id'
        ];
        $request->validate($rules);

        $pelanggan = Pelanggan::findOrFail($id);
        $input = $request->all();

        if ($request->hasFile('foto_pelanggan')) {
            $fileName = time() . '_' . $request->foto_pelanggan->getClientOriginalName();
            $request->foto_pelanggan->storeAs('pelanggan', $fileName, 'public');
            $input['foto_pelanggan'] = $fileName;
        }

        $pelanggan->update($input);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}
