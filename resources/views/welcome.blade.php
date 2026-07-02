<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Smart Compost Village</title>

        <!-- Fonts (Instrument Sans) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

        <!-- Tailwind CSS & Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- SweetAlert2 CDN (harus dimuat sebelum Alpine.js) -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Alpine.js CDN for clean frontend state management -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <script>
            function confirmLogout(event) {
                if (event) event.preventDefault();
                if (typeof Swal === 'undefined') {
                    document.getElementById('logout-form').submit();
                    return;
                }
                Swal.fire({
                    title: 'Keluar dari Akun?',
                    text: 'Apakah Anda yakin ingin keluar dari sistem?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    buttonsStyling: false,
                    customClass: {
                        popup: 'rounded-[24px] p-8 shadow-2xl bg-white border border-slate-100',
                        title: 'text-2xl font-bold text-slate-800 tracking-tight mt-4',
                        htmlContainer: 'text-sm text-slate-500 font-medium leading-relaxed mt-2',
                        confirmButton: 'bg-[#ef4444] hover:bg-red-700 text-white font-semibold text-xs tracking-wide uppercase px-6 py-3 rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 cursor-pointer mt-4 mr-3 min-w-[100px]',
                        cancelButton: 'bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-xs tracking-wide uppercase px-6 py-3 rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2 cursor-pointer mt-4 min-w-[100px]'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    }
                });
            }
        </script>

        <style>
            body {
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            }
            /* Custom styling for horizontal scrollbars and custom controls */
            .hide-scrollbar::-webkit-scrollbar {
                display: none;
            }
            .hide-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
            /* Custom Log Out Button colors to bypass Tailwind purge */
            .btn-logout {
                background-color: #fef2f2 !important;
                color: #dc2626 !important;
                border: 1px solid #fee2e2 !important;
            }
            .btn-logout:hover {
                background-color: #fee2e2 !important;
                color: #b91c1c !important;
                border-color: #fca5a5 !important;
            }

        </style>
    </head>
    <body class="bg-[#fafbfc] text-[#2D3748] md:h-screen md:overflow-hidden flex body-mobile" 
          x-init="$nextTick(() => { @if($errors->any()) showToast({{ json_encode($errors->first()) }}, 'error') @elseif(session('success')) showToast({{ json_encode(session('success')) }}, 'success') @elseif(session('error')) showToast({{ json_encode(session('error')) }}, 'error') @endif })"
          x-data="{
              currentRole: 'warga',
              activeTab: {{ json_encode(in_array(request()->query('tab'), ['dashboard', 'add_deposit', 'logbook', 'education']) ? request()->query('tab') : 'dashboard') }},
              mobileMenuOpen: false,
              selectedDateFilter: '',
              profileModalOpen: false,
              profileForm: {
                  name: {{ json_encode(Auth::user()->nama_lengkap) }},
                  email: {{ json_encode(Auth::user()->email) }},
                  phone: '',
                  rw: {{ json_encode(Auth::user()->wilayah_rw ?? "-") }},
                  role: {{ json_encode(Auth::user()->peran === "owner" ? "Owner" : (Auth::user()->peran === "admin" ? "Administrator" : "Warga")) }}
              },
              saveProfile() {
                  this.profileModalOpen = false;
                  this.showToast('Profil Anda Berhasil Diperbarui!');
              },
              
              // Add Deposit Form state
              depositForm: {
                  rwName: {{ json_encode(Auth::user()->nama_lengkap . ' (' . (Auth::user()->wilayah_rw ?? '-') . ')') }},
                  inputDate: new Date().toISOString().split('T')[0],
                  weight: '',
                  category: ''
              },
              
              // Simulated database logs
              logs: {{ json_encode($formattedLogs) }},
              logbookPage: 1,
              logbookPerPage: 5,
              get logbookTotalPages() {
                  return Math.ceil(this.filteredLogs.length / this.logbookPerPage) || 1;
              },
              get paginatedLogs() {
                  const page = Math.min(this.logbookPage, this.logbookTotalPages);
                  return this.filteredLogs.slice((page - 1) * this.logbookPerPage, page * this.logbookPerPage);
              },
              
              // Helper to show a notification alert
              showToast(msg, type = 'success') {
                  if (!msg) return;
                  if (typeof Swal === 'undefined') {
                      // SweetAlert2 belum siap, coba lagi setelah 300ms
                      setTimeout(() => this.showToast(msg, type), 300);
                      return;
                  }
                  const message = String(msg);
                  const isError = type === 'error' || 
                                  message.toLowerCase().includes('gagal') || 
                                  message.toLowerCase().includes('belum') || 
                                  message.toLowerCase().includes('lengkap') || 
                                  message.toLowerCase().includes('error') || 
                                  message.toLowerCase().includes('pilih') ||
                                  message.toLowerCase().includes('salah') ||
                                  message.toLowerCase().includes('tidak');
                  
                  // Determine Title based on message content and page location
                  let title = isError ? 'Gagal' : 'Berhasil';
                  const path = window.location.pathname;
                  
                  if (isError) {
                      if (path.includes('login') || message.toLowerCase().includes('login') || message.toLowerCase().includes('password') || message.toLowerCase().includes('email')) {
                          title = 'Login Gagal';
                      } else if (path.includes('register') || message.toLowerCase().includes('daftar') || message.toLowerCase().includes('registrasi')) {
                          title = 'Registrasi Gagal';
                      } else if (message.toLowerCase().includes('lengkap') || message.toLowerCase().includes('kolom')) {
                          title = 'Formulir Belum Lengkap';
                      }
                  } else {
                      if (message.toLowerCase().includes('keluar') || message.toLowerCase().includes('logout')) {
                          title = 'Logout Berhasil';
                      } else if (path.includes('login')) {
                          title = 'Login Berhasil';
                      } else if (path.includes('register')) {
                          title = 'Registrasi Berhasil';
                      }
                  }

                  Swal.fire({
                      icon: isError ? 'error' : 'success',
                      title: title,
                      text: message,
                      confirmButtonText: 'OK',
                      buttonsStyling: false,
                      customClass: {
                          popup: 'rounded-[24px] p-8 shadow-2xl bg-white border border-slate-100',
                          title: 'text-2xl font-bold text-slate-800 tracking-tight mt-4',
                          htmlContainer: 'text-sm text-slate-500 font-medium leading-relaxed mt-2',
                          confirmButton: 'bg-[#2563eb] hover:bg-blue-700 text-white font-semibold text-xs tracking-wide uppercase px-6 py-3 rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer mt-4 min-w-[80px]'
                      }
                  });
              },
              
              submitDeposit() {
                  if (!this.depositForm.weight || !this.depositForm.category) {
                      this.showToast('Silakan lengkapi semua kolom form!');
                      return;
                  }
                  
                  const year = new Date().getFullYear();
                  const randId = Math.floor(100 + Math.random() * 900);
                  const newId = `LOG-${year}-${randId}`;
                  
                  const inputDateObj = new Date(this.depositForm.inputDate);
                  const harvestDateObj = new Date(inputDateObj);
                  harvestDateObj.setDate(harvestDateObj.getDate() + 30);
                  
                  const options = { day: '2-digit', month: 'short', year: 'numeric' };
                  const formattedHarvest = harvestDateObj.toLocaleDateString('id-ID', options);
                  const formattedInput = inputDateObj.toLocaleDateString('id-ID', options);
                  
                  const newLog = {
                      id: newId,
                      name: {{ json_encode(Auth::user()->nama_lengkap) }},
                      rw: {{ json_encode(Auth::user()->wilayah_rw ?? "RW 00") }},
                      weight: parseFloat(this.depositForm.weight),
                      category: this.depositForm.category,
                      date: formattedInput,
                      rawDate: this.depositForm.inputDate,
                      harvestDate: formattedHarvest,
                      syncStatus: 'pending'
                  };
                  
                  this.logs.unshift(newLog);
                  this.showToast('Data Setoran Sampah Organik Berhasil Disimpan!');
                  
                  this.depositForm.weight = '';
                  this.depositForm.category = '';
                  this.activeTab = 'logbook';
              },
              
              get filteredLogs() {
                  return this.logs.filter(log => {
                      const matchesDate = this.selectedDateFilter === '' || log.rawDate === this.selectedDateFilter;
                      return matchesDate;
                  });
              },
              
              get daysToHarvest() {
                  const userLogs = this.logs;
                  if (userLogs.length === 0) return '-';
                  
                  const today = new Date();
                  today.setHours(0,0,0,0);
                  
                  let minDays = Infinity;
                  
                  userLogs.forEach(log => {
                      if (!log.rawDate) return;
                      const harvestDate = new Date(log.rawDate);
                      harvestDate.setDate(harvestDate.getDate() + 30);
                      harvestDate.setHours(0,0,0,0);
                      
                      const diffTime = harvestDate.getTime() - today.getTime();
                      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                      
                      if (diffDays >= 0 && diffDays < minDays) {
                          minDays = diffDays;
                      }
                  });
                  
                  return minDays === Infinity ? '-' : minDays;
              },
              
              resetFilters() {
                  this.selectedDateFilter = '';
                  this.logbookPage = 1;
                  this.showToast('Filter pencarian direset!');
              },
              
              get previewHarvestDate() {
                  if (!this.depositForm.inputDate) return '-';
                  const date = new Date(this.depositForm.inputDate);
                  date.setDate(date.getDate() + 30);
                  const options = { day: '2-digit', month: 'long', year: 'numeric' };
                  return date.toLocaleDateString('id-ID', options);
              },
 
              get headerTitle() {
                  switch (this.activeTab) {
                      case 'dashboard': return 'Dashboard Warga';
                      case 'add_deposit': return 'Setor Sampah';
                      case 'logbook': return 'Logbook Setoran';
                      case 'education': return 'Pusat Pembelajaran';
                      default: return 'Smart Compost Village';
                  }
              }
          }">

        <!-- Render Sidebar Component -->
        <x-sidebar-user />

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col md:h-screen overflow-y-auto overflow-x-hidden">
            <!-- Header Section -->
            <header class="bg-white border-b border-[#e2e8f0] px-4 md:px-6 py-4 flex items-center justify-between sticky top-0 z-10">
                <!-- Left: Title or Mobile Toggle -->
                <div class="flex items-center gap-3">
                    <button @click="mobileMenuOpen = true" class="md:hidden text-[#495057] hover:text-black">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-lg font-bold text-[#1e293b]" x-text="headerTitle">Dashboard Warga</h1>
                </div>

                <!-- Right: Profile -->
                <div class="flex items-center gap-6">

                    <!-- Logout Form (hidden) -->
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                        @csrf
                    </form>

                    <!-- Profile Wrapper -->
                    <div @click="profileModalOpen = true" class="flex items-center gap-3 cursor-pointer hover:opacity-80 transition-all">
                        <div class="text-right hidden sm:block">
                            <h4 class="text-xs font-bold text-[#1e293b]" x-text="profileForm.name"></h4>
                            <p class="text-[10px] text-[#64748b] font-medium uppercase tracking-wider" x-text="currentRole === 'warga' ? 'Warga ' + profileForm.rw : 'Administrator'"></p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#1e5c3f] text-white font-extrabold text-xs flex items-center justify-center border border-[#1e5c3f] shadow-sm shrink-0"
                             x-text="profileForm.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase()">
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Scrollable Content -->
            <main class="flex-1 p-4 md:p-6 lg:p-8 bg-[#fafbfc] overflow-y-auto main-content-wrapper">

                <!-- Render Modular Views -->
                @include('user.dashboard')

                @include('user.add-deposit')

                @include('user.logbook')

                @include('user.education')

                <!-- Footer rights row -->
                <footer class="mt-12 pt-6 border-t border-[#e2e8f0] flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] font-bold text-[#94a3b8]">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-md bg-[#1e5c3f] text-white flex items-center justify-center font-black">V</span>
                        <span>Smart Compost Village © 2026</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span>dibuat oleh</span>
                        <a href="https://nolanhakim.my.id" target="_blank" class="text-[#1e5c3f] hover:underline transition-all">nul</a>
                    </div>
                </footer>

            </main>
        </div>
    </div>



    <!-- Edit Profile Modal -->
    <div x-show="profileModalOpen" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-[#0f172a]/45 backdrop-blur-[2px]"></div>

        <!-- Modal Content Wrapper -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-[28px] w-full max-w-md overflow-hidden shadow-2xl p-8 flex flex-col gap-6"
                 @click.away="profileModalOpen = false"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="scale-95"
                 x-transition:enter-end="scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="scale-100"
                 x-transition:leave-end="scale-95">
                
                <!-- Modal Header -->
                <div class="flex items-start justify-between border-b border-[#f1f5f9] pb-4">
                    <div class="flex flex-col gap-1">
                        <h3 class="text-lg font-bold text-[#0f172a] leading-none">Profil Saya</h3>
                        <p class="text-xs text-[#94a3b8]">Ubah detail data diri Anda di platform Retach</p>
                    </div>
                    <button @click="profileModalOpen = false" class="text-[#94a3b8] hover:text-[#0f172a] transition-all p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- User Info Card -->
                <div class="bg-[#f8fafc] rounded-2xl p-5 flex items-center gap-4 border border-[#f1f5f9]">
                    <!-- Initial Circle Avatar -->
                    <div class="w-14 h-14 rounded-full bg-[#d97706] text-white font-extrabold text-base flex items-center justify-center shadow-inner"
                         x-text="profileForm.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase()">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <span class="text-[10px] tracking-wider font-extrabold text-[#94a3b8] uppercase">Peran Sistem</span>
                        <div class="flex">
                            <span class="bg-[#fef3c7] text-[#d97706] border border-[#fde68a] text-[10px] px-2.5 py-0.5 rounded font-extrabold uppercase tracking-wide"
                                  x-text="profileForm.role">
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Form Fields -->
                <form action="{{ route('profile.update') }}" method="POST" class="flex flex-col gap-5">
                    @csrf
                    <!-- Input Nama -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Nama Lengkap</label>
                        <input type="text" 
                               name="nama_lengkap"
                               x-model="profileForm.name"
                               required
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#3652e3] focus:border-[#3652e3] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Input Email -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Alamat Email</label>
                        <input type="email" 
                               name="email"
                               x-model="profileForm.email"
                               required
                               class="border border-[#e2e8f0] bg-white rounded-xl px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#3652e3] focus:border-[#3652e3] text-[#0f172a] shadow-sm">
                    </div>

                    <!-- Action Buttons Row -->
                    <div class="flex items-center justify-between mt-4 border-t border-[#f1f5f9] pt-5">
                        <!-- Left: Logout Button -->
                        <button type="button" 
                                onclick="confirmLogout(event);" 
                                class="border border-[#fecaca] bg-[#fef2f2] text-[#dc2626] text-xs font-bold px-4 py-3 rounded-xl flex items-center gap-2 hover:bg-[#fee2e2] active:scale-[0.98] transition-all cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                            </svg>
                            <span>Logout</span>
                        </button>

                        <!-- Right: Cancel & Save Buttons -->
                        <div class="flex items-center gap-3">
                            <button type="button" 
                                    @click="profileModalOpen = false" 
                                    class="border border-[#cbd5e1] hover:bg-[#f8fafc] text-[#475569] text-xs font-bold px-5 py-3 rounded-xl cursor-pointer active:scale-[0.98] transition-all bg-white">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="bg-[#3652e3] hover:bg-[#2541c7] text-white text-xs font-bold px-6 py-3 rounded-xl cursor-pointer active:scale-[0.98] transition-all shadow-md">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
