@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white/90">Biodata Saya</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tugas Modul 1 - Data Biodata Mahasiswa.</p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400" width="35%">NIM</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">{{ $nim }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">{{ $nama }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Kelas</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $kelas }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Jurusan</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $jurusan }}</td>
                </tr>
                <tr>
                    <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">Alamat Rumah</td>
                    <td class="px-5 py-4 text-sm text-gray-800 dark:text-white">{{ $alamat }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection