<!-- TAB 3: LOGBOOK VIEW (USER/WARGA) -->
<div x-show="activeTab === 'logbook'" x-transition:enter="transition ease-out duration-200" class="flex flex-col gap-6" style="display: none;">
    <!-- Logbook Header info -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex flex-col gap-1 max-w-xl">
            <h2 class="text-2xl font-bold text-[#0f5132]">Logbook Setoran</h2>
            <p class="text-xs text-[#64748b]">Arsip data harian penyetoran sampah organik dan estimasi masa panen Anda.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="activeTab = 'add_deposit'" class="bg-[#1e5c3f] hover:bg-[#15462e] text-white text-xs font-bold px-4 py-2.5 rounded-xl flex items-center gap-2 cursor-pointer shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Setor Baru</span>
            </button>
        </div>
    </div>

    <!-- Statistics sub-grid (2 columns) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Stats 1 -->
        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 shadow-sm flex flex-col gap-1">
            <span class="text-[10px] text-[#64748b] font-medium">Total Setoran</span>
            <h4 class="text-base font-bold text-[#1e293b] mt-1" 
                x-text="(logs.reduce((sum, log) => sum + log.weight, 0)).toFixed(1) + ' Kg'"></h4>
        </div>
        <!-- Stats 4 -->
        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 shadow-sm flex flex-col gap-1">
            <span class="text-[10px] text-[#64748b] font-medium">RW</span>
            <h4 class="text-base font-bold text-[#1e293b] mt-1"
                x-text="profileForm.rw.includes('/') ? profileForm.rw.split('/')[0].trim() : profileForm.rw"></h4>
        </div>
    </div>

    <!-- Filters and Search box panel -->
    <div class="bg-white border border-[#e2e8f0] rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left selection filters -->
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <!-- Date Filter representation -->
            <div class="relative w-full sm:w-44">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-[#94a3b8] pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                    </svg>
                </span>
                <input type="date" x-model="selectedDateFilter" @change="logbookPage = 1" class="w-full pl-9 pr-4 py-2 border border-[#cbd5e1] rounded-xl text-xs font-semibold text-[#475569] focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] bg-white cursor-pointer">
            </div>
        </div>

        <!-- Right action triggers -->
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <button @click="resetFilters()" class="p-2 border border-[#cbd5e1] rounded-xl text-[#64748b] hover:text-black hover:border-black cursor-pointer shadow-sm bg-white" title="Reset Filters">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Main Logbook Table -->
    <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm overflow-hidden">
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                     <tr class="bg-[#f8fafc] border-b border-[#e2e8f0] text-[10px] uppercase font-bold text-[#94a3b8] tracking-wider">
                        <th class="py-4 px-6">ID</th>
                        <th class="py-4 px-6">Jenis Sampah</th>
                        <th class="py-4 px-6">Berat (Kg)</th>
                        <th class="py-4 px-6">Tgl Input</th>
                        <th class="py-4 px-6">Estimasi Panen</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-[#334155] divide-y divide-[#f1f5f9]">
                    <!-- Render filtered logs dynamically -->
                    <template x-for="log in paginatedLogs" :key="log.id">
                        <tr class="hover:bg-[#f8fafc] transition-colors duration-150">
                            <!-- ID -->
                            <td class="py-4 px-6 font-semibold text-[#64748b]" x-text="'#'+log.id"></td>
                            
                            <!-- Category and RT details -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-7 h-7 rounded-full text-white font-bold text-[10px] flex items-center justify-center shrink-0 shadow-sm"
                                        :class="log.category === 'Sisa Dapur' ? 'bg-[#15803d]' : (log.category === 'Limbah Kebun' ? 'bg-orange-500' : 'bg-blue-600')"
                                        x-text="log.category ? log.category.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase() : 'SD'">
                                    </span>
                                    <div>
                                        <p class="font-bold text-[#1e293b]" x-text="log.category ?? 'Sisa Dapur'"></p>
                                        <p class="text-[10px] text-[#94a3b8] font-medium mt-0.5" x-text="log.rw"></p>
                                    </div>
                                </div>
                            </td>

                            <!-- Weight -->
                            <td class="py-4 px-6 font-bold text-[#0f5132]" x-text="log.weight.toFixed(1)"></td>

                            <!-- Date Input -->
                            <td class="py-4 px-6 text-[#64748b]" x-text="log.date"></td>

                            <!-- Harvest Estimate -->
                            <td class="py-4 px-6 font-medium">
                                <div class="flex items-center gap-1.5" :class="log.harvestDate.includes('Ready') ? 'text-[#15803d] font-bold' : 'text-[#64748b]'">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                    <span x-text="log.harvestDate"></span>
                                </div>
                            </td>
                        </tr>
                    </template>
                    
                    <!-- Fallback empty state -->
                    <template x-if="filteredLogs.length === 0">
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#94a3b8] font-medium text-xs">
                                Tidak ada data logbook yang ditemukan matching kata kunci pencarian.
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden p-4 flex flex-col gap-3">
            <template x-for="log in paginatedLogs" :key="log.id">
                <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl p-4 flex flex-col gap-3">
                    <!-- Top row: Category icon + name + weight -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm"
                                :class="log.category === 'Sisa Dapur' ? 'bg-[#15803d]' : (log.category === 'Limbah Kebun' ? 'bg-orange-500' : 'bg-blue-600')"
                                x-text="log.category ? log.category.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase() : 'SD'">
                            </span>
                            <div>
                                <p class="font-bold text-[#1e293b] text-sm" x-text="log.category ?? 'Sisa Dapur'"></p>
                                <p class="text-[10px] text-[#94a3b8] font-medium" x-text="log.rw"></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-lg font-extrabold text-[#0f5132]" x-text="log.weight.toFixed(1)"></span>
                            <span class="text-xs font-semibold text-[#64748b]"> Kg</span>
                        </div>
                    </div>
                    <!-- Divider -->
                    <div class="border-t border-[#e2e8f0]"></div>
                    <!-- Bottom row: ID + Date + Harvest -->
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <p class="text-[9px] font-bold text-[#94a3b8] uppercase tracking-wider">ID</p>
                            <p class="text-xs font-semibold text-[#64748b] mt-0.5" x-text="'#'+log.id"></p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-[#94a3b8] uppercase tracking-wider">Tgl Input</p>
                            <p class="text-xs font-medium text-[#334155] mt-0.5" x-text="log.date"></p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-[#94a3b8] uppercase tracking-wider">Est. Panen</p>
                            <p class="text-xs font-semibold mt-0.5" :class="log.harvestDate.includes('Ready') ? 'text-[#15803d]' : 'text-[#64748b]'" x-text="log.harvestDate"></p>
                        </div>
                    </div>
                </div>
            </template>
            
            <!-- Fallback empty state -->
            <template x-if="filteredLogs.length === 0">
                <div class="py-8 text-center text-[#94a3b8] font-medium text-xs">
                    Tidak ada data logbook yang ditemukan.
                </div>
            </template>
        </div>

        <!-- Table Pagination Section -->
        <div class="px-6 py-4 bg-[#f8fafc] border-t border-[#e2e8f0] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-semibold text-[#64748b]">
            <span x-text="'Menampilkan ' + (filteredLogs.length > 0 ? (logbookPage - 1) * logbookPerPage + 1 : 0) + '-' + Math.min(logbookPage * logbookPerPage, filteredLogs.length) + ' dari ' + filteredLogs.length + ' data'"></span>
            <div class="flex items-center gap-1.5" x-show="logbookTotalPages > 1">
                <button @click="if (logbookPage > 1) logbookPage--" :class="logbookPage === 1 ? 'p-1 rounded-lg border border-[#e2e8f0] bg-[#f1f5f9] text-slate-300 cursor-not-allowed' : 'p-1 rounded-lg border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc] cursor-pointer shadow-sm'" :disabled="logbookPage === 1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <template x-for="p in logbookTotalPages" :key="p">
                    <button @click="logbookPage = p" class="w-7 h-7 flex items-center justify-center rounded-lg font-bold transition-all shadow-sm cursor-pointer"
                        :class="logbookPage === p ? 'bg-[#1e5c3f] text-white shadow-sm' : 'border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc]'"
                        x-text="p"></button>
                </template>
                <button @click="if (logbookPage < logbookTotalPages) logbookPage++" :class="logbookPage === logbookTotalPages ? 'p-1 rounded-lg border border-[#e2e8f0] bg-[#f1f5f9] text-slate-300 cursor-not-allowed' : 'p-1 rounded-lg border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc] cursor-pointer shadow-sm'" :disabled="logbookPage === logbookTotalPages">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
