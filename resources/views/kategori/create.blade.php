@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white/90">Tambah Data Kategori</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Isi nama kategori produk / pelanggan baru.</p>
        </div>
        <a href="{{ route('kategori.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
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

        <form action="{{ route('kategori.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="nama_kategori" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nama Kategori <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori') }}" required placeholder="Masukkan nama kategori (contoh: Sepatu, Baju)" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <a href="{{ route('kategori.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-700">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection