@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white/90">Edit Data Pelanggan</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ubah profil dan kontak pelanggan.</p>
        </div>
        <a href="{{ route('pelanggan.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
            Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-500">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_lengkap" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $pelanggan->nama_lengkap) }}" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jenis_kelamin" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    <select name="jenis_kelamin" id="jenis_kelamin" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="Laki-laki" class="dark:bg-gray-900" @selected(old('jenis_kelamin', $pelanggan->jenis_kelamin) == 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" class="dark:bg-gray-900" @selected(old('jenis_kelamin', $pelanggan->jenis_kelamin) == 'Perempuan')>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label for="nomor_hp" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nomor HP <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp', $pelanggan->nomor_hp) }}" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>
            </div>

            <div>
                <label for="alamat_email" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <input type="email" name="alamat_email" id="alamat_email" value="{{ old('alamat_email', $pelanggan->alamat_email) }}" required class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div>
                <label for="id_kategori" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Kategori Favorit
                </label>
                <select name="id_kategori" id="id_kategori" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="" class="dark:bg-gray-900">- Pilih Kategori (Opsional) -</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}" class="dark:bg-gray-900" @selected(old('id_kategori', $pelanggan->id_kategori) == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="foto_pelanggan" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Foto Pelanggan
                </label>
                @if(!empty($pelanggan->foto_pelanggan))
                    <div class="mb-3">
                        <img src="{{ $pelanggan->foto_pelanggan }}" alt="Preview" class="h-16 w-16 rounded-full object-cover border border-gray-200 dark:border-gray-700">
                    </div>
                @endif
                <input type="file" name="foto_pelanggan" id="foto_pelanggan" accept="image/*" class="w-full rounded-lg border border-gray-300 bg-transparent p-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <a href="{{ route('pelanggan.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-amber-500 px-5 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-amber-600">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection