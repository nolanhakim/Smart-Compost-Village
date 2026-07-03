<!-- TAB 2: ADD DEPOSIT VIEW (USER/WARGA) -->
<div x-show="activeTab === 'add_deposit'" 
     x-transition:enter="transition ease-out duration-200" 
     class="flex flex-col gap-6" 
     style="display: none;"
     x-effect="depositForm.rwName = {{ json_encode(Auth::user()->nama_lengkap . ' (' . (Auth::user()->wilayah_rw ?? '-') . ')') }}">
    
    <div class="flex flex-col gap-1">
        <h2 class="text-2xl font-bold text-[#0f5132]">Setor Sampah Organik Anda</h2>
        <p class="text-xs text-[#64748b]">Kirim laporan setoran sampah Anda untuk dicatat oleh RW.</p>
    </div>

    <!-- Two-column grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Left form panel (Col-span 2) -->
        <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 lg:col-span-2 flex flex-col gap-5">
            <form action="{{ route('deposits.store') }}" method="POST" 
                @submit="
                    isSubmitting = true;
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Mengirim Setoran...',
                            text: 'Mohon tunggu sebentar, data setoran Anda sedang dikirim.',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            customClass: {
                                popup: 'rounded-[24px] p-8 shadow-2xl bg-white border border-slate-100',
                                title: 'text-xl font-bold text-slate-800 tracking-tight mt-4',
                                htmlContainer: 'text-sm text-slate-500 font-medium leading-relaxed mt-2'
                            },
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    }
                " 
                class="flex flex-col gap-6">
                @csrf
                <!-- Row 1 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#334155]">Nama/Nomor RW</label>
                        <!-- Lock the input for citizens -->
                        <input type="text" 
                            x-model="depositForm.rwName"
                            disabled
                            class="border border-[#e2e8f0] rounded-xl px-4 py-2.5 text-xs font-medium focus:outline-none text-[#94a3b8] bg-[#f1f5f9] cursor-not-allowed">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#334155]">Tanggal Input <span class="text-red-500">*</span></label>
                        <input type="date" 
                            name="tanggal_input"
                            x-model="depositForm.inputDate"
                            required
                            class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-2.5 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155]">
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#334155]">Berat Sampah (Kg) <span class="text-red-500">*</span></label>
                        <div class="relative flex items-center">
                            <input type="number" step="0.1" 
                                name="berat_sampah"
                                x-model="depositForm.weight"
                                required
                                placeholder="0.0"
                                class="w-full border border-[#e2e8f0] bg-white rounded-xl pl-4 pr-12 py-2.5 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155]">
                            <span class="absolute right-4 text-xs font-semibold text-[#94a3b8]">Kg</span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#334155]">Jenis Sampah <span class="text-red-500">*</span></label>
                        <select name="jenis_sampah"
                            x-model="depositForm.category"
                            required
                            class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-2.5 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#1e5c3f] text-[#334155] cursor-pointer">
                            <option value="">Pilih kategori...</option>
                            <option value="Sisa Dapur">Sisa Dapur</option>
                            <option value="Limbah Kebun">Limbah Kebun</option>
                            <option value="Campuran">Campuran</option>
                        </select>
                    </div>
                </div>


                <!-- Action button -->
                <button type="submit" 
                    :disabled="isSubmitting"
                    :class="isSubmitting ? 'bg-[#94a3b8] cursor-not-allowed opacity-85 pointer-events-none' : 'bg-[#1e5c3f] hover:bg-[#15462e] cursor-pointer'"
                    class="text-white text-xs font-semibold py-3 px-6 rounded-xl flex items-center justify-center gap-2 transition-all w-fit shadow-md">
                    <!-- Loading Spinner -->
                    <svg x-show="isSubmitting" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <!-- Normal Icon -->
                    <svg x-show="!isSubmitting" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                    </svg>
                    <span x-text="isSubmitting ? 'Mengirim Setoran...' : 'Kirim Setoran'">Kirim Setoran</span>
                </button>
            </form>
        </div>

        <!-- Right sidebar helper widgets -->
        <div class="flex flex-col gap-6">
            <!-- Widget 1: Preview Estimasi -->
            <div class="bg-[#e9ecef] text-[#495057] rounded-2xl p-6 flex flex-col gap-4 shadow-sm border border-[#dee2e6] font-sans">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#94a3b8]">Preview Estimasi</p>
                    <h4 class="text-xs font-bold text-[#1e293b] mt-1">Estimasi Kematangan Awal (Hari ke-30)</h4>
                    <h3 class="text-2xl font-black text-[#0f5132] mt-1" x-text="previewHarvestDate">12 Juli 2026</h3>
                </div>
                <div class="w-full bg-[#ced4da] h-2 rounded-full overflow-hidden">
                    <div class="bg-[#1e5c3f] h-full" style="width: 50%"></div>
                </div>
                <div class="text-[10px] text-[#6c757d] leading-relaxed flex flex-col gap-1.5 font-medium">
                    <p><strong>Estimasi waktu pengomposan:</strong> 30–45 hari (±1–1,5 bulan).</p>
                    <p>Dengan penggunaan bioaktivator dan sistem pengadukan otomatis, proses pengomposan dapat berlangsung lebih cepat dibanding metode konvensional. Lama pengomposan dipengaruhi oleh jenis bahan organik, kelembapan, suhu, dan kondisi lingkungan.</p>
                </div>
            </div>

            <!-- Widget 2: Ubah Sampah Jadi Berkah Card -->
            <div class="relative overflow-hidden rounded-2xl h-44 shadow-md flex items-end">
                <img src="/images/compost_hands.png" alt="Soil hands" class="absolute inset-0 w-full h-full object-cover brightness-[0.65] hover:scale-105 transition-all duration-500">
                <div class="relative p-6 text-white flex flex-col gap-1 z-10">
                    <h4 class="text-xs font-bold leading-snug">Ubah Sampah Jadi Berkah untuk Desa Kita.</h4>
                </div>
            </div>
        </div>
    </div>
</div>
