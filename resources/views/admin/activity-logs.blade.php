<!-- TAB 6: ACTIVITY LOGS VIEW (ADMIN) -->
<div x-show="activeTab === 'activity_logs'" 
     x-transition:enter="transition ease-out duration-200" 
     class="flex flex-col gap-6" 
     style="display: none;"
     x-data="{
          logSearch: '',
          typeFilter: '',
          activityLogs: window.initialActivityLogs || [],
          activityLogsPage: 1,
          activityLogsPerPage: 5,
          get activityLogsTotalPages() {
              return Math.ceil(this.filteredLogs.length / this.activityLogsPerPage) || 1;
          },
          get paginatedActivityLogs() {
              const page = Math.min(this.activityLogsPage, this.activityLogsTotalPages);
              return this.filteredLogs.slice((page - 1) * this.activityLogsPerPage, page * this.activityLogsPerPage);
          },
          get filteredLogs() {
              return this.activityLogs.filter(log => {
                  const matchesSearch = log.user.toLowerCase().includes(this.logSearch.toLowerCase()) || 
                                        log.action.toLowerCase().includes(this.logSearch.toLowerCase()) ||
                                        log.id.toLowerCase().includes(this.logSearch.toLowerCase()) ||
                                        log.details.toLowerCase().includes(this.logSearch.toLowerCase());
                  const matchesType = this.typeFilter === '' || log.category === this.typeFilter;
                  return matchesSearch && matchesType;
              });
          },
          exportActivityCsv() {
              if (this.filteredLogs.length === 0) {
                  this.showToast('Tidak ada data log untuk diekspor!', 'error');
                  return;
              }
              const headers = ['ID Aktivitas', 'Waktu', 'Pengguna', 'Peran', 'Aktivitas', 'Kategori', 'Deskripsi', 'Status'];
              const rows = this.filteredLogs.map(log => [
                  log.id,
                  log.time,
                  log.user,
                  log.role,
                  log.action,
                  log.category,
                  log.details,
                  log.status
              ]);
              const dq = String.fromCharCode(34);
              const csvContent = [
                  headers.join(','),
                  ...rows.map(e => e.map(val => dq + String(val).replace(new RegExp(dq, 'g'), dq + dq) + dq).join(','))
              ].join('\n');
              const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
              const url = URL.createObjectURL(blob);
              const link = document.createElement('a');
              link.setAttribute('href', url);
              link.setAttribute('download', 'log_aktivitas_' + new Date().toISOString().split('T')[0] + '.csv');
              link.style.visibility = 'hidden';
              document.body.appendChild(link);
              link.click();
              document.body.removeChild(link);
              this.showToast('Log aktivitas berhasil diekspor ke CSV!');
          }
      }">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex flex-col gap-1 max-w-xl">
            <h2 class="text-2xl font-bold text-[#0f5132]">Log Aktivitas Sistem</h2>
            <p class="text-xs text-[#64748b]">Catatan riwayat transaksi, tindakan administrator, serta proses latar belakang yang terjadi di dalam Smart Compost Village.</p>
        </div>
        <!-- Export Logs button -->
        <button @click="exportActivityCsv()" class="bg-white border border-[#cbd5e1] hover:bg-[#f8fafc] text-xs font-bold text-[#334155] px-4 py-2.5 rounded-xl flex items-center gap-2 cursor-pointer shadow-sm w-fit shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <span>Ekspor Log</span>
        </button>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white border border-[#e2e8f0] rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Search bar -->
        <div class="relative w-full sm:w-96">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-[#94a3b8] pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                </svg>
            </span>
            <input type="text" x-model="logSearch" @input="activityLogsPage = 1" placeholder="Cari pelaku, tindakan, detail aktivitas..." 
                class="w-full pl-9 pr-4 py-2 border border-[#cbd5e1] rounded-xl text-xs font-semibold text-[#475569] focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] bg-white">
        </div>

        <!-- Category filter -->
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <select x-model="typeFilter" @change="activityLogsPage = 1"
                class="w-full sm:w-40 px-3 py-2 border border-[#cbd5e1] rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#475569] cursor-pointer bg-white">
                <option value="">Semua Kategori</option>
                <option value="Sistem">Sistem & Server</option>
                <option value="Admin">Tindakan Admin</option>
                <option value="Transaksi">Transaksi Warga</option>
            </select>

            <button @click="logSearch = ''; typeFilter = ''; activityLogsPage = 1; showToast('Filter direset!')" 
                class="p-2 border border-[#cbd5e1] rounded-xl text-[#64748b] hover:text-black hover:border-black cursor-pointer shadow-sm bg-white" title="Reset Filters">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Table layout based on columns: Waktu | Pengguna | Aktivitas | Deskripsi -->
    <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm overflow-hidden">
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f8fafc] border-b border-[#e2e8f0] text-[10px] uppercase font-bold text-[#94a3b8] tracking-wider">
                        <th class="py-4 px-6">Waktu</th>
                        <th class="py-4 px-6">Pengguna</th>
                        <th class="py-4 px-6">Aktivitas</th>
                        <th class="py-4 px-6">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-[#334155] divide-y divide-[#f1f5f9]">
                    <template x-for="log in paginatedActivityLogs" :key="log.id">
                        <tr class="hover:bg-[#f8fafc] transition-colors duration-150">
                            <!-- Waktu -->
                            <td class="py-4 px-6 font-semibold text-[#64748b] shrink-0" x-text="log.time"></td>

                            <!-- Pengguna -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <span class="w-7 h-7 rounded-full font-bold text-[10px] flex items-center justify-center shrink-0 shadow-sm"
                                        :class="log.bg"
                                        x-text="log.initials">
                                    </span>
                                    <div>
                                        <p class="font-bold text-[#1e293b]" x-text="log.user"></p>
                                        <p class="text-[9px] text-[#94a3b8] font-semibold uppercase tracking-wider mt-0.5" x-text="log.role"></p>
                                    </div>
                                </div>
                            </td>

                            <!-- Aktivitas -->
                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-1">
                                    <span class="font-bold text-[#0f5132]" x-text="log.action"></span>
                                    <span class="text-[9px] uppercase tracking-wider font-semibold w-fit px-1.5 py-0.5 rounded"
                                        :class="{
                                            'bg-green-100 text-green-800': log.status === 'success',
                                            'bg-blue-100 text-blue-800': log.status === 'info',
                                            'bg-red-100 text-red-800': log.status === 'error',
                                            'bg-amber-100 text-amber-800': log.status === 'warning',
                                            'bg-yellow-100 text-yellow-800': log.status === 'pending'
                                        }"
                                        x-text="log.category"></span>
                                </div>
                            </td>

                            <!-- Deskripsi -->
                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-0.5">
                                    <p class="text-[#475569] leading-relaxed" x-text="log.details"></p>
                                    <p class="text-[10px] text-slate-400 font-semibold" x-text="'ID: #' + log.id"></p>
                                </div>
                            </td>
                        </tr>
                    </template>

                    <!-- Fallback empty state -->
                    <template x-if="filteredLogs.length === 0">
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#94a3b8] font-medium text-xs">
                                Tidak ada log aktivitas yang ditemukan.
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden p-4 flex flex-col gap-3">
            <template x-for="log in paginatedActivityLogs" :key="log.id">
                <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl p-4 flex flex-col gap-3">
                    <!-- Top: User avatar + name + time -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full font-bold text-xs flex items-center justify-center shrink-0 shadow-sm"
                                :class="log.bg" x-text="log.initials">
                            </span>
                            <div>
                                <p class="font-bold text-[#1e293b] text-sm" x-text="log.user"></p>
                                <p class="text-[9px] text-[#94a3b8] font-semibold uppercase tracking-wider" x-text="log.role"></p>
                            </div>
                        </div>
                        <span class="text-[10px] font-semibold text-[#94a3b8] text-right" x-text="log.time"></span>
                    </div>
                    <!-- Divider -->
                    <div class="border-t border-[#e2e8f0]"></div>
                    <!-- Action + Category -->
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex flex-col gap-1">
                            <span class="font-bold text-[#0f5132] text-sm" x-text="log.action"></span>
                            <p class="text-xs text-[#475569] leading-relaxed" x-text="log.details"></p>
                        </div>
                        <span class="text-[9px] uppercase tracking-wider font-bold px-2 py-1 rounded-lg shrink-0"
                            :class="{
                                'bg-green-100 text-green-800': log.status === 'success',
                                'bg-blue-100 text-blue-800': log.status === 'info',
                                'bg-red-100 text-red-800': log.status === 'error',
                                'bg-amber-100 text-amber-800': log.status === 'warning',
                                'bg-yellow-100 text-yellow-800': log.status === 'pending'
                            }"
                            x-text="log.category">
                        </span>
                    </div>
                    <!-- ID footer -->
                    <p class="text-[10px] text-slate-400 font-semibold" x-text="'ID: #' + log.id"></p>
                </div>
            </template>

            <!-- Fallback empty state -->
            <template x-if="filteredLogs.length === 0">
                <div class="py-8 text-center text-[#94a3b8] font-medium text-xs">
                    Tidak ada log aktivitas yang ditemukan.
                </div>
            </template>
        </div>

        <!-- Table Pagination Section -->
        <div class="px-6 py-4 bg-[#f8fafc] border-t border-[#e2e8f0] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-semibold text-[#64748b]">
            <span x-text="'Menampilkan ' + (filteredLogs.length > 0 ? (activityLogsPage - 1) * activityLogsPerPage + 1 : 0) + '-' + Math.min(activityLogsPage * activityLogsPerPage, filteredLogs.length) + ' dari ' + filteredLogs.length + ' data'"></span>
            <div class="flex items-center gap-1.5" x-show="activityLogsTotalPages > 1">
                <button @click="if (activityLogsPage > 1) activityLogsPage--" :class="activityLogsPage === 1 ? 'p-1 rounded-lg border border-[#e2e8f0] bg-[#f1f5f9] text-slate-300 cursor-not-allowed' : 'p-1 rounded-lg border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc] cursor-pointer shadow-sm'" :disabled="activityLogsPage === 1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <template x-for="p in activityLogsTotalPages" :key="p">
                    <button @click="activityLogsPage = p" class="w-7 h-7 flex items-center justify-center rounded-lg font-bold transition-all shadow-sm cursor-pointer"
                        :class="activityLogsPage === p ? 'bg-[#1e5c3f] text-white shadow-sm' : 'border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc]'"
                        x-text="p"></button>
                </template>
                <button @click="if (activityLogsPage < activityLogsTotalPages) activityLogsPage++" :class="activityLogsPage === activityLogsTotalPages ? 'p-1 rounded-lg border border-[#e2e8f0] bg-[#f1f5f9] text-slate-300 cursor-not-allowed' : 'p-1 rounded-lg border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc] cursor-pointer shadow-sm'" :disabled="activityLogsPage === activityLogsTotalPages">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
