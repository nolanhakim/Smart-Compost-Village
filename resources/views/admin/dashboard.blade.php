<!-- TAB 1: DASHBOARD VIEW (ADMIN) -->
<div x-show="activeTab === 'dashboard'" x-transition:enter="transition ease-out duration-200" class="flex flex-col gap-6">
    <!-- Hero Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#174630] to-[#256c49] text-white rounded-3xl p-6 md:p-8 shadow-md">
        <!-- Abstract leaf background decoration SVG -->
        <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none translate-x-12 translate-y-12 scale-150">
            <svg width="240" height="240" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="white"/>
            </svg>
        </div>
        <div class="max-w-xl flex flex-col gap-3 md:gap-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold leading-tight font-sans">Halo, <span x-text="profileForm.name"></span>! Kelola Program Keberlanjutan Kompos.</h2>
            <p class="text-[#cae4d6] text-xs sm:text-sm leading-relaxed">Pantau aktivitas pengomposan warga, kelola hak akses sistem, dan kelola konten edukasi Smart Compost Village.</p>
            <div>
                <button @click="activeTab = 'users'" class="bg-white text-[#1e5c3f] hover:bg-[#eaf4ee] text-xs font-bold px-5 py-2 rounded-full flex items-center gap-2 cursor-pointer transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>Kelola Hak Akses Pengguna</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards Grid (3 Columns) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Card 1 (Total Setoran Desa) -->
        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 flex items-start justify-between shadow-sm">
            <div class="flex flex-col gap-1">
                <p class="text-xs text-[#64748b] font-medium">Total Setoran Desa</p>
                <h3 class="text-2xl font-bold text-[#1e293b] flex items-baseline gap-1 mt-1">
                    <span x-text="totalWeight"></span>
                    <span class="text-sm font-semibold text-[#64748b]">Kg</span>
                </h3>
            </div>
        </div>

        <!-- Card 2 (Warga Berpartisipasi) -->
        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 flex items-start justify-between shadow-sm">
            <div class="flex flex-col gap-1">
                <p class="text-xs text-[#64748b] font-medium">Warga Berpartisipasi</p>
                <h3 class="text-2xl font-bold text-[#1e293b] flex items-baseline gap-1 mt-1">
                    <span x-text="new Set(logs.map(log => log.name)).size"></span>
                    <span class="text-sm font-semibold text-[#64748b]">Orang</span>
                </h3>
            </div>
        </div>

        <!-- Card 3 (Total Transaksi) -->
        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 flex items-start justify-between shadow-sm">
            <div class="flex flex-col gap-1">
                <p class="text-xs text-[#64748b] font-medium">Total Transaksi Setor</p>
                <h3 class="text-2xl font-bold text-[#1e293b] flex items-baseline gap-1 mt-1">
                    <span x-text="logs.length"></span>
                    <span class="text-sm font-semibold text-[#64748b]">Kali</span>
                </h3>
            </div>
        </div>
    </div>

    <!-- Split Section Grid: Left (Aktivitas Setor) & Right (Monitoring Target) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel: Aktivitas Setor Terkini (Col-span 2) -->
        <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 lg:col-span-2 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-[#1e293b]">Aktivitas Setor Terkini</h3>
                    <button @click="activeTab = 'logbook'" class="text-xs font-bold text-[#1e5c3f] hover:underline cursor-pointer">Lihat Semua</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#f1f5f9] text-[10px] uppercase font-bold text-[#94a3b8] tracking-wider">
                                <th class="pb-3 font-semibold">Nama Warga</th>
                                <th class="pb-3 font-semibold">Berat (Kg)</th>
                                <th class="pb-3 font-semibold">Tipe Sampah</th>
                                <th class="pb-3 font-semibold">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs text-[#334155] divide-y divide-[#f8fafc]">
                            <template x-for="item in logs.slice(0, 4)" :key="item.id">
                                <tr class="hover:bg-[#f8fafc] transition-colors">
                                    <td class="py-3.5 flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-full font-bold text-[10px] flex items-center justify-center shrink-0" 
                                            :class="(item.category || '').toLowerCase().includes('dapur') ? 'bg-[#d1e7dd] text-[#0f5132]' : ((item.category || '').toLowerCase().includes('kebun') || (item.category || '').toLowerCase().includes('daun') ? 'bg-[#fde1d3] text-[#854d0e]' : 'bg-[#fef3c7] text-[#b45309]')" 
                                            x-text="item.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase()"></span>
                                        <div>
                                            <p class="font-bold text-[#1e293b]" x-text="item.name"></p>
                                        </div>
                                    </td>
                                    <td class="py-3.5 font-bold text-[#0f5132]" x-text="item.weight.toFixed(1) + ' Kg'"></td>
                                    <td class="py-3.5 text-[#64748b]" x-text="item.category"></td>
                                    <td class="py-3.5 text-[#64748b]" x-text="item.date"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Panel: Monitoring circular widget -->
        <div class="bg-[#12422c] text-white rounded-2xl shadow-md p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold">Monitoring Pengomposan</h3>
                <p class="text-xs text-[#a0cfa5] mt-1">Persentase estimasi sampah organik yang telah diproses</p>
            </div>
            
            <!-- SVG Circular chart -->
            <div class="flex justify-center items-center py-6 relative">
                <svg class="w-32 h-32 transform -rotate-90">
                    <circle cx="64" cy="64" r="50" stroke="#1c563d" stroke-width="10" fill="transparent" />
                    <!-- progress circle calculated dynamically -->
                    <circle cx="64" cy="64" r="50" stroke="#5cdb95" stroke-width="10" fill="transparent" 
                        stroke-dasharray="314" :stroke-dashoffset="314 - (314 * Math.min(logs.reduce((sum, log) => sum + log.weight, 0) / targetWeight, 1))" stroke-linecap="round" />
                </svg>
                <div class="absolute flex flex-col items-center justify-center">
                    <span class="text-2xl font-extrabold font-sans" x-text="Math.round(Math.min(logs.reduce((sum, log) => sum + log.weight, 0) / targetWeight * 100, 100)) + '%'"></span>
                    <span class="text-[9px] uppercase tracking-wider font-semibold text-[#8cd096]">Target</span>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between text-xs font-semibold">
                    <span x-text="logs.reduce((sum, log) => sum + log.weight, 0).toFixed(1) + ' Kg dari ' + targetWeight + ' Kg Target'"></span>
                </div>
                <div class="w-full bg-[#1b5b3f] h-2 rounded-full overflow-hidden">
                    <div class="bg-[#5cdb95] h-full rounded-full" 
                         :style="'width: ' + Math.min(logs.reduce((sum, log) => sum + log.weight, 0) / targetWeight * 100, 100) + '%'"></div>
                </div>
            </div>
        </div>
    </div>
</div>
