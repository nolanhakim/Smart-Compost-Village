<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Buat Akun Baru - Smart Compost Village</title>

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

        <style>
            body {
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            }
        </style>
    </head>
    <body class="min-h-screen relative flex items-center justify-center p-4 md:p-8 overflow-y-auto selection:bg-[#1e5c3f] selection:text-white"
          x-data="{
              showPassword: false,
              isSubmitting: false,
              password: '',
              email: {{ json_encode(old('email')) }},
              emailExists: false,
              checkingEmail: false,
              checkEmail() {
                  if (!this.email || !this.email.includes('@')) {
                      this.emailExists = false;
                      return;
                  }
                  this.checkingEmail = true;
                  fetch('/check-email?email=' + encodeURIComponent(this.email))
                      .then(res => res.json())
                      .then(data => {
                          this.emailExists = data.exists;
                          this.checkingEmail = false;
                      })
                      .catch(() => {
                          this.checkingEmail = false;
                      });
              },
              nama_lengkap: {{ json_encode(old('nama_lengkap')) }},
              nameExists: false,
              checkingName: false,
              checkName() {
                  if (!this.nama_lengkap || this.nama_lengkap.trim().length < 3) {
                      this.nameExists = false;
                      return;
                  }
                  this.checkingName = true;
                  fetch('/check-name?name=' + encodeURIComponent(this.nama_lengkap))
                      .then(res => res.json())
                      .then(data => {
                          this.nameExists = data.exists;
                          this.checkingName = false;
                      })
                      .catch(() => {
                          this.checkingName = false;
                      });
              },
              get strengthScore() {
                  if (this.password.length === 0) return 0;
                  if (this.password.length < 8) return 1;
                  let score = 1;
                  if (/[A-Z]/.test(this.password)) score++;
                  if (/[0-9]/.test(this.password)) score++;
                  if (/[^A-Za-z0-9]/.test(this.password)) score++;
                  return score;
              },
              get strengthLabel() {
                  switch (this.strengthScore) {
                      case 1: return 'Sangat Lemah';
                      case 2: return 'Lemah';
                      case 3: return 'Sedang';
                      case 4: return 'Kuat';
                      default: return '';
                  }
              },
              showToast(msg, type = 'success') {
                  if (!msg) return;
                  if (typeof Swal === 'undefined') {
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
              }
          }"
          x-init="$nextTick(() => { @if($errors->any()) showToast({{ json_encode($errors->first()) }}, 'error') @elseif(session('success')) showToast({{ json_encode(session('success')) }}, 'success') @endif })">
        
        <!-- Background Image overlay -->
        <div class="absolute inset-0 bg-cover bg-center grayscale contrast-125 brightness-50" 
             style="background-image: url('/images/satellite_map_bg.png');">
        </div>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-[1px]"></div>



        <!-- Main Card Wrapper -->
        <div class="relative z-10 w-full max-w-6xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center my-auto">
            
            <!-- Left Column: Branding text & chips - Hidden on mobile -->
            <div class="hidden lg:flex lg:col-span-6 text-white p-4 md:p-8 flex-col gap-8 justify-center">
                <!-- Logo & Brand Header -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#5cdb95]/20 flex items-center justify-center border border-[#5cdb95]/30">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#5cdb95" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 7 6 10 6 14c0 3 2.5 5 6 5m0-16c3.5 4 6 7 6 11 0 3-2.5 5-6 5" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg tracking-tight">Smart Compost Village</span>
                </div>

                <!-- Text Promo -->
                <div class="max-w-xl">
                    <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-none mb-5">
                        Membangun Masa Depan Hijau Bersama.
                    </h1>
                    <p class="text-sm md:text-base text-white/80 leading-relaxed font-medium">
                        Bergabunglah dengan komunitas desa dalam mewujudkan lingkungan yang lebih hijau dan mandiri pupuk. Setiap sampah organik yang Anda kelola adalah langkah nyata bagi bumi.
                    </p>
                </div>

                <!-- Feature Badges -->
                <div class="flex flex-wrap gap-4 mt-2">
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl px-5 py-4 flex items-center gap-3 shadow-inner">
                        <div class="p-2 bg-[#5cdb95]/20 rounded-lg text-[#5cdb95]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 7 6 10 6 14c0 3 2.5 5 6 5m0-16c3.5 4 6 7 6 11 0 3-2.5 5-6 5" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-extrabold tracking-wide uppercase text-white/60 leading-none">Pupuk</h4>
                            <p class="text-sm font-bold text-white mt-1">Pupuk Organik</p>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl px-5 py-4 flex items-center gap-3 shadow-inner">
                        <div class="p-2 bg-[#5cdb95]/20 rounded-lg text-[#5cdb95]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-extrabold tracking-wide uppercase text-white/60 leading-none">Desa</h4>
                            <p class="text-sm font-bold text-white mt-1">Komunitas Desa</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Registration Card -->
            <div class="lg:col-span-6 flex justify-center lg:justify-end">
                <div class="bg-white rounded-[32px] shadow-2xl p-6 md:p-8 lg:p-10 w-full max-w-lg border border-[#e2e8f0]">
                    <!-- Mobile-only brand header -->
                    <div class="lg:hidden flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 rounded-xl bg-[#1e5c3f] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#5cdb95" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 7 6 10 6 14c0 3 2.5 5 6 5m0-16c3.5 4 6 7 6 11 0 3-2.5 5-6 5" />
                            </svg>
                        </div>
                        <span class="font-bold text-base text-white tracking-tight">Smart Compost Village</span>
                    </div>
                    <div class="mb-6">
                        <h2 class="text-2xl font-extrabold text-[#1e293b] leading-none">Buat Akun Baru</h2>
                        <p class="text-xs text-[#64748b] font-semibold mt-2">Lengkapi data untuk mulai mengelola kompos.</p>
                    </div>

                    <form method="POST" action="/register" @submit="isSubmitting = true" class="flex flex-col gap-4">
                        @csrf
                        <!-- Nama Lengkap -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Nama Lengkap</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#94a3b8]">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <input type="text" 
                                       name="nama_lengkap"
                                       required
                                       x-model="nama_lengkap"
                                       @input.debounce.500ms="checkName()"
                                       placeholder="Contoh: Budi Santoso"
                                       class="w-full pl-10.5 pr-4 py-2.5 text-xs font-semibold text-[#0f172a] border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1e5c3f]/20 focus:border-[#1e5c3f] placeholder-[#94a3b8] shadow-sm transition-all"
                                       :class="nameExists || @json($errors->has('nama_lengkap')) ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500' : 'border-[#cbd5e1]'">
                            </div>
                            <div class="flex flex-col mt-0.5">
                                <template x-if="nameExists">
                                    <span class="text-[10px] font-bold text-red-500 uppercase tracking-wide">Nama lengkap ini sudah terdaftar dan tidak dapat digunakan.</span>
                                </template>
                                <template x-if="checkingName">
                                    <span class="text-[9px] font-bold text-[#1e5c3f] uppercase tracking-wider animate-pulse">Memeriksa ketersediaan nama...</span>
                                </template>
                                @error('nama_lengkap')
                                    <span x-show="!nameExists" class="text-[10px] font-bold text-red-500 uppercase tracking-wide">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center gap-1.5">
                                <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Email</label>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#94a3b8]">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25H4.5a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </span>
                                <input type="email" 
                                       name="email"
                                       required
                                       x-model="email"
                                       @input.debounce.500ms="checkEmail()"
                                       placeholder="nama@email.com"
                                       class="w-full pl-10.5 pr-4 py-2.5 text-xs font-semibold text-[#0f172a] border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1e5c3f]/20 focus:border-[#1e5c3f] placeholder-[#94a3b8] shadow-sm transition-all"
                                       :class="emailExists || @json($errors->has('email')) ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500' : 'border-[#cbd5e1]'">
                            </div>
                            <div class="flex flex-col mt-0.5">
                                <template x-if="emailExists">
                                    <span class="text-[10px] font-bold text-red-500 uppercase tracking-wide">Email ini sudah terdaftar dan tidak dapat digunakan.</span>
                                </template>
                                <template x-if="checkingEmail">
                                    <span class="text-[9px] font-bold text-[#1e5c3f] uppercase tracking-wider animate-pulse">Memeriksa ketersediaan email...</span>
                                </template>
                                @error('email')
                                    <span x-show="!emailExists" class="text-[10px] font-bold text-red-500 uppercase tracking-wide">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Nomor RW -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Nomor RW</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#94a3b8]">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                    </svg>
                                </span>
                                <input type="text" 
                                       name="wilayah_rw"
                                       value="{{ old('wilayah_rw') }}"
                                       required
                                       placeholder="Contoh: RW 02"
                                       class="w-full pl-10.5 pr-4 py-2.5 text-xs font-semibold text-[#0f172a] border border-[#cbd5e1] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1e5c3f]/20 focus:border-[#1e5c3f] placeholder-[#94a3b8] shadow-sm transition-all">
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#94a3b8]">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input :type="showPassword ? 'text' : 'password'" 
                                       name="password"
                                       required
                                       x-model="password"
                                       placeholder="Min. 8 karakter"
                                       class="w-full pl-10.5 pr-10.5 py-2.5 text-xs font-semibold text-[#0f172a] border border-[#cbd5e1] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1e5c3f]/20 focus:border-[#1e5c3f] placeholder-[#94a3b8] shadow-sm transition-all">
                                <button type="button" 
                                        @click="showPassword = !showPassword"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#94a3b8] hover:text-[#1e5c3f]">
                                    <!-- Eye Icon (Shown when password is hidden, click to show) -->
                                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <!-- Eye Slash Icon (Shown when password is visible, click to hide) -->
                                    <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5" style="display: none;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228l3.65 3.65m7.822 7.822 9.765 9.765m-2.228-2.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Password Strength Indicator -->
                            <div class="mt-2" x-show="password.length > 0" x-transition>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[9px] font-bold text-[#64748b] tracking-wider uppercase">Kekuatan Sandi</span>
                                    <span class="text-[9px] font-extrabold uppercase tracking-widest text-xs" 
                                          :class="{
                                              'text-red-500': strengthScore === 1,
                                              'text-orange-500': strengthScore === 2,
                                              'text-yellow-500': strengthScore === 3,
                                              'text-[#1e5c3f]': strengthScore === 4
                                          }" 
                                          x-text="strengthLabel"></span>
                                </div>
                                <div class="h-1.5 w-full bg-[#f1f5f9] rounded-full overflow-hidden">
                                    <div class="h-full transition-all duration-300 rounded-full"
                                         :style="'width: ' + (strengthScore * 25) + '%'"
                                         :class="{
                                             'bg-red-500': strengthScore === 1,
                                             'bg-orange-500': strengthScore === 2,
                                             'bg-yellow-500': strengthScore === 3,
                                             'bg-[#1e5c3f]': strengthScore === 4
                                         }"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                :disabled="isSubmitting || emailExists || nameExists"
                                class="w-full bg-[#1e5c3f] hover:bg-[#15462e] text-white py-3 px-4 rounded-xl flex items-center justify-center gap-2 font-bold text-xs shadow-md transition-all active:scale-[0.98] cursor-pointer mt-2 disabled:opacity-60 disabled:cursor-not-allowed">
                            <span x-show="!isSubmitting">Daftar Sekarang</span>
                            <span x-show="isSubmitting">Memproses...</span>
                            <svg x-show="!isSubmitting" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>

                    <!-- Link to Login -->
                    <div class="mt-6 text-center text-xs">
                        <span class="text-[#64748b] font-medium">Sudah punya akun?</span>
                        <a href="/login" class="text-[#1e5c3f] hover:text-[#15462e] font-extrabold ml-1 hover:underline">Masuk</a>
                    </div>
                </div>
            </div>
        </div>
        
    </body>
</html>
