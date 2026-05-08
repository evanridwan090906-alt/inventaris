<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-indigo-600 leading-tight tracking-tight">
            {{ __('Overview Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl p-8 shadow-xl text-white flex items-center justify-between transform transition duration-500 hover:scale-[1.01]">
                <div>
                    <h3 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="text-blue-100 text-lg">Pantau terus pergerakan inventaris dan optimalkan stok Anda hari ini.</p>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Total Items -->
                <div class="bg-white rounded-3xl p-6 shadow-lg shadow-blue-100/50 border border-slate-100 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl group flex items-center">
                    <div class="p-4 rounded-2xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 mr-5">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Total Item</p>
                        <p class="text-4xl font-extrabold text-slate-800">{{ $totalItems }}</p>
                    </div>
                </div>

                <!-- Total Categories -->
                <div class="bg-white rounded-3xl p-6 shadow-lg shadow-emerald-100/50 border border-slate-100 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl group flex items-center">
                    <div class="p-4 rounded-2xl bg-emerald-50 text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300 mr-5">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Total Kategori</p>
                        <p class="text-4xl font-extrabold text-slate-800">{{ $totalCategories }}</p>
                    </div>
                </div>

                <!-- Stock In Today -->
                <div class="bg-white rounded-3xl p-6 shadow-lg shadow-orange-100/50 border border-slate-100 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl group flex items-center">
                    <div class="p-4 rounded-2xl bg-orange-50 text-orange-500 group-hover:bg-orange-500 group-hover:text-white transition-colors duration-300 mr-5">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Stok Masuk (Hari Ini)</p>
                        <p class="text-4xl font-extrabold text-slate-800">{{ $stockInToday }}</p>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="bg-white rounded-3xl p-8 shadow-xl border border-slate-100">
                <div class="mb-6 flex justify-between items-center border-b border-gray-100 pb-4">
                    <h3 class="text-xl font-bold text-slate-800">Ringkasan Pergerakan Stok</h3>
                    <span class="text-sm px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-semibold">Semua Waktu</span>
                </div>
                
                <div class="w-full max-w-sm mx-auto flex justify-center py-4">
                    @if($stockSummary['in'] == 0 && $stockSummary['out'] == 0)
                        <div class="text-center text-slate-400 py-12 w-full bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                            <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <p class="font-medium text-lg">Belum Ada Data Transaksi Stok</p>
                        </div>
                    @else
                        <canvas id="stockChart"></canvas>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @if($stockSummary['in'] > 0 || $stockSummary['out'] > 0)
        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var ctx = document.getElementById('stockChart').getContext('2d');
                var stockSummary = @json($stockSummary);
                
                var chart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Barang Masuk', 'Barang Keluar'],
                        datasets: [{
                            data: [stockSummary.in, stockSummary.out],
                            backgroundColor: [
                                '#4f46e5', // indigo-600
                                '#f43f5e', // rose-500
                            ],
                            borderWidth: 0,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 24,
                                    usePointStyle: true,
                                    font: {
                                        family: "'Inter', sans-serif",
                                        size: 14,
                                        weight: '600'
                                    }
                                }
                            }
                        },
                        cutout: '75%'
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
