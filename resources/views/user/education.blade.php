<!-- TAB 4: EDUCATION VIEW -->
<div x-show="activeTab === 'education'" x-transition:enter="transition ease-out duration-200" class="flex flex-col gap-6" style="display: none;" 
     x-data="{
         eduTab: 'edukasi',
         checkedFilters: { check1: false, check2: false, check3: false },
         showVideoOverlay: false,
         currentVideo: ''
     }">
    
    <!-- Header -->
    <div class="flex flex-col gap-1">
        <h2 class="text-2xl font-bold text-[#0f5132]">Pusat Pembelajaran Digital</h2>
        <p class="text-xs text-[#64748b]">Akses panduan lengkap pengelolaan sampah desa, pengoperasian alat cerdas, dan prosedur perawatan rutin untuk menjaga keberlanjutan lingkungan kita.</p>
    </div>

    <!-- Inner sub-navigation buttons -->
    <div class="flex items-center gap-1.5 bg-[#f1f5f9] p-1 rounded-xl w-fit">
        <button @click="eduTab = 'edukasi'" 
            class="px-4 py-2 text-xs font-bold rounded-lg cursor-pointer transition-all"
            :class="eduTab === 'edukasi' ? 'bg-[#1e5c3f] text-white shadow-sm' : 'text-[#64748b] hover:text-black'">
            Langkah Komposter
        </button>
        <button @click="eduTab = 'panduan'" 
            class="px-4 py-2 text-xs font-bold rounded-lg cursor-pointer transition-all"
            :class="eduTab === 'panduan' ? 'bg-[#1e5c3f] text-white shadow-sm' : 'text-[#64748b] hover:text-black'">
            Tutorial Penggunaan Mesin
        </button>
        <button @click="eduTab = 'perawatan'" 
            class="px-4 py-2 text-xs font-bold rounded-lg cursor-pointer transition-all"
            :class="eduTab === 'perawatan' ? 'bg-[#1e5c3f] text-white shadow-sm' : 'text-[#64748b] hover:text-black'">
            Tutorial Pemeliharaan Mesin
        </button>
    </div>

    <!-- Video overlay player modal simulation -->
    <div x-show="showVideoOverlay" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl w-full max-w-2xl overflow-hidden shadow-2xl relative">
            <button @click="showVideoOverlay = false" class="absolute top-4 right-4 z-10 bg-black/60 text-white rounded-full p-2 hover:bg-black">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="aspect-video bg-black flex items-center justify-center relative">
                <!-- Simulated video player screen -->
                <img :src="currentVideo === 'unboxing' ? '/images/tutorial_unboxing.png' : '/images/tutorial_panen.png'" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <div class="relative z-10 flex flex-col items-center gap-3">
                    <span class="w-16 h-16 rounded-full bg-[#1e5c3f] text-white flex items-center justify-center shadow-lg animate-pulse">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-8 h-8 pl-1">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </span>
                    <h3 class="text-white text-base font-extrabold" x-text="currentVideo === 'unboxing' ? 'Unboxing & Setup Mesin V2' : 'Tanda Kompos Siap Panen'"></h3>
                    <p class="text-[#a0cfa5] text-xs font-semibold">Simulasi Pemutaran Video Tutorial</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB CONTENT: LANGKAH KOMPOSTER -->
    <div x-show="eduTab === 'edukasi'" x-transition:enter="transition ease-out duration-200" class="flex flex-col gap-6">
        <div class="bg-white border border-[#e2e8f0] rounded-3xl p-8 shadow-sm flex flex-col gap-6 font-sans">
            
            <!-- Badge / Tag -->
            <div class="flex items-center gap-2">
                <span class="bg-[#d1e7dd] text-[#0f5132] text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-md tracking-wider">Panduan Praktis</span>
                <span class="text-[10px] text-[#64748b] font-semibold">Komposter Drum Putar (Compost Tumbler)</span>
            </div>
            
            <h3 class="text-2xl font-extrabold text-[#1e293b] leading-tight">Langkah Komposter</h3>
            
            <!-- Section 1: Pengisian Komposter Drum Putar -->
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-2 border-b border-[#f1f5f9] pb-2">
                    <span class="w-7 h-7 rounded-lg bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-sm shadow-sm">I</span>
                    <h4 class="text-base font-extrabold text-[#1e293b]">Pengisian Komposter Drum Putar</h4>
                </div>
                
                <div class="flex flex-col gap-4 mt-2">
                    
                    <!-- Step 1: Menyiapkan Bahan -->
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] p-5 rounded-2xl flex flex-col gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">1</span>
                            <h5 class="font-bold text-sm text-[#1e293b]">Menyiapkan Bahan Organik dan Takaran Komposisi</h5>
                        </div>
                        <p class="text-xs text-[#64748b] leading-normal pl-10">
                            Siapkan bahan-bahan dengan takaran menggunakan Ember Cat 5 kg (Setara Volume 5 Liter) untuk memenuhi total 50 liter (1/4 bagian drum):
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pl-10">
                            <div class="bg-white border border-[#e2e8f0] p-3 rounded-xl flex flex-col gap-1">
                                <span class="text-[10px] text-[#1e5c3f] font-bold uppercase">Tanah / Kompos Jadi</span>
                                <span class="text-sm font-extrabold text-[#1e293b]">2 Ember Penuh</span>
                                <span class="text-[9px] text-[#64748b]">Sebagai starter mikroba</span>
                            </div>
                            <div class="bg-white border border-[#e2e8f0] p-3 rounded-xl flex flex-col gap-1">
                                <span class="text-[10px] text-[#d97706] font-bold uppercase">Sampah Coklat</span>
                                <span class="text-sm font-extrabold text-[#1e293b]">4 Ember Penuh</span>
                                <span class="text-[9px] text-[#64748b]">Daun Kering + Arang Sekam (Sumber C)</span>
                            </div>
                            <div class="bg-white border border-[#e2e8f0] p-3 rounded-xl flex flex-col gap-1">
                                <span class="text-[10px] text-[#16a34a] font-bold uppercase">Sampah Hijau</span>
                                <span class="text-sm font-extrabold text-[#1e293b]">4 Ember Penuh</span>
                                <span class="text-[9px] text-[#64748b]">Sisa Sayur + Sedikit Pakan Lele (Sumber N)</span>
                            </div>
                        </div>
                        <!-- Alert Box: Bahan Dilarang -->
                        <div class="mt-2 ml-10 p-3 bg-red-50 border border-red-200 rounded-xl flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <div>
                                <span class="text-xs font-bold text-red-800">Bahan yang Dilarang:</span>
                                <p class="text-[11px] text-red-700 leading-relaxed mt-0.5">
                                    Tulang, daging, minyak, susu, dan kotoran hewan karena dapat menimbulkan bau busuk serta mengundang lalat.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 2: Memotong Bahan -->
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] p-5 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                        <span class="w-7 h-7 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">2</span>
                        <div>
                            <h5 class="font-bold text-sm text-[#1e293b] mb-1.5">Memotong Bahan Organik</h5>
                            <p class="text-xs text-[#64748b] leading-relaxed">
                                Potong atau cacah sisa sayuran dan daun kering menjadi ukuran kecil sekitar <strong>1 ruas jari (1–2 cm)</strong>. Pemotongan ini berfungsi memperluas permukaan bahan agar mikroba dapat mengurai bahan secara lebih cepat.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Step 3: Mengisi Drum -->
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] p-5 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                        <span class="w-7 h-7 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">3</span>
                        <div>
                            <h5 class="font-bold text-sm text-[#1e293b] mb-1.5">Mengisi Drum Komposter</h5>
                            <p class="text-xs text-[#64748b] leading-relaxed">
                                Karena menggunakan jenis komposter putar (<em>compost tumbler</em>), bahan tidak dimasukkan secara berlapis.
                                <strong>Masukkan semua bahan</strong> (2 ember tanah, 4 ember sampah coklat, dan 4 ember sampah hijau) langsung ke dalam drum.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Step 4: Aktivator & Pengadukan -->
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] p-5 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                        <span class="w-7 h-7 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">4</span>
                        <div>
                            <h5 class="font-bold text-sm text-[#1e293b] mb-1.5">Menambahkan Aktivator Awal dan Pengadukan Pertama</h5>
                            <ul class="space-y-1.5 text-xs text-[#64748b] list-disc list-inside">
                                <li>Campurkan <strong>20 ml bioaktivator EM4</strong> ke dalam <strong>1 liter air</strong>.</li>
                                <li>Siramkan atau semprotkan larutan tersebut secara merata ke dalam campuran bahan di dalam drum.</li>
                                <li>Tutup pintu drum dengan rapat.</li>
                                <li>Putar drum sebanyak <strong>3–5 kali putaran</strong> agar seluruh bahan baku dan cairan EM4 tercampur secara merata (homogen).</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Step 5: Mengunci Drum -->
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] p-5 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                        <span class="w-7 h-7 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">5</span>
                        <div>
                            <h5 class="font-bold text-sm text-[#1e293b] mb-1.5">Mengunci Drum</h5>
                            <p class="text-xs text-[#64748b] leading-relaxed">
                                Pastikan pintu drum komposter terkunci dengan rapat untuk menjaga suhu di dalam drum dan mencegah masuknya hama dari luar.
                            </p>
                        </div>
                    </div>
                    
                </div>
            </div>
            
            <!-- Section 2: Tahapan Perawatan Berkala -->
            <div class="flex flex-col gap-4 mt-4">
                <div class="flex items-center gap-2 border-b border-[#f1f5f9] pb-2">
                    <span class="w-7 h-7 rounded-lg bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-sm shadow-sm">II</span>
                    <h4 class="text-base font-extrabold text-[#1e293b]">Tahapan Perawatan Berkala</h4>
                </div>
                
                <div class="flex flex-col gap-4 mt-2">
                    
                    <!-- Perawatan 1: Pengadukan Rutin -->
                    <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all duration-200">
                        <div class="flex items-center gap-3.5 mb-2.5">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center text-xs shrink-0">1</span>
                            <h5 class="font-bold text-sm text-[#1e293b]">Pengadukan Rutin (Memutar Drum)</h5>
                        </div>
                        <p class="text-xs text-[#64748b] leading-relaxed pl-9">
                            Putar drum komposter sebanyak <strong>3–5 kali setiap 2 hari sekali</strong> karena sampah hijau memiliki kelembapan awal yang tinggi (70%–85%). Memutar drum secara rutin berfungsi memasukkan oksigen (aerasi) dan menguapkan kelembapan berlebih agar proses pengomposan tetap berjalan secara aerobik (tidak membusuk dan tidak berbau).
                        </p>
                    </div>
                    
                    <!-- Perawatan 2: Menjaga Kelembapan -->
                    <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all duration-200">
                        <div class="flex items-center gap-3.5 mb-3">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center text-xs shrink-0">2</span>
                            <h5 class="font-bold text-sm text-[#1e293b]">Menjaga Kelembapan dan Penyiraman Ulang</h5>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pl-9">
                            <!-- Kondisi Basah -->
                            <div class="bg-[#fef3c7] border border-[#fde68a] p-3 rounded-xl flex flex-col gap-1.5">
                                <span class="text-[10px] text-[#b45309] font-bold uppercase">Terlalu Basah / Becek</span>
                                <p class="text-[11px] text-[#78350f] leading-normal">
                                    Jika bahan terlihat terlalu basah saat drum diputar, tambahkan arang sekam atau daun kering secukupnya untuk menyerap air.
                                </p>
                            </div>
                            <!-- Kondisi Kering -->
                            <div class="bg-[#eff6ff] border border-[#dbeafe] p-3 rounded-xl flex flex-col gap-1.5">
                                <span class="text-[10px] text-[#1d4ed8] font-bold uppercase">Terlalu Kering</span>
                                <p class="text-[11px] text-[#1e3a8a] leading-normal">
                                    Jika bahan di dalam drum terasa kering, tambahkan air bersih secukupnya (lebih diutamakan). Jika diperlukan, Anda juga bisa menambahkan larutan EM4 secukupnya untuk membantu meratakan kembali kelembapan.
                                </p>
                            </div>
                            <!-- Memasukkan Sampah Baru -->
                            <div class="bg-[#f0fdf4] border border-[#dcfce7] p-3 rounded-xl flex flex-col gap-1.5">
                                <span class="text-[10px] text-[#15803d] font-bold uppercase">Sampah Baru</span>
                                <p class="text-[11px] text-[#14532d] leading-normal">
                                    Penyiraman ulang larutan EM4 (20 ml EM4 + 1 liter air) dilakukan hanya pada saat Anda memasukkan sampah baru ke dalam drum. Setelah disiram, drum harus diputar kembali agar sampah baru tercampur rata.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Perawatan 3: Panen Kompos -->
                    <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all duration-200">
                        <div class="flex items-center gap-3.5 mb-3">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center text-xs shrink-0">3</span>
                            <h5 class="font-bold text-sm text-[#1e293b]">Panen Kompos</h5>
                        </div>
                        <p class="text-xs text-[#64748b] leading-relaxed pl-9 mb-3">
                            Kompos dapat dipanen setelah <strong>4–6 minggu</strong>.
                        </p>
                        
                        <!-- Ciri-ciri Kompos Matang (SNI) -->
                        <div class="ml-9 bg-[#f4faf7] border border-[#d1e7dd] p-4 rounded-xl">
                            <span class="text-[10px] font-bold text-[#1e5c3f] uppercase bg-[#eaf4ee] px-2 py-0.5 rounded tracking-wide">Ciri-ciri Kompos Matang (Sesuai Standar SNI):</span>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 mt-3 text-xs text-[#334155]">
                                <li class="flex items-start gap-2">
                                    <svg class="w-4 h-4 text-[#1e5c3f] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Berwarna gelap kehitaman seperti tanah</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-4 h-4 text-[#1e5c3f] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Tidak berbau busuk (berbau seperti aroma tanah)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-4 h-4 text-[#1e5c3f] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Suhu kompos sudah turun mengikuti suhu ruang</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-4 h-4 text-[#1e5c3f] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Teksturnya remah karena bentuk fisik bahan baku aslinya telah hancur terurai</span>
                                </li>
                                <li class="flex items-start gap-2 sm:col-span-2">
                                    <svg class="w-4 h-4 text-[#1e5c3f] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Hasil akan mengendap ketika direndam dalam air</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>

    <!-- TAB CONTENT: TUTORIAL PENGGUNAAN MESIN KOMPOSTER OTOMATIS -->
    <div x-show="eduTab === 'panduan'" x-transition:enter="transition ease-out duration-200" class="flex flex-col gap-6" style="display: none;">
        <!-- Tutorial Container -->
        <div class="bg-white border border-[#e2e8f0] rounded-3xl p-8 shadow-sm flex flex-col gap-6">
            <div class="flex items-center gap-2">
                <span class="bg-[#d1e7dd] text-[#0f5132] text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-md tracking-wider">Tutorial Penggunaan</span>
            </div>
            
            <h3 class="text-2xl font-extrabold text-[#1e293b] leading-tight">Tutorial Penggunaan Mesin Komposter Otomatis</h3>

            <div class="text-xs text-[#334155] leading-relaxed flex flex-col gap-6 font-sans">
                <!-- Introduction -->
                <div class="bg-gradient-to-r from-[#f4faf7] to-[#eaf7f2] p-5 rounded-2xl border-l-4 border-[#1e5c3f]">
                    <p class="font-semibold text-sm text-[#1e5c3f] italic">
                        "Mesin komposter otomatis dapat dioperasikan dalam dua mode, yaitu mode manual dan mode IoT menggunakan aplikasi Bardi Smart Home."
                    </p>
                </div>

                <!-- Section A: Pengoperasian Secara Manual -->
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-2 border-b border-[#f1f5f9] pb-2">
                        <span class="w-7 h-7 rounded-lg bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-sm shadow-sm">A</span>
                        <h4 class="text-base font-extrabold text-[#1e293b]">Pengoperasian Secara Manual</h4>
                    </div>
                    <p class="text-xs text-[#64748b] bg-[#f8fafc] px-3 py-2 rounded-lg inline-block w-fit font-medium">
                        Mode manual digunakan apabila pengguna ingin mengoperasikan mesin secara langsung melalui panel kontrol.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                        <!-- Step 1 -->
                        <div class="bg-[#f8fafc] border border-[#e2e8f0] p-4 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">1</span>
                            <div>
                                <h5 class="font-bold text-[#1e293b] mb-1">Cek Daya & Energi</h5>
                                <p class="text-[#64748b] leading-normal text-[11px]">Pastikan sumber listrik, panel surya, dan aki dalam kondisi aktif.</p>
                            </div>
                        </div>
                        <!-- Step 2 -->
                        <div class="bg-[#f8fafc] border border-[#e2e8f0] p-4 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">2</span>
                            <div>
                                <h5 class="font-bold text-[#1e293b] mb-1">Masukkan Bahan</h5>
                                <p class="text-[#64748b] leading-normal text-[11px]">Masukkan campuran bahan kompos ke dalam drum, kemudian tutup drum hingga rapat.</p>
                            </div>
                        </div>
                        <!-- Step 3 -->
                        <div class="bg-[#f8fafc] border border-[#e2e8f0] p-4 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">3</span>
                            <div>
                                <h5 class="font-bold text-[#1e293b] mb-1">Atur Selector</h5>
                                <p class="text-[#64748b] leading-normal text-[11px]">Posisikan tuas selector pada posisi bawah <strong>(Manual)</strong>.</p>
                            </div>
                        </div>
                        <!-- Step 4 -->
                        <div class="bg-[#f8fafc] border border-[#e2e8f0] p-4 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">4</span>
                            <div>
                                <h5 class="font-bold text-[#1e293b] mb-1">Motor & Pengadukan</h5>
                                <p class="text-[#64748b] leading-normal text-[11px]">Motor akan menyala dan pengaduk mulai berputar untuk mencampur bahan kompos.</p>
                            </div>
                        </div>
                        <!-- Step 5 -->
                        <div class="bg-[#f8fafc] border border-[#e2e8f0] p-4 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">5</span>
                            <div>
                                <h5 class="font-bold text-[#1e293b] mb-1">Durasi Pengadukan</h5>
                                <p class="text-[#64748b] leading-normal text-[11px]">Biarkan pengadukan berlangsung selama 10-15 menit.</p>
                            </div>
                        </div>
                        <!-- Step 6 -->
                        <div class="bg-[#f8fafc] border border-[#e2e8f0] p-4 rounded-2xl flex gap-3 hover:border-[#1e5c3f] hover:shadow-sm transition-all duration-200">
                            <span class="w-6 h-6 rounded-full bg-[#1e5c3f]/10 text-[#1e5c3f] font-bold flex items-center justify-center shrink-0 text-xs">6</span>
                            <div>
                                <h5 class="font-bold text-[#1e293b] mb-1">Matikan Mesin</h5>
                                <p class="text-[#64748b] leading-normal text-[11px]">Setelah selesai, kembalikan tuas ke posisi tengah <strong>(OFF)</strong> untuk menghentikan putaran motor.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section B: Pengoperasian Menggunakan IoT -->
                <div class="flex flex-col gap-4 mt-4">
                    <div class="flex items-center gap-2 border-b border-[#f1f5f9] pb-2">
                        <span class="w-7 h-7 rounded-lg bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-sm shadow-sm">B</span>
                        <h4 class="text-base font-extrabold text-[#1e293b]">Pengoperasian Menggunakan IoT</h4>
                    </div>
                    <p class="text-xs text-[#64748b] bg-[#f8fafc] px-3 py-2 rounded-lg inline-block w-fit font-medium">
                        Mode IoT memungkinkan mesin komposter dikendalikan melalui smartphone menggunakan aplikasi Bardi Smart Home.
                    </p>

                    <!-- Video Tutorial Youtube -->
                    <div class="mt-2 flex flex-col gap-3">
                        <div class="flex items-center gap-2 text-xs font-bold text-[#1e5c3f] bg-[#eaf4ee] px-3.5 py-2 rounded-xl w-fit">
                            <svg class="w-4 h-4 text-red-600 fill-current" viewBox="0 0 24 24">
                                <path d="M23.498 6.163a3.003 3.003 0 0 0-2.11-2.108C19.524 3.545 12 3.545 12 3.545s-7.525 0-9.388.51a3.002 3.002 0 0 0-2.11 2.108C0 8.029 0 12 0 12s0 3.972.502 5.837a3.003 3.003 0 0 0 2.11 2.108c1.863.51 9.388.51 9.388.51s7.524 0 9.388-.51a3.002 3.002 0 0 0 2.11-2.108c.502-1.865.502-5.837.502-5.837s0-3.971-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                            <span>Video Panduan Pengaturan IoT</span>
                        </div>
                        <div class="aspect-video w-full rounded-2xl overflow-hidden shadow-sm border border-[#e2e8f0]">
                            <iframe 
                                class="w-full h-full" 
                                src="https://www.youtube.com/embed/gy3VJYLLdNM" 
                                title="Video Tutorial Pengoperasian IoT Mesin Komposter" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>

                    <!-- Steps for IoT (1 to 5) -->
                    <div class="flex flex-col gap-4 mt-2">
                        
                        <!-- 1. Menghubungkan Smart Breaker ke Aplikasi -->
                        <div class="bg-[#f4faf7]/60 border border-[#d1e7dd] rounded-2xl p-5">
                            <div class="flex items-center gap-3.5 mb-3">
                                <span class="w-7 h-7 rounded-full bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-sm">1</span>
                                <h5 class="font-bold text-sm text-[#1e5c3f]">Menghubungkan Smart Breaker ke Aplikasi</h5>
                            </div>
                            <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                                <li>Unduh aplikasi <strong class="text-[#1e293b]">Bardi Smart Home</strong> melalui Google Play Store atau App Store.</li>
                                <li>Lakukan registrasi atau login ke akun Bardi Smart Home.</li>
                                <li>Pastikan smartphone terhubung ke jaringan Wi-Fi 2,4 GHz.</li>
                                <li>Nyalakan Bardi Smart Home Breaker, kemudian tekan dan tahan tombol Reset sekitar 5 detik hingga lampu indikator berkedip (mode pairing).</li>
                                <li>Buka aplikasi, lalu pilih <strong class="text-[#1e293b]">Add Device (+)</strong>.</li>
                                <li>Pilih perangkat <strong class="text-[#1e293b]">Smart Breaker</strong>.</li>
                                <li>Masukkan nama dan kata sandi Wi-Fi, kemudian tunggu hingga proses pairing selesai.</li>
                                <li>Setelah berhasil terhubung, beri nama perangkat, misalnya <strong class="text-[#1e293b]">Komposter Otomatis</strong>.</li>
                            </ul>
                        </div>

                        <!-- 2. Mengoperasikan Alat -->
                        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-3.5 mb-3">
                                <span class="w-7 h-7 rounded-full bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-sm">2</span>
                                <h5 class="font-bold text-sm text-[#1e293b]">Mengoperasikan Alat</h5>
                            </div>
                            <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                                <li>Posisikan tuas selector pada posisi atas <strong>(IoT)</strong>.</li>
                                <li>Buka aplikasi Bardi Smart Home.</li>
                                <li>Pilih perangkat <strong class="text-[#1e293b]">Smart Breaker</strong>.</li>
                                <li>Tekan tombol <span class="bg-[#d1e7dd] text-[#0f5132] font-semibold px-2 py-0.5 rounded text-[10px]">ON</span> untuk menyalakan motor pengaduk.</li>
                                <li>Tekan tombol <span class="bg-[#f8d7da] text-[#842029] font-semibold px-2 py-0.5 rounded text-[10px]">OFF</span> untuk menghentikan motor setelah proses pengadukan selesai.</li>
                            </ul>
                        </div>

                        <!-- 3. Menggunakan Fitur Timer -->
                        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-3.5 mb-3">
                                <span class="w-7 h-7 rounded-full bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-sm">3</span>
                                <h5 class="font-bold text-sm text-[#1e293b]">Menggunakan Fitur Timer</h5>
                            </div>
                            <p class="text-[#64748b] text-[10px] mb-3">Fitur Timer (Countdown) digunakan untuk menyalakan atau mematikan motor setelah jangka waktu tertentu.</p>
                            <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                                <li>Pilih perangkat <strong class="text-[#1e293b]">Smart Breaker</strong>.</li>
                                <li>Masuk ke menu <strong class="text-[#1e293b]">Timer</strong>.</li>
                                <li>Pilih menu <strong class="text-[#1e293b]">Countdown</strong>.</li>
                                <li>Tentukan durasi waktu yang diinginkan, misalnya <strong class="text-[#1e293b]">15 menit</strong>.</li>
                                <li>Tekan <strong class="text-[#1e293b]">Start</strong>.</li>
                                <li>Motor akan bekerja selama waktu yang telah ditentukan, kemudian berhenti secara otomatis ketika hitungan waktu selesai.</li>
                            </ul>
                        </div>

                        <!-- 4. Menggunakan Fitur Schedule -->
                        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-3.5 mb-3">
                                <span class="w-7 h-7 rounded-full bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-sm">4</span>
                                <h5 class="font-bold text-sm text-[#1e293b]">Menggunakan Fitur Schedule</h5>
                            </div>
                            <p class="text-[#64748b] text-[10px] mb-3">Fitur Schedule digunakan untuk membuat jadwal pengadukan otomatis pada hari dan jam tertentu.</p>
                            <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                                <li>Pilih menu <strong class="text-[#1e293b]">Schedule</strong>.</li>
                                <li>Tekan <strong class="text-[#1e293b]">Add Schedule</strong>.</li>
                                <li>Tentukan waktu <span class="bg-[#d1e7dd] text-[#0f5132] font-semibold px-2 py-0.5 rounded text-[10px]">ON</span> dan waktu <span class="bg-[#f8d7da] text-[#842029] font-semibold px-2 py-0.5 rounded text-[10px]">OFF</span>.</li>
                                <li>Pilih hari pelaksanaan, misalnya <strong class="text-[#1e293b]">Senin, Rabu, dan Jumat</strong>.</li>
                                <li>Aktifkan opsi <strong class="text-[#1e293b]">Repeat</strong> agar jadwal berjalan setiap minggu.</li>
                                <li>Tekan <strong class="text-[#1e293b]">Save</strong>.</li>
                            </ul>
                            
                            <div class="mt-4 bg-[#f8fafc] border border-[#e2e8f0] p-4 rounded-xl">
                                <span class="text-[10px] font-bold text-[#1e5c3f] uppercase bg-[#eaf4ee] px-2 py-0.5 rounded tracking-wide">Contoh pengaturan:</span>
                                <div class="grid grid-cols-3 gap-2 mt-2.5 text-[10.5px]">
                                    <div class="bg-white border border-[#e2e8f0] p-2.5 rounded-lg text-center font-sans">
                                        <p class="font-bold text-[#1e293b]">Senin</p>
                                        <p class="text-[#64748b] mt-0.5 font-medium">ON 08.00 – OFF 08.15</p>
                                    </div>
                                    <div class="bg-white border border-[#e2e8f0] p-2.5 rounded-lg text-center font-sans">
                                        <p class="font-bold text-[#1e293b]">Rabu</p>
                                        <p class="text-[#64748b] mt-0.5 font-medium">ON 08.00 – OFF 08.15</p>
                                    </div>
                                    <div class="bg-white border border-[#e2e8f0] p-2.5 rounded-lg text-center font-sans">
                                        <p class="font-bold text-[#1e293b]">Jumat</p>
                                        <p class="text-[#64748b] mt-0.5 font-medium">ON 08.00 – OFF 08.15</p>
                                    </div>
                                </div>
                                <p class="text-[10px] text-[#64748b] mt-3 italic font-medium">Dengan fitur ini, motor akan menyala dan berhenti secara otomatis sesuai jadwal yang telah dibuat.</p>
                            </div>
                        </div>

                        <!-- 5. Menggunakan Fitur Circulate -->
                        <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-3.5 mb-3">
                                <span class="w-7 h-7 rounded-full bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-sm">5</span>
                                <h5 class="font-bold text-sm text-[#1e293b]">Menggunakan Fitur Circulate</h5>
                            </div>
                            <p class="text-[#64748b] text-[10px] mb-3">Fitur Circulate digunakan untuk membuat siklus pengoperasian yang berulang secara otomatis dalam interval waktu tertentu tanpa perlu membuat banyak jadwal terpisah.</p>
                            <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                                <li>Pilih menu <strong class="text-[#1e293b]">Circulate</strong> pada aplikasi.</li>
                                <li>Tentukan waktu <strong class="text-[#1e293b]">ON</strong> (lama motor bekerja), misalnya <strong class="text-[#1e293b]">15 menit</strong>.</li>
                                <li>Tentukan waktu <strong class="text-[#1e293b]">OFF</strong> (lama motor berhenti), misalnya <strong class="text-[#1e293b]">2 hari</strong>.</li>
                                <li>Tentukan waktu mulai siklus (<strong class="text-[#1e293b]">Start Time</strong>) dan waktu berakhir (<strong class="text-[#1e293b]">End Time</strong>) jika diperlukan.</li>
                                <li>Simpan pengaturan (<strong class="text-[#1e293b]">Save</strong>).</li>
                            </ul>
                            
                            <div class="mt-4 bg-[#f8fafc] border border-[#e2e8f0] p-4 rounded-xl text-[11px] text-[#64748b] leading-relaxed font-sans">
                                <p class="font-medium">Setelah diaktifkan, Smart Breaker akan menjalankan siklus tersebut secara otomatis. Sebagai contoh, motor akan menyala selama 15 menit, kemudian berhenti selama 2 hari, lalu menyala kembali selama 15 menit sesuai pola yang telah ditetapkan.</p>
                                <p class="mt-2 font-semibold text-[#1e5c3f]">Fitur ini sangat sesuai untuk proses pengomposan yang memerlukan pengadukan berkala tanpa harus mengatur jadwal satu per satu.</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- TAB CONTENT: TUTORIAL PEMELIHARAAN MESIN KOMPOSTER OTOMATIS BERBASIS IOT -->
    <div x-show="eduTab === 'perawatan'" x-transition:enter="transition ease-out duration-200" class="flex flex-col gap-6" style="display: none;">
        <!-- Maintenance Container -->
        <div class="bg-white border border-[#e2e8f0] rounded-3xl p-8 shadow-sm flex flex-col gap-6">
            <div class="flex items-center gap-2">
                <span class="bg-[#d1e7dd] text-[#0f5132] text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-md tracking-wider">Pemeliharaan Rutin</span>
            </div>
            
            <h3 class="text-2xl font-extrabold text-[#1e293b] leading-tight">Tutorial Pemeliharaan Mesin Komposter Otomatis Berbasis IoT</h3>
            
            <div class="text-xs text-[#334155] leading-relaxed flex flex-col gap-6 font-sans">
                <!-- Introduction -->
                <div class="bg-gradient-to-r from-[#f4faf7] to-[#eaf7f2] p-5 rounded-2xl border-l-4 border-[#1e5c3f]">
                    <p class="font-semibold text-sm text-[#1e5c3f] italic">
                        "Pemeliharaan dilakukan secara rutin untuk menjaga kinerja mesin, memperpanjang umur pakai komponen, serta memastikan proses pengomposan berlangsung secara optimal."
                    </p>
                </div>

                <!-- Grid for A & B (Sebelum & Setelah Penggunaan) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- A. Pemeliharaan Sebelum Penggunaan -->
                    <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                        <div class="flex items-center gap-2.5 mb-3 border-b border-[#f1f5f9] pb-2">
                            <span class="w-6 h-6 rounded bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shadow-sm">A</span>
                            <h4 class="font-bold text-sm text-[#1e293b]">Sebelum Penggunaan</h4>
                        </div>
                        <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                            <li>Pastikan rangka, drum komposter, dan seluruh baut serta mur terpasang dengan kuat.</li>
                            <li>Periksa kondisi rantai, sprocket, poros, dan bearing, serta pastikan seluruh komponen dapat berputar dengan lancar.</li>
                            <li>Pastikan drum dalam keadaan bersih dan tidak terdapat sisa kompos dari penggunaan sebelumnya.</li>
                            <li>Periksa kondisi panel surya dan pastikan permukaannya bersih sehingga dapat menyerap sinar matahari secara optimal.</li>
                            <li>Pastikan aki, inverter, dan seluruh instalasi kelistrikan dalam kondisi baik.</li>
                            <li>Periksa fungsi tuas selector <strong class="text-[#1e293b]">(Manual – OFF – IoT)</strong> serta pastikan Bardi Smart Home Breaker berfungsi dengan baik.</li>
                        </ul>
                    </div>

                    <!-- B. Pemeliharaan Setelah Penggunaan -->
                    <div class="bg-white border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                        <div class="flex items-center gap-2.5 mb-3 border-b border-[#f1f5f9] pb-2">
                            <span class="w-6 h-6 rounded bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shadow-sm">B</span>
                            <h4 class="font-bold text-sm text-[#1e293b]">Setelah Penggunaan</h4>
                        </div>
                        <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                            <li>Matikan mesin dan kembalikan tuas selector ke posisi <strong class="text-[#1e293b]">OFF</strong>.</li>
                            <li>Bersihkan bagian dalam drum dari sisa bahan kompos yang masih menempel.</li>
                            <li>Bersihkan pengaduk agar tidak terjadi penumpukan bahan organik yang dapat menghambat putaran.</li>
                            <li>Bersihkan area sekitar motor dan panel kontrol dari debu maupun kotoran.</li>
                            <li>Pastikan seluruh penutup drum kembali tertutup rapat sebelum alat disimpan.</li>
                        </ul>
                    </div>
                </div>

                <!-- Grid for C, D, E (Mingguan, Bulanan, IoT) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- C. Pemeliharaan Mingguan -->
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                        <div class="flex items-center gap-2.5 mb-3 border-b border-[#e2e8f0] pb-2">
                            <span class="w-6 h-6 rounded bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shadow-sm">C</span>
                            <h4 class="font-bold text-sm text-[#1e293b]">Mingguan</h4>
                        </div>
                        <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                            <li>Bersihkan panel surya menggunakan kain halus agar penyerapan energi matahari tetap maksimal.</li>
                            <li>Berikan pelumas pada rantai transmisi apabila mulai kering atau menimbulkan suara gesekan.</li>
                            <li>Periksa kekencangan rantai dan lakukan penyetelan apabila terlalu kendur.</li>
                            <li>Periksa kondisi bearing dan poros untuk memastikan putaran tetap stabil.</li>
                            <li>Uji fungsi mode <strong class="text-[#1e293b]">Manual</strong> dan <strong class="text-[#1e293b]">IoT</strong> guna memastikan seluruh sistem bekerja dengan baik.</li>
                        </ul>
                    </div>

                    <!-- D. Pemeliharaan Bulanan -->
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                        <div class="flex items-center gap-2.5 mb-3 border-b border-[#e2e8f0] pb-2">
                            <span class="w-6 h-6 rounded bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shadow-sm">D</span>
                            <h4 class="font-bold text-sm text-[#1e293b]">Bulanan</h4>
                        </div>
                        <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                            <li>Periksa kondisi aki, termasuk tegangan dan kebersihan terminal baterai.</li>
                            <li>Periksa seluruh kabel listrik, konektor, dan panel kontrol untuk memastikan tidak terdapat kabel yang longgar atau rusak.</li>
                            <li>Periksa kekencangan baut pada rangka, dudukan motor, dan drum komposter.</li>
                            <li>Bersihkan panel kontrol dan Bardi Smart Home Breaker dari debu.</li>
                            <li>Periksa kondisi roda agar alat tetap mudah dipindahkan.</li>
                        </ul>
                    </div>

                    <!-- E. Pemeriksaan Sistem IoT -->
                    <div class="bg-[#f4faf7]/60 border border-[#d1e7dd] rounded-2xl p-5 hover:border-[#1e5c3f] transition-all">
                        <div class="flex items-center gap-2.5 mb-3 border-b border-[#d1e7dd] pb-2">
                            <span class="w-6 h-6 rounded bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-xs shadow-sm">E</span>
                            <h4 class="font-bold text-sm text-[#1e5c3f]">Pemeriksaan Sistem IoT</h4>
                        </div>
                        <ul class="space-y-2 text-[#475569] text-[11px] list-disc list-inside pl-1">
                            <li>Pastikan Bardi Smart Home Breaker terhubung ke jaringan Wi-Fi.</li>
                            <li>Buka aplikasi Bardi Smart Home dan pastikan status perangkat menunjukkan <strong class="text-[#1e5c3f]">Online</strong>.</li>
                            <li>Uji fungsi ON/OFF, Timer, Schedule, dan Circulate melalui aplikasi.</li>
                            <li>Pastikan jadwal pengoperasian yang telah dibuat masih aktif dan berjalan sesuai pengaturan.</li>
                        </ul>
                    </div>
                </div>

                <!-- F. Penanganan Gangguan (Troubleshooting) -->
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-2 border-b border-[#f1f5f9] pb-2">
                        <span class="w-7 h-7 rounded-lg bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-sm shadow-sm">F</span>
                        <h4 class="text-base font-extrabold text-[#1e293b]">Penanganan Gangguan (Troubleshooting)</h4>
                    </div>
                    
                    <div class="flex flex-col gap-3">
                        <!-- Issue 1 -->
                        <div class="bg-white border border-[#e2e8f0] p-4 rounded-xl flex flex-col gap-2 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-2">
                                <span class="bg-[#f8d7da] text-[#842029] text-[9px] font-extrabold uppercase px-2 py-0.5 rounded">Gejala</span>
                                <span class="text-xs font-bold text-[#1e293b]">Motor tidak berputar</span>
                            </div>
                            <div class="flex items-start gap-2 text-[11px] text-[#475569] pl-1">
                                <span class="text-[#1e5c3f] font-bold">Solusi:</span>
                                <p>Periksa sumber listrik, posisi tuas selector, sambungan kabel, serta pastikan Bardi Smart Home Breaker dalam kondisi aktif.</p>
                            </div>
                        </div>

                        <!-- Issue 2 -->
                        <div class="bg-white border border-[#e2e8f0] p-4 rounded-xl flex flex-col gap-2 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-2">
                                <span class="bg-[#f8d7da] text-[#842029] text-[9px] font-extrabold uppercase px-2 py-0.5 rounded">Gejala</span>
                                <span class="text-xs font-bold text-[#1e293b]">Drum sulit berputar</span>
                            </div>
                            <div class="flex items-start gap-2 text-[11px] text-[#475569] pl-1">
                                <span class="text-[#1e5c3f] font-bold">Solusi:</span>
                                <p>Periksa kondisi rantai, sprocket, poros, dan bearing. Pastikan tidak terdapat komponen yang macet, kendur, atau mengalami kerusakan.</p>
                            </div>
                        </div>

                        <!-- Issue 3 -->
                        <div class="bg-white border border-[#e2e8f0] p-4 rounded-xl flex flex-col gap-2 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-2">
                                <span class="bg-[#f8d7da] text-[#842029] text-[9px] font-extrabold uppercase px-2 py-0.5 rounded">Gejala</span>
                                <span class="text-xs font-bold text-[#1e293b]">Pengaduk tidak bekerja dengan baik</span>
                            </div>
                            <div class="flex items-start gap-2 text-[11px] text-[#475569] pl-1">
                                <span class="text-[#1e5c3f] font-bold">Solusi:</span>
                                <p>Bersihkan pengaduk dari sisa kompos yang menempel dan pastikan sambungan pengaduk dengan poros tidak longgar.</p>
                            </div>
                        </div>

                        <!-- Issue 4 -->
                        <div class="bg-white border border-[#e2e8f0] p-4 rounded-xl flex flex-col gap-2 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-2">
                                <span class="bg-[#f8d7da] text-[#842029] text-[9px] font-extrabold uppercase px-2 py-0.5 rounded">Gejala</span>
                                <span class="text-xs font-bold text-[#1e293b]">Panel surya tidak mengisi aki</span>
                            </div>
                            <div class="flex items-start gap-2 text-[11px] text-[#475569] pl-1">
                                <span class="text-[#1e5c3f] font-bold">Solusi:</span>
                                <p>Bersihkan permukaan panel surya dan periksa sambungan kabel menuju solar charge controller maupun aki.</p>
                            </div>
                        </div>

                        <!-- Issue 5 -->
                        <div class="bg-white border border-[#e2e8f0] p-4 rounded-xl flex flex-col gap-2 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-2">
                                <span class="bg-[#f8d7da] text-[#842029] text-[9px] font-extrabold uppercase px-2 py-0.5 rounded">Gejala</span>
                                <span class="text-xs font-bold text-[#1e293b]">Bardi Smart Home Breaker tidak dapat dikendalikan melalui aplikasi</span>
                            </div>
                            <div class="flex items-start gap-2 text-[11px] text-[#475569] pl-1">
                                <span class="text-[#1e5c3f] font-bold">Solusi:</span>
                                <p>Pastikan perangkat memperoleh suplai listrik, terhubung ke jaringan Wi-Fi, dan berstatus Online pada aplikasi. Apabila masih mengalami kendala, lakukan proses penyambungan (pairing) ulang.</p>
                            </div>
                        </div>

                        <!-- Issue 6 -->
                        <div class="bg-white border border-[#e2e8f0] p-4 rounded-xl flex flex-col gap-2 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-2">
                                <span class="bg-[#f8d7da] text-[#842029] text-[9px] font-extrabold uppercase px-2.5 py-0.5 rounded">Gejala</span>
                                <span class="text-xs font-bold text-[#1e293b]">Aplikasi tidak dapat mengakses perangkat</span>
                            </div>
                            <div class="flex items-start gap-2 text-[11px] text-[#475569] pl-1">
                                <span class="text-[#1e5c3f] font-bold">Solusi:</span>
                                <p>Pastikan smartphone terhubung ke internet dan menggunakan akun Bardi Smart Home yang sama dengan akun saat perangkat pertama kali didaftarkan.</p>
                            </div>
                        </div>

                        <!-- Issue 7 -->
                        <div class="bg-white border border-[#e2e8f0] p-4 rounded-xl flex flex-col gap-2 hover:border-[#1e5c3f] transition-all">
                            <div class="flex items-center gap-2">
                                <span class="bg-[#f8d7da] text-[#842029] text-[9px] font-extrabold uppercase px-2 py-0.5 rounded">Gejala</span>
                                <span class="text-xs font-bold text-[#1e293b]">Alat mengeluarkan suara yang tidak normal</span>
                            </div>
                            <div class="flex items-start gap-2 text-[11px] text-[#475569] pl-1">
                                <span class="text-[#1e5c3f] font-bold">Solusi:</span>
                                <p>Segera hentikan pengoperasian mesin, kemudian periksa kondisi rantai, sprocket, bearing, serta baut pengikat. Lakukan pelumasan atau pengencangan sebelum alat digunakan kembali.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- G. Penyimpanan Alat -->
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-2 border-b border-[#f1f5f9] pb-2">
                        <span class="w-7 h-7 rounded-lg bg-[#1e5c3f] text-white font-bold flex items-center justify-center text-sm shadow-sm">G</span>
                        <h4 class="text-base font-extrabold text-[#1e293b]">Penyimpanan Alat Jangka Panjang</h4>
                    </div>
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] p-5 rounded-2xl">
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-[#475569] text-[11px] list-disc list-inside">
                            <li>Bersihkan seluruh bagian drum dan pengaduk hingga tidak terdapat sisa kompos.</li>
                            <li>Matikan sumber listrik dan posisikan tuas selector pada posisi OFF.</li>
                            <li>Simpan alat di tempat yang kering, bersih, dan terlindung dari hujan maupun sinar matahari langsung.</li>
                            <li>Bersihkan panel surya sebelum penyimpanan agar tetap dalam kondisi baik.</li>
                            <li>Lakukan pengisian ulang aki secara berkala untuk menjaga kapasitas penyimpanan energi.</li>
                            <li>Tutup panel kontrol agar komponen elektronik terlindungi dari debu dan kelembapan.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
