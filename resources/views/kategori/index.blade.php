@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white/90">Daftar Kategori</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola master data kategori produk & pelanggan.</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-700" style="background-color: #2563eb; color: #ffffff;">
            <span>+</span> <span>Tambah Kategori</span>
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-500">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between gap-4">
        <form action="{{ url('/kategori') }}" method="GET" class="w-full sm:w-80">
            <div class="relative">
                <input type="text" name="q" value="{{ @$q }}" placeholder="Cari nama kategori..." class="h-10 w-full rounded-lg border border-gray-300 bg-white dark:bg-gray-900 pl-4 pr-10 text-sm text-gray-800 dark:text-white shadow-theme-xs focus:outline-none focus:border-blue-500">
                <button type="submit" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600 dark:hover:text-white">🔍</button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="max-w-full overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300" width="80">No</th>
                        <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Nama Kategori</th>
                        <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300" width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($result as $item)
                        <tr>
                            <td class="px-5 py-4 text-sm font-medium text-gray-500 dark:text-gray-400">
                                {{ $loop->iteration + ($result->currentPage() - 1) * $result->perPage() }}
                            </td>
                            <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white/90">
                                {{ $item->nama_kategori }}
                            </td>
                            <td class="px-5 py-4 text-right text-sm">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('kategori.edit', $item->id) }}" class="px-3 py-1.5 text-xs font-bold rounded-lg text-white shadow-sm" style="background-color: #f59e0b; color: #ffffff;">Edit</a>
                                    <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="inline formDelete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-lg text-white shadow-sm" style="background-color: #ef4444; color: #ffffff;">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $result->withQueryString()->links() }}
    </div>
</div>

<script>
    $(() => {
        $("body").on("submit", ".formDelete", function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Perhatian!',
                text: "Apakah anda yakin ingin menghapus kategori ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection