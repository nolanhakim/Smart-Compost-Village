<!-- TAB 6: EMAIL BROADCAST & HISTORY VIEW (ADMIN) -->
<div x-show="activeTab === 'emails'" 
     x-transition:enter="transition ease-out duration-200" 
     class="flex flex-col gap-6" 
     style="display: none;"
     x-data="emailsComponent()">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex flex-col gap-1 max-w-xl">
            <h2 class="text-2xl font-bold text-[#0f5132]">Broadcast & Riwayat Email</h2>
            <p class="text-xs text-[#64748b]">Kirim email broadcast ke seluruh pengguna aktif atau lihat riwayat pengiriman surat elektronik Anda.</p>
        </div>
    </div>

    <!-- Two column layout: Broadcast Form on Left (col-span-2), Stats or quick actions on Right (col-span-1) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Form Panel -->
        <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 lg:col-span-2 flex flex-col gap-5">
            <h3 class="text-sm font-bold text-[#0f5132] border-b border-[#f1f5f9] pb-3">Kirim Email Broadcast</h3>
            
            <form action="{{ route('admin.emails.broadcast') }}" method="POST" class="flex flex-col gap-5">
                @csrf
                
                <!-- Target & Tipe Preset -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#334155]">Target Penerima <span class="text-red-500">*</span></label>
                        <select name="target" required x-model="broadcastForm.target"
                                class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155] cursor-pointer">
                            <option value="semua">Semua Pengguna Aktif (Warga & Admin)</option>
                            <option value="warga">Hanya Warga Aktif</option>
                            <option value="admin">Hanya Administrator</option>
                            <option value="spesifik">Pengguna Spesifik</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#334155]">Tipe / Templat Preset</label>
                        <select x-model="broadcastForm.templateType" @change="applyBroadcastTemplate()"
                                class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155] cursor-pointer">
                            <option value="custom">Tulis Manual (Kustom)</option>
                            <option value="system_maintenance">Pemberitahuan Pemeliharaan Sistem</option>
                            <option value="village_event">Kegiatan Sosial Sosialisasi Kompos</option>
                        </select>
                    </div>
                </div>

                <!-- Specific User Dropdown (conditional) -->
                <div class="flex flex-col gap-1.5" x-show="broadcastForm.target === 'spesifik'" style="display: none;" x-transition>
                    <label class="text-xs font-bold text-[#334155]">Pilih Pengguna <span class="text-red-500">*</span></label>
                    <select name="user_id" :required="broadcastForm.target === 'spesifik'"
                            class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155] cursor-pointer">
                        <option value="">Pilih pengguna...</option>
                        @foreach($formattedUsers as $u)
                            <option value="{{ $u['db_id'] }}">{{ $u['name'] }} ({{ $u['email'] }} - {{ $u['role'] }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Subjek Email -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#334155]">Subjek Email <span class="text-red-500">*</span></label>
                    <input type="text" name="subject" x-model="broadcastForm.subject" required placeholder="Contoh: Pengumuman Pemeliharaan Website"
                           class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155]">
                </div>

                <!-- Judul Pesan di Email -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#334155]">Judul Pesan (Title) <span class="text-red-500">*</span></label>
                    <input type="text" name="title" x-model="broadcastForm.title" required placeholder="Contoh: Pemeliharaan Server Bulanan"
                           class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155]">
                </div>

                <!-- Isi Pesan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-[#334155]">Isi Pesan (Message Body) <span class="text-red-500">*</span></label>
                    <textarea name="message" x-model="broadcastForm.message" required rows="6" placeholder="Tulis pengumuman broadcast Anda di sini..."
                              class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155] resize-none"></textarea>
                </div>

                <!-- Action Button -->
                <button type="submit" class="bg-[#1e5c3f] hover:bg-[#15462e] text-white text-xs font-semibold py-3 px-6 rounded-xl flex items-center justify-center gap-2 cursor-pointer transition-all w-fit shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                    </svg>
                    <span>Kirim Broadcast</span>
                </button>
            </form>
        </div>

        <!-- Quick Tips Sidebar -->
        <div class="flex flex-col gap-6">
            <div class="bg-[#e9ecef] text-[#495057] rounded-2xl p-6 flex flex-col gap-4 shadow-sm border border-[#dee2e6] font-sans text-xs">
                <h4 class="font-bold text-[#1e293b]">💡 Tips Pengiriman</h4>
                <ul class="list-disc pl-4 flex flex-col gap-2 leading-relaxed text-[#495057] font-medium">
                    <li>Gunakan **Broadcast** untuk membagikan pengumuman penting seputar operasional mesin komposter atau jadwal rapat desa.</li>
                    <li>Untuk urusan privat (seperti ganti sandi), gunakan opsi tombol **Email** langsung dari tabel **Kelola Hak Akses**.</li>
                    <li>Suhu dan kebersihan server terjamin, semua email yang dikirim akan dicatat pada riwayat di bawah ini.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sent Emails Table (Riwayat Pengiriman) -->
    <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm overflow-hidden mt-8">
        <div class="px-6 py-4 border-b border-[#e2e8f0] flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#0f5132]">Riwayat Pengiriman Email</h3>
        </div>
        
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f8fafc] border-b border-[#e2e8f0] text-[10px] uppercase font-bold text-[#94a3b8] tracking-wider">
                        <th class="py-4 px-6">ID Email</th>
                        <th class="py-4 px-6">Tanggal & Waktu</th>
                        <th class="py-4 px-6">Tipe</th>
                        <th class="py-4 px-6">Penerima</th>
                        <th class="py-4 px-6">Subjek</th>
                        <th class="py-4 px-6">Pengirim</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-[#334155] divide-y divide-[#f1f5f9]">
                    <template x-for="mail in paginatedEmails" :key="mail.id">
                        <tr class="hover:bg-[#f8fafc] transition-colors duration-150">
                            <td class="py-4 px-6 font-semibold text-[#64748b]" x-text="mail.id"></td>
                            <td class="py-4 px-6 font-medium text-[#475569]" x-text="mail.time"></td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold"
                                    :class="mail.type === 'Broadcast' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'"
                                    x-text="mail.type"></span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-col">
                                    <span class="font-bold text-[#1e293b]" x-text="mail.recipient_name"></span>
                                    <span class="text-[10px] text-[#94a3b8]" x-text="mail.recipient_email"></span>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-[#475569]" x-text="mail.subject"></td>
                            <td class="py-4 px-6 font-medium text-[#64748b]" x-text="mail.sender"></td>
                            <td class="py-4 px-6 text-right">
                                <button @click="previewEmail(mail)" class="text-[#1e5c3f] hover:text-[#15462e] font-bold hover:underline cursor-pointer">Detail</button>
                            </td>
                        </tr>
                    </template>
                    <template x-if="filteredEmails.length === 0">
                        <tr>
                            <td colspan="7" class="py-8 text-center text-[#94a3b8] font-medium text-xs">
                                Belum ada riwayat pengiriman email.
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Mobile view for history -->
        <div class="md:hidden p-4 flex flex-col gap-3">
            <template x-for="mail in paginatedEmails" :key="mail.id">
                <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl p-4 flex flex-col gap-2">
                    <div class="flex justify-between items-center text-xs">
                        <span class="font-semibold text-[#64748b]" x-text="mail.id"></span>
                        <span class="text-[10px] text-[#94a3b8]" x-text="mail.time"></span>
                    </div>
                    <div class="border-t border-[#e2e8f0] my-1"></div>
                    <div class="text-xs">
                        <p class="font-bold text-[#1e293b]"><span class="text-slate-400 font-medium">To: </span><span x-text="mail.recipient_name"></span></p>
                        <p class="text-[10px] text-slate-500" x-text="mail.recipient_email"></p>
                        <p class="font-medium text-[#475569] mt-1"><span class="text-slate-400">Sub: </span><span x-text="mail.subject"></span></p>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-[#f1f5f9]">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                              :class="mail.type === 'Broadcast' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'"
                              x-text="mail.type"></span>
                        <button @click="previewEmail(mail)" class="text-[#1e5c3f] font-bold text-xs">Detail</button>
                    </div>
                </div>
            </template>
            <template x-if="filteredEmails.length === 0">
                <div class="py-8 text-center text-[#94a3b8] font-medium text-xs">
                    Belum ada riwayat pengiriman email.
                </div>
            </template>
        </div>

        <!-- Table Pagination -->
        <div class="px-6 py-4 bg-[#f8fafc] border-t border-[#e2e8f0] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-semibold text-[#64748b]">
            <span x-text="'Menampilkan ' + (filteredEmails.length > 0 ? (emailsPage - 1) * emailsPerPage + 1 : 0) + '-' + Math.min(emailsPage * emailsPerPage, filteredEmails.length) + ' dari ' + filteredEmails.length + ' data'"></span>
            <div class="flex items-center gap-1.5" x-show="emailsTotalPages > 1">
                <button @click="if (emailsPage > 1) emailsPage--" :class="emailsPage === 1 ? 'p-1 rounded-lg border border-[#e2e8f0] bg-[#f1f5f9] text-slate-300 cursor-not-allowed' : 'p-1 rounded-lg border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc] cursor-pointer shadow-sm'" :disabled="emailsPage === 1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <template x-for="p in emailsTotalPages" :key="p">
                    <button @click="emailsPage = p" class="w-7 h-7 flex items-center justify-center rounded-lg font-bold transition-all shadow-sm cursor-pointer"
                        :class="emailsPage === p ? 'bg-[#1e5c3f] text-white shadow-sm' : 'border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc]'"
                        x-text="p"></button>
                </template>
                <button @click="if (emailsPage < emailsTotalPages) emailsPage++" :class="emailsPage === emailsTotalPages ? 'p-1 rounded-lg border border-[#e2e8f0] bg-[#f1f5f9] text-slate-300 cursor-not-allowed' : 'p-1 rounded-lg border border-[#cbd5e1] bg-white text-[#334155] hover:bg-[#f8fafc] cursor-pointer shadow-sm'" :disabled="emailsPage === emailsTotalPages">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Email Detail Preview Modal -->
    <div x-show="isPreviewOpen" 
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
            <div class="relative bg-white rounded-[28px] w-full max-w-lg overflow-hidden shadow-2xl p-8 flex flex-col gap-6"
                 @click.away="isPreviewOpen = false">
                
                <div class="flex items-start justify-between border-b border-[#f1f5f9] pb-4">
                    <div class="flex flex-col gap-1">
                        <h3 class="text-lg font-bold text-[#0f5132] leading-none" x-text="previewForm.id">Detail Email</h3>
                        <p class="text-xs text-[#94a3b8]" x-text="'Dikirim oleh: ' + previewForm.sender + ' pada ' + previewForm.time"></p>
                    </div>
                    <button @click="isPreviewOpen = false" class="text-[#94a3b8] hover:text-[#0f172a] transition-all p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex flex-col gap-4 text-xs font-semibold text-[#334155]">
                    <div class="grid grid-cols-3 border-b border-[#f1f5f9] pb-2.5">
                        <span class="text-[#94a3b8] uppercase tracking-wider text-[10px] font-extrabold">Kepada</span>
                        <span class="col-span-2 font-bold text-[#0f172a]" x-text="previewForm.recipient_name + ' (' + previewForm.recipient_email + ')'"></span>
                    </div>
                    <div class="grid grid-cols-3 border-b border-[#f1f5f9] pb-2.5">
                        <span class="text-[#94a3b8] uppercase tracking-wider text-[10px] font-extrabold">Subjek</span>
                        <span class="col-span-2 font-bold text-[#0f172a]" x-text="previewForm.subject"></span>
                    </div>
                    <div class="grid grid-cols-3 border-b border-[#f1f5f9] pb-2.5">
                        <span class="text-[#94a3b8] uppercase tracking-wider text-[10px] font-extrabold">Judul Pesan</span>
                        <span class="col-span-2 font-bold text-[#0f172a]" x-text="previewForm.title"></span>
                    </div>
                    <div class="flex flex-col gap-2 mt-2">
                        <span class="text-[#94a3b8] uppercase tracking-wider text-[10px] font-extrabold">Isi Surat Elektronik</span>
                        <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl p-4 text-xs leading-relaxed text-[#475569] font-medium whitespace-pre-line max-h-60 overflow-y-auto" x-text="previewForm.message"></div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-4 border-t border-[#f1f5f9] pt-5">
                    <button type="button" @click="isPreviewOpen = false"
                            class="bg-[#1e5c3f] hover:bg-[#15462e] text-white text-xs font-bold px-6 py-3 rounded-xl cursor-pointer shadow-md">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function emailsComponent() {
        return {
            emailsList: @json($formattedEmails),
            emailsPage: 1,
            emailsPerPage: 5,
            isPreviewOpen: false,
            
            get filteredEmails() {
                return this.emailsList;
            },
            get emailsTotalPages() {
                return Math.ceil(this.filteredEmails.length / this.emailsPerPage) || 1;
            },
            get paginatedEmails() {
                const page = Math.min(this.emailsPage, this.emailsTotalPages);
                return this.filteredEmails.slice((page - 1) * this.emailsPerPage, page * this.emailsPerPage);
            },
            
            broadcastForm: {
                target: 'semua',
                templateType: 'custom',
                subject: '',
                title: '',
                message: ''
            },
            
            previewForm: {
                id: '',
                sender: '',
                recipient_name: '',
                recipient_email: '',
                subject: '',
                title: '',
                message: '',
                time: ''
            },
            
            previewEmail(mail) {
                this.previewForm = {
                    id: mail.id,
                    sender: mail.sender,
                    recipient_name: mail.recipient_name,
                    recipient_email: mail.recipient_email,
                    subject: mail.subject,
                    title: mail.title,
                    message: mail.message,
                    time: mail.time
                };
                this.isPreviewOpen = true;
            },
            
            applyBroadcastTemplate() {
                if (this.broadcastForm.templateType === 'system_maintenance') {
                    this.broadcastForm.subject = 'Pemberitahuan: Pemeliharaan Server & Pembaruan Sistem';
                    this.broadcastForm.title = 'Pemeliharaan Website Smart Compost Village';
                    this.broadcastForm.message = 'Halo Rekan-Rekan Warga,\n\nKami menginfokan bahwa website Smart Compost Village akan mengalami pemeliharaan server berkala (maintenance) pada hari Sabtu ini pukul 23.00 - 02.00 WIB.\n\nSelama masa ini, Anda mungkin tidak dapat memasukkan data setoran sampah organik. Kami meminta maaf atas ketidaknyamanan ini dan berterima kasih atas kesabaran Anda.\n\nSalam Hangat,\nTim Pengelola Smart Compost Village';
                } else if (this.broadcastForm.templateType === 'village_event') {
                    this.broadcastForm.subject = 'Undangan Kegiatan: Sosialisasi Pengolahan Pupuk Kompos Organik';
                    this.broadcastForm.title = 'Sosialisasi & Edukasi Mesin Komposter IoT';
                    this.broadcastForm.message = 'Halo Rekan-Rekan Warga,\n\nMari hadiri acara sosialisasi pemanfaatan pupuk kompos dan demonstrasi penggunaan mesin komposter pintar berbasis IoT. Acara akan dilaksanakan pada:\n\nHari/Tanggal: Minggu Depan\nWaktu: 09.00 WIB - Selesai\nTempat: Balai Warga RW 02\n\nKegiatan ini bertujuan meningkatkan pengetahuan kita dalam mengubah sampah rumah tangga menjadi berkah pertanian dan kelestarian alam.\n\nKehadiran Bapak/Ibu sekalian sangat kami harapkan.\n\nSalam,\nPengurus Desa & Tim KKN';
                } else {
                    this.broadcastForm.subject = '';
                    this.broadcastForm.title = '';
                    this.broadcastForm.message = '';
                }
            }
        }
    }
</script>
