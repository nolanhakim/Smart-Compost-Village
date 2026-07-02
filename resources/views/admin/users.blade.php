<!-- TAB 5: REGISTERED USERS VIEW (ADMIN) -->
<div x-show="activeTab === 'users'" 
     x-transition:enter="transition ease-out duration-200" 
     class="flex flex-col gap-6" 
     style="display: none;"
     x-data="usersComponent()">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex flex-col gap-1 max-w-xl">
            <h2 class="text-2xl font-bold text-[#0f5132]">Daftar Pengguna Terdaftar</h2>
            <p class="text-xs text-[#64748b]">Kelola dan pantau informasi akun warga serta administrator yang aktif dalam sistem Smart Compost Village.</p>
        </div>
        <button @click="openCreateModal()" class="bg-[#1e5c3f] hover:bg-[#15462e] text-white text-xs font-bold px-4 py-2.5 rounded-xl flex items-center gap-2 cursor-pointer shadow-sm w-fit shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
            </svg>
            <span>Tambah Pengguna</span>
        </button>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white border border-[#e2e8f0] rounded-2xl p-4 shadow-sm flex flex-col lg:flex-row items-center justify-between gap-4">
        <!-- Search bar -->
        <div class="relative w-full lg:w-96">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-[#94a3b8] pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                </svg>
            </span>
            <input type="text" x-model="userSearch" placeholder="Cari nama, email, atau ID pengguna..." 
                class="w-full pl-9 pr-4 py-2 border border-[#cbd5e1] rounded-xl text-xs font-semibold text-[#475569] focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] bg-white">
        </div>

        <!-- Role & RW filter select -->
        <div class="flex items-center gap-3 w-full lg:w-auto justify-end">
            <!-- Filter Role -->
            <select x-model="roleFilter"
                class="w-full lg:w-36 px-3 py-2 border border-[#cbd5e1] rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#475569] cursor-pointer bg-white">
                <option value="">Semua Peran</option>
                <option value="Owner">Owner</option>
                <option value="Admin">Admin</option>
                <option value="Warga">Warga</option>
            </select>

            <!-- Filter RW -->
            <select x-model="rwFilter"
                class="w-full lg:w-36 px-3 py-2 border border-[#cbd5e1] rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#475569] cursor-pointer bg-white">
                <option value="">Semua RW</option>
                <option value="-">RW - (Admin)</option>
                <option value="RW 01">RW 01</option>
                <option value="RW 02">RW 02</option>
                <option value="RW 03">RW 03</option>
                <option value="RW 04">RW 04</option>
            </select>

            <button @click="userSearch = ''; roleFilter = ''; rwFilter = ''; showToast('Filter direset!')" 
                class="p-2 border border-[#cbd5e1] rounded-xl text-[#64748b] hover:text-black hover:border-black cursor-pointer shadow-sm bg-white" title="Reset Filters">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Table of Users -->
    <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm overflow-hidden">
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f8fafc] border-b border-[#e2e8f0] text-[10px] uppercase font-bold text-[#94a3b8] tracking-wider">
                        <th class="py-4 px-6">ID Pengguna</th>
                        <th class="py-4 px-6">Nama Lengkap</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">Peran</th>
                        <th class="py-4 px-6">Wilayah RW</th>
                        <th class="py-4 px-6">Tgl Terdaftar</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-[#334155] divide-y divide-[#f1f5f9]">
                    <template x-for="user in paginatedUsers" :key="user.id">
                        <tr class="hover:bg-[#f8fafc] transition-colors duration-150">
                            <!-- ID -->
                            <td class="py-4 px-6 font-semibold text-[#64748b]" x-text="user.id"></td>
                            
                            <!-- Name & Avatar -->
                            <td class="py-4 px-6 font-bold text-[#1e293b]">
                                <div class="flex items-center gap-3">
                                    <span class="w-7 h-7 rounded-full font-bold text-[10px] flex items-center justify-center shrink-0 shadow-sm"
                                        :class="user.bg"
                                        x-text="user.initials">
                                    </span>
                                    <span x-text="user.name"></span>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="py-4 px-6 text-[#64748b]" x-text="user.email"></td>

                            <!-- Role -->
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold"
                                    :class="user.role === 'Owner' ? 'bg-purple-100 text-purple-800' : (user.role === 'Admin' ? 'bg-[#d1e7dd] text-[#0f5132]' : 'bg-[#e2e8f0] text-[#475569]')"
                                    x-text="user.role"></span>
                            </td>

                            <!-- RW -->
                            <td class="py-4 px-6 font-semibold text-[#475569]" x-text="user.rw"></td>

                            <!-- Joined Date -->
                            <td class="py-4 px-6 text-[#64748b]" x-text="user.joined"></td>

                            <!-- Status -->
                            <td class="py-4 px-6 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                    :class="user.status === 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                    x-text="user.status"></span>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right">
                                <template x-if="user.role !== 'Owner' || currentUserRole === 'owner'">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click="openEmailModal(user)" class="text-[#0284c7] hover:text-[#0369a1] font-bold hover:underline cursor-pointer">Email</button>
                                        <span class="text-slate-300">|</span>
                                        <button @click="openEditModal(user)" class="text-[#1e5c3f] hover:text-[#15462e] font-bold hover:underline cursor-pointer">Edit</button>
                                        <span class="text-slate-300">|</span>
                                        <button @click="openDeleteModal(user)" class="text-red-600 hover:text-red-800 font-bold hover:underline cursor-pointer">Hapus</button>
                                    </div>
                                </template>
                                <template x-if="user.role === 'Owner' && currentUserRole !== 'owner'">
                                    <span class="text-[#94a3b8] italic font-medium">Terkunci</span>
                                </template>
                            </td>
                        </tr>
                    </template>

                    <!-- Fallback empty state -->
                    <template x-if="filteredUsers.length === 0">
                        <tr>
                            <td colspan="8" class="py-8 text-center text-[#94a3b8] font-medium text-xs">
                                Tidak ada pengguna terdaftar yang ditemukan.
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden p-4 flex flex-col gap-3">
            <template x-for="user in paginatedUsers" :key="user.id">
                <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl p-4 flex flex-col gap-3">
                    <!-- Top: Avatar + Name + Status -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-full font-bold text-sm flex items-center justify-center shrink-0 shadow-sm"
                                :class="user.bg" x-text="user.initials">
                            </span>
                            <div>
                                <p class="font-bold text-[#1e293b] text-sm" x-text="user.name"></p>
                                <p class="text-[10px] text-[#94a3b8] font-medium" x-text="user.email"></p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                            :class="user.status === 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                            x-text="user.status">
                        </span>
                    </div>
                    <!-- Divider -->
                    <div class="border-t border-[#e2e8f0]"></div>
                    <!-- Info grid -->
                    <div class="grid grid-cols-3 gap-2 text-xs">
                        <div>
                            <p class="text-[9px] font-bold text-[#94a3b8] uppercase tracking-wider">Peran</p>
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold"
                                :class="user.role === 'Owner' ? 'bg-purple-100 text-purple-800' : (user.role === 'Admin' ? 'bg-[#d1e7dd] text-[#0f5132]' : 'bg-[#e2e8f0] text-[#475569]')"
                                x-text="user.role">
                            </span>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-[#94a3b8] uppercase tracking-wider">Wilayah</p>
                            <p class="font-semibold text-[#475569] mt-0.5" x-text="user.rw"></p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-[#94a3b8] uppercase tracking-wider">Bergabung</p>
                            <p class="font-medium text-[#64748b] mt-0.5" x-text="user.joined"></p>
                        </div>
                    </div>
                    <!-- Actions -->
                    <template x-if="user.role !== 'Owner' || currentUserRole === 'owner'">
                        <div class="flex flex-col gap-2 mt-2">
                            <button @click="openEmailModal(user)" class="w-full bg-[#0284c7] hover:bg-[#0369a1] text-white font-bold text-xs py-2.5 rounded-xl cursor-pointer shadow-sm text-center">Kirim Email</button>
                            <div class="flex items-center gap-2">
                                <button @click="openEditModal(user)" class="flex-1 bg-white border border-[#1e5c3f] text-[#1e5c3f] font-bold text-xs py-2 rounded-xl cursor-pointer hover:bg-[#eaf4ee] transition-all">Edit</button>
                                <button @click="openDeleteModal(user)" class="flex-1 bg-white border border-red-200 text-red-600 font-bold text-xs py-2 rounded-xl cursor-pointer hover:bg-red-50 transition-all">Hapus</button>
                            </div>
                        </div>
                    </template>
                    <template x-if="user.role === 'Owner' && currentUserRole !== 'owner'">
                        <div class="text-center">
                            <span class="text-[#94a3b8] italic text-xs font-medium">🔒 Terkunci</span>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Fallback empty state -->
            <template x-if="filteredUsers.length === 0">
                <div class="py-8 text-center text-[#94a3b8] font-medium text-xs">
                    Tidak ada pengguna terdaftar yang ditemukan.
                </div>
            </template>
        </div>
        
        <!-- Table Pagination Section -->
        <div class="px-6 py-4 bg-[#f8fafc] border-t border-[#e2e8f0] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-semibold text-[#64748b]">
            <span x-text="'Menampilkan ' + (filteredUsers.length > 0 ? (usersPage - 1) * usersPerPage + 1 : 0) + '-' + Math.min(usersPage * usersPerPage, filteredUsers.length) + ' dari ' + filteredUsers.length + ' data'"></span>
            <div class="flex items-center gap-1.5" x-show="usersTotalPages > 1">
                <button @click="if (usersPage > 1) usersPage--" :class="usersPage === 1 ? 'p-1 rounded-lg border border-[#e2e8f0] bg-[#f1f5f9] text-slate-300 cursor-not-allowed' : 'p-1 rounded-lg border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc] cursor-pointer shadow-sm'" :disabled="usersPage === 1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <template x-for="p in usersTotalPages" :key="p">
                    <button @click="usersPage = p" class="w-7 h-7 flex items-center justify-center rounded-lg font-bold transition-all shadow-sm cursor-pointer"
                        :class="usersPage === p ? 'bg-[#1e5c3f] text-white shadow-sm' : 'border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc]'"
                        x-text="p"></button>
                </template>
                <button @click="if (usersPage < usersTotalPages) usersPage++" :class="usersPage === usersTotalPages ? 'p-1 rounded-lg border border-[#e2e8f0] bg-[#f1f5f9] text-slate-300 cursor-not-allowed' : 'p-1 rounded-lg border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc] cursor-pointer shadow-sm'" :disabled="usersPage === usersTotalPages">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <!-- Create User Modal -->
    <div x-show="isCreateOpen" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="fixed inset-0 bg-[#0f172a]/45 backdrop-blur-[2px]"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-[28px] w-full max-w-md overflow-hidden shadow-2xl p-8 flex flex-col gap-6"
                 @click.away="isCreateOpen = false">
                
                <div class="flex items-start justify-between border-b border-[#f1f5f9] pb-4">
                    <div class="flex flex-col gap-1">
                        <h3 class="text-lg font-bold text-[#0f5132] leading-none">Tambah Pengguna Baru</h3>
                        <p class="text-xs text-[#94a3b8]">Tambahkan data warga atau administrator baru</p>
                    </div>
                    <button @click="isCreateOpen = false" class="text-[#94a3b8] hover:text-[#0f172a] transition-all p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="/admin/users" method="POST" class="flex flex-col gap-4">
                    @csrf
                    
                    <!-- Nama Lengkap -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" x-model="createForm.nama_lengkap" required
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Email -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Alamat Email</label>
                        <input type="email" name="email" x-model="createForm.email" required
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Password -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Password</label>
                        <input type="password" name="password" x-model="createForm.password" required placeholder="Min. 8 karakter"
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Peran -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Peran</label>
                        <select name="peran" x-model="createForm.peran" required
                                class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm cursor-pointer">
                            <option value="warga">Warga</option>
                            <option value="admin">Administrator</option>
                            <option value="owner" x-show="currentUserRole === 'owner'">Owner</option>
                        </select>
                    </div>

                    <!-- Wilayah RW -->
                    <div class="flex flex-col gap-2" x-show="createForm.peran === 'warga'">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Wilayah RW</label>
                        <input type="text" name="wilayah_rw" x-model="createForm.wilayah_rw" :required="createForm.peran === 'warga'" placeholder="Contoh: RW 02"
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 mt-4 border-t border-[#f1f5f9] pt-5">
                        <button type="button" @click="isCreateOpen = false"
                                class="border border-[#cbd5e1] hover:bg-[#f8fafc] text-[#475569] text-xs font-bold px-5 py-3 rounded-xl cursor-pointer bg-white">
                            Batal
                        </button>
                        <button type="submit"
                                class="bg-[#1e5c3f] hover:bg-[#15462e] text-white text-xs font-bold px-6 py-3 rounded-xl cursor-pointer shadow-md">
                            Tambah Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Send Email Modal -->
    <div x-show="isEmailOpen" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="fixed inset-0 bg-[#0f172a]/45 backdrop-blur-[2px]"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-[28px] w-full max-w-md overflow-hidden shadow-2xl p-8 flex flex-col gap-6"
                 @click.away="isEmailOpen = false">
                
                <div class="flex items-start justify-between border-b border-[#f1f5f9] pb-4">
                    <div class="flex flex-col gap-1">
                        <h3 class="text-lg font-bold text-[#0f5132] leading-none">Kirim Email Kustom</h3>
                        <p class="text-xs text-[#94a3b8]" x-text="'Kirim notifikasi email ke ' + emailForm.nama_lengkap"></p>
                    </div>
                    <button @click="isEmailOpen = false" class="text-[#94a3b8] hover:text-[#0f172a] transition-all p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="'/admin/users/' + emailForm.db_id + '/send-email'" method="POST" class="flex flex-col gap-4">
                    @csrf
                    
                    <!-- Pilihan Tipe Templat -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Tipe Email / Templat</label>
                        <select x-model="emailForm.templateType" @change="applyEmailTemplate()"
                                class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm cursor-pointer">
                            <option value="custom">Tulis Manual (Kustom)</option>
                            <option value="password_reset">Pergantian Password</option>
                            <option value="compost_reminder">Pengingat Setoran Kompos</option>
                        </select>
                    </div>

                    <!-- Subjek Email -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Subjek Email</label>
                        <input type="text" name="subject" x-model="emailForm.subject" required placeholder="Contoh: Pengingat Keamanan Akun"
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Judul Pesan di Email -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Judul Pesan (Title)</label>
                        <input type="text" name="title" x-model="emailForm.title" required placeholder="Contoh: Atur Ulang Kata Sandi Akun"
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Isi Pesan -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Isi Pesan (Message Body)</label>
                        <textarea name="message" x-model="emailForm.message" required rows="5" placeholder="Tulis isi pesan di sini..."
                                  class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm resize-none"></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 mt-4 border-t border-[#f1f5f9] pt-5">
                        <button type="button" @click="isEmailOpen = false"
                                class="border border-[#cbd5e1] hover:bg-[#f8fafc] text-[#475569] text-xs font-bold px-5 py-3 rounded-xl cursor-pointer bg-white">
                            Batal
                        </button>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-6 py-3 rounded-xl cursor-pointer shadow-md">
                            Kirim Email
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div x-show="isEditOpen" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="fixed inset-0 bg-[#0f172a]/45 backdrop-blur-[2px]"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-[28px] w-full max-w-md overflow-hidden shadow-2xl p-8 flex flex-col gap-6"
                 @click.away="isEditOpen = false">
                
                <div class="flex items-start justify-between border-b border-[#f1f5f9] pb-4">
                    <div class="flex flex-col gap-1">
                        <h3 class="text-lg font-bold text-[#0f5132] leading-none">Ubah Data Pengguna</h3>
                        <p class="text-xs text-[#94a3b8]">Perbarui informasi akun pengguna terpilih</p>
                    </div>
                    <button @click="isEditOpen = false" class="text-[#94a3b8] hover:text-[#0f172a] transition-all p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="'/admin/users/' + editForm.db_id" method="POST" class="flex flex-col gap-4">
                    @csrf
                    @method('PUT')
                    
                    <!-- Nama Lengkap -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" x-model="editForm.nama_lengkap" required
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Email -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Alamat Email</label>
                        <input type="email" name="email" x-model="editForm.email" required
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Password -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Password Baru (Opsional)</label>
                        <input type="password" name="password" x-model="editForm.password" placeholder="Kosongkan jika tidak ingin diubah"
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Peran -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Peran</label>
                        <select name="peran" x-model="editForm.peran" required
                                class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm cursor-pointer">
                            <option value="warga">Warga</option>
                            <option value="admin">Administrator</option>
                            <option value="owner" x-show="currentUserRole === 'owner'">Owner</option>
                        </select>
                    </div>

                    <!-- Wilayah RW -->
                    <div class="flex flex-col gap-2" x-show="editForm.peran === 'warga'">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Wilayah RW</label>
                        <input type="text" name="wilayah_rw" x-model="editForm.wilayah_rw" :required="editForm.peran === 'warga'" placeholder="Contoh: RW 02"
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Status -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Status</label>
                        <select name="status" x-model="editForm.status" required
                                class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#0f172a] shadow-sm cursor-pointer">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 mt-4 border-t border-[#f1f5f9] pt-5">
                        <button type="button" @click="isEditOpen = false"
                                class="border border-[#cbd5e1] hover:bg-[#f8fafc] text-[#475569] text-xs font-bold px-5 py-3 rounded-xl cursor-pointer bg-white">
                            Batal
                        </button>
                        <button type="submit"
                                class="bg-[#1e5c3f] hover:bg-[#15462e] text-white text-xs font-bold px-6 py-3 rounded-xl cursor-pointer shadow-md">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="isDeleteOpen" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="fixed inset-0 bg-[#0f172a]/45 backdrop-blur-[2px]"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-[28px] w-full max-w-sm overflow-hidden shadow-2xl p-8 flex flex-col gap-6"
                 @click.away="isDeleteOpen = false">
                
                <div class="flex flex-col items-center text-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="text-base font-bold text-[#0f172a]">Hapus Pengguna?</h3>
                        <p class="text-xs text-[#64748b] px-2">Anda yakin ingin menghapus akun <span class="font-bold text-red-600" x-text="deleteUser.name"></span> secara permanen? Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <form :action="'/admin/users/' + deleteUser.db_id" method="POST" class="flex items-center justify-center gap-3">
                    @csrf
                    @method('DELETE')
                    
                    <button type="button" @click="isDeleteOpen = false"
                            class="w-1/2 border border-[#cbd5e1] hover:bg-[#f8fafc] text-[#475569] text-xs font-bold py-3 rounded-xl cursor-pointer bg-white">
                        Batal
                    </button>
                    <button type="submit"
                            class="w-1/2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-3 rounded-xl cursor-pointer shadow-sm">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function usersComponent() {
        return {
            currentUserRole: '{{ Auth::user()->peran }}',
            userSearch: '',
            roleFilter: '',
            rwFilter: '',
            usersList: @json($formattedUsers),
            
            isCreateOpen: false,
            isEditOpen: false,
            isDeleteOpen: false,
            isEmailOpen: false,
            usersPage: 1,
            usersPerPage: 5,
            get usersTotalPages() {
                return Math.ceil(this.filteredUsers.length / this.usersPerPage) || 1;
            },
            get paginatedUsers() {
                const page = Math.min(this.usersPage, this.usersTotalPages);
                return this.filteredUsers.slice((page - 1) * this.usersPerPage, page * this.usersPerPage);
            },
            
            createForm: {
                nama_lengkap: '',
                email: '',
                password: '',
                peran: 'warga',
                wilayah_rw: ''
            },
            
            editForm: {
                db_id: '',
                nama_lengkap: '',
                email: '',
                password: '',
                peran: 'warga',
                wilayah_rw: '',
                status: 'Aktif'
            },
            
            deleteUser: {
                db_id: '',
                name: ''
            },
            
            emailForm: {
                db_id: '',
                nama_lengkap: '',
                templateType: 'custom',
                subject: '',
                title: '',
                message: ''
            },

            openCreateModal() {
                this.createForm = {
                    nama_lengkap: '',
                    email: '',
                    password: '',
                    peran: 'warga',
                    wilayah_rw: ''
                };
                this.isCreateOpen = true;
            },

            openEditModal(user) {
                this.editForm = {
                    db_id: user.db_id,
                    nama_lengkap: user.name,
                    email: user.email,
                    password: '',
                    peran: user.role === 'Admin' ? 'admin' : 'warga',
                    wilayah_rw: user.raw_rw || '',
                    status: user.status
                };
                this.isEditOpen = true;
            },

            openDeleteModal(user) {
                this.deleteUser = {
                    db_id: user.db_id,
                    name: user.name
                };
                this.isDeleteOpen = true;
            },

            openEmailModal(user) {
                this.emailForm = {
                    db_id: user.db_id,
                    nama_lengkap: user.name,
                    templateType: 'custom',
                    subject: '',
                    title: '',
                    message: ''
                };
                this.isEmailOpen = true;
            },

            applyEmailTemplate() {
                if (this.emailForm.templateType === 'password_reset') {
                    this.emailForm.subject = 'Pemberitahuan Keamanan: Pergantian Password Akun';
                    this.emailForm.title = 'Ubah Sandi Akun Anda';
                    this.emailForm.message = 'Demi menjaga keamanan data pribadi Anda di platform Smart Compost Village, kami menyarankan agar Anda segera melakukan pembaruan kata sandi secara berkala.\n\nSilakan masuk ke menu profil Anda pada dashboard warga untuk mengubah kata sandi lama Anda dengan yang baru.\n\nApabila Anda merasa tidak pernah meminta perubahan ini, harap hubungi pengurus RW setempat.';
                } else if (this.emailForm.templateType === 'compost_reminder') {
                    this.emailForm.subject = 'Pengingat Harian: Setoran Sampah Organik';
                    this.emailForm.title = 'Ayo Lakukan Setoran Sampah!';
                    this.emailForm.message = 'Kami ingin mengingatkan agar Anda dapat melakukan penyetoran sampah organik harian ke lokasi mesin komposter otomatis terdekat.\n\nKontribusi Anda sangat berharga dalam mempercepat program pemanfaatan limbah hijau dan menjaga kelestarian desa kita.\n\nJangan lupa mencatat jumlah setoran Anda di menu \'Setor Sampah\' pada website ini.';
                } else {
                    this.emailForm.subject = '';
                    this.emailForm.title = '';
                    this.emailForm.message = '';
                }
            },

            get filteredUsers() {
                return this.usersList.filter(user => {
                    const matchesSearch = user.name.toLowerCase().includes(this.userSearch.toLowerCase()) || 
                                          user.email.toLowerCase().includes(this.userSearch.toLowerCase()) ||
                                          user.id.toLowerCase().includes(this.userSearch.toLowerCase());
                    const matchesRole = this.roleFilter === '' || user.role === this.roleFilter;
                    const matchesRw = this.rwFilter === '' || user.rw === this.rwFilter;
                    return matchesSearch && matchesRole && matchesRw;
                });
            }
        }
    }
</script>
