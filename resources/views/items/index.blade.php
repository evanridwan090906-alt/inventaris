<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-indigo-600 leading-tight">
            {{ __('Katalog Item') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <form action="{{ route('items.index') }}" method="GET" class="w-full sm:w-1/2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150 ease-in-out shadow-sm" placeholder="Cari berdasarkan nama atau SKU...">
                    </div>
                </form>

                <a href="{{ route('items.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-xl font-bold text-white hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform transition-all duration-300 hover:-translate-y-1 shadow-lg hover:shadow-indigo-500/50">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Item Baru
                </a>
            </div>

            @if (session('success'))
                <div class="mb-8 flex items-center p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-700 shadow-sm">
                    <svg class="w-6 h-6 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Table Card -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-max">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="px-6 py-5 text-xs font-extrabold text-slate-500 uppercase tracking-widest whitespace-nowrap">No</th>
                                <th class="px-6 py-5 text-xs font-extrabold text-slate-500 uppercase tracking-widest whitespace-nowrap">Nama Item</th>
                                <th class="px-6 py-5 text-xs font-extrabold text-slate-500 uppercase tracking-widest whitespace-nowrap">Kategori</th>
                                <th class="px-6 py-5 text-xs font-extrabold text-slate-500 uppercase tracking-widest whitespace-nowrap">SKU</th>
                                <th class="px-6 py-5 text-xs font-extrabold text-slate-500 uppercase tracking-widest whitespace-nowrap">Satuan</th>
                                <th class="px-6 py-5 text-xs font-extrabold text-slate-500 uppercase tracking-widest whitespace-nowrap">Harga</th>
                                <th class="px-6 py-5 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center whitespace-nowrap">Opsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($items as $item)
                                <tr class="hover:bg-slate-50/50 transition-colors duration-200">
                                    <td class="px-6 py-4 text-sm font-medium text-slate-500">{{ $loop->iteration + $items->firstItem() - 1 }}</td>
                                    <td class="px-6 py-4 text-base font-bold text-slate-800">{{ $item->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ $item->category->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-mono text-slate-500">{{ $item->sku }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-500">{{ $item->unit }}</td>
                                    <td class="px-6 py-4 text-sm font-semibold text-emerald-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-center space-x-2">
                                        <a href="{{ route('items.edit', $item->id) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-colors duration-300" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                        <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus item ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-colors duration-300" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <div class="inline-flex flex-col items-center justify-center text-slate-400">
                                            <div class="p-4 bg-slate-50 rounded-full mb-4">
                                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            </div>
                                            <p class="text-lg font-bold text-slate-500 mb-1">Data Item Tidak Ditemukan</p>
                                            <p class="text-sm">Silakan buat item baru atau gunakan kata kunci pencarian yang berbeda.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                @if ($items->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $items->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
