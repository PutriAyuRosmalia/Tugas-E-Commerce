@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white/90">Demo Produk Sepatu</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tugas Modul 1 - Atribut Produk Sepatu.</p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400" width="35%">Nama Produk</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">{{ $nama_produk }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Warna</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $warna }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Ukuran</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $ukuran }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Jumlah Stok</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $stok }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection