<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $data['result'] = Produk::where(function ($query) use ($q) {
            if ($q) {
                $query->whereAny(['nama_produk', 'stok', 'harga_produk'], 'LIKE', '%' . $q . '%')
                      ->orWhereHas('kategori', function ($queryKategori) use ($q) {
                          $queryKategori->where('nama_kategori', 'LIKE', '%' . $q . '%');
                      });
            }
        })->paginate(10);

        $data['q'] = $q;

        return view('produk.list', $data);
    }

    public function create()
    {
        $data['kategori'] = Kategori::all();
        $data['produk'] = new Produk();
        return view('produk.form', $data);
    }

    public function store(Request $request, ?Produk $produk = null)
    {
        $rules = [
            'nama_produk' => 'required|string|max:150',
            'id_kategori_produk' => 'nullable|exists:kategori,id',
            'stok' => 'required|integer|min:0',
            'harga_produk' => 'required|numeric|min:1000',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];

        $request->validate($rules);

        $input = $request->all();

        if ($request->hasFile('foto_produk')) {
            $fileName = time() . '_' . $request->foto_produk->getClientOriginalName();
            $request->foto_produk->storeAs('produk', $fileName, 'public');
            $input['foto_produk'] = $fileName;
        }

        $id = $produk ? $produk->id : ($request->input('id') ?? null);

        Produk::updateOrCreate(['id' => $id], $input);

        return redirect('/produk')->with('success', 'Data produk berhasil disimpan!');
    }

    public function show(Produk $produk)
    {
        return view('produk.show', ['data' => $produk->toArray()]);
    }

    public function edit(Produk $produk)
    {
        $data['kategori'] = Kategori::all();
        $data['produk'] = $produk;
        return view('produk.form', $data);
    }

    public function update(Request $request, Produk $produk)
    {
        return $this->store($request, $produk);
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect('/produk')->with('success', 'Data produk berhasil dihapus!');
    }
}
