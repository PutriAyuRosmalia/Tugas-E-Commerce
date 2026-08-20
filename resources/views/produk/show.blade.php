@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white/90">Detail Data Produk</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ringkasan atribut data produk.</p>
        </div>
        <a href="{{ url('/produk') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
            Kembali
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400" width="40%">Kategori Produk</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">{{ $data['kategori_produk'] ?? ($data['id_kategori_produk'] ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Nama Produk</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">{{ $data['nama_produk'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Stok</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $data['stok'] ?? '0' }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Harga Produk</td>
                    <td class="px-5 py-4 text-sm font-semibold text-emerald-600 dark:text-emerald-400">Rp{{ number_format($data['harga_produk'] ?? 0, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
