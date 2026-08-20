@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white/90">Biodata Dosen Pengampu</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tugas Modul 1 - Biodata Dosen Pengampu e-Commerce.</p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400" width="35%">NIP</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">{{ $nip }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">NIDN</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">{{ $nidn }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">{{ $nama }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Tempat Lahir</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $tempat_lahir }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Lahir</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $tanggal_lahir }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection