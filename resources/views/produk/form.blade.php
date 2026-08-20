@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white/90">
                {{ !empty($produk->id) ? 'Edit Data Produk' : 'Tambah Data Produk' }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Lengkapi formulir di bawah ini untuk menyimpan data produk.</p>
        </div>
        <a href="{{ url('/produk') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
            Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        @if (count($errors) > 0)
            <div class="mb-5 rounded-xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-500">
                <b class="block mb-1">Perhatian:</b>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ !empty($produk->id) ? url('/produk/' . $produk->id) : url('/produk') }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="space-y-5">
            @csrf
            @if(!empty($produk->id))
                @method('PUT')
                <input type="hidden" name="id" value="{{ $produk->id }}">
            @endif

            <div>
                <label for="id_kategori_produk" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Kategori Produk
                </label>
                <select name="id_kategori_produk" id="id_kategori_produk" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="" class="dark:bg-gray-900">- Pilih Kategori Produk -</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}" class="dark:bg-gray-900"
                            @selected(old('id_kategori_produk', $produk->id_kategori_produk) == $kat->id)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="nama_produk" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nama Produk <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_produk" id="nama_produk" placeholder="Masukkan Nama Produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="stok" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Stok Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="stok" id="stok" placeholder="Jumlah Stok" value="{{ old('stok', $produk->stok) }}" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                <div>
                    <label for="harga_produk" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Harga Produk (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="harga_produk" id="harga_produk" placeholder="Harga Produk (Min. 1000)" value="{{ old('harga_produk', $produk->harga_produk) }}" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>
            </div>

            <div>
                <label for="foto_produk" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Foto Produk
                </label>
                @if(!empty($produk->foto_produk))
                    <div class="mb-3">
                        <img src="{{ $produk->foto_produk }}" alt="Preview" class="h-20 w-20 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                    </div>
                @endif
                <input type="file" name="foto_produk" id="foto_produk" accept="image/*" class="w-full rounded-lg border border-gray-300 bg-transparent p-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <a href="{{ url('/produk') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-700">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection