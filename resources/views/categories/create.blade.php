<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('categories.index') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white shadow-sm text-slate-400 hover:text-blue-600 hover:shadow-md transition-all mr-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
                {{ __('Entri Kategori Baru') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
                <div class="p-8 md:p-14">
                    
                    <form action="{{ route('categories.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <!-- Input Nama -->
                        <div class="relative">
                            <label for="name" class="block text-sm font-extrabold text-slate-700 mb-2 uppercase tracking-wide">Nama Kategori <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Misal: Perangkat Keras Komputer" class="block w-full rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300 px-5 py-4 text-slate-800 font-bold text-lg shadow-inner">
                            @error('name')
                                <div class="absolute -bottom-6 left-0 text-sm font-bold text-rose-500 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Input Deskripsi -->
                        <div class="relative pt-4">
                            <label for="description" class="block text-sm font-extrabold text-slate-700 mb-2 uppercase tracking-wide">Deskripsi <span class="text-slate-400 font-normal lowercase tracking-normal ml-1">(opsional)</span></label>
                            <textarea name="description" id="description" rows="5" placeholder="Berikan keterangan detail untuk kategori ini..." class="block w-full rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300 px-5 py-4 text-slate-700 shadow-inner leading-relaxed">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="absolute -bottom-6 left-0 text-sm font-bold text-rose-500 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="pt-8 mt-10 border-t border-slate-100 flex items-center justify-end space-x-4">
                            <a href="{{ route('categories.index') }}" class="px-8 py-4 rounded-xl text-slate-500 font-extrabold hover:bg-slate-100 hover:text-slate-800 transition-colors duration-300 uppercase text-sm tracking-widest">Batal</a>
                            <button type="submit" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl text-white font-extrabold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-1 transform transition-all duration-300 uppercase text-sm tracking-widest">
                                Simpan Kategori
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
