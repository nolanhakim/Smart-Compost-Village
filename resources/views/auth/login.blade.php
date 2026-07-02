<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Masuk ke Akun - Smart Compost Village</title>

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
    <body class="bg-[#f0f4f2] min-h-screen flex flex-col justify-between items-center p-6 md:p-12 selection:bg-[#1e5c3f] selection:text-white"
          x-data="{
              showPassword: false,
              isSubmitting: false,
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

        <div class="w-full max-w-5xl bg-white rounded-[32px] overflow-hidden shadow-xl border border-[#e2e8f0] grid grid-cols-1 lg:grid-cols-12 min-h-[580px] my-auto">
            
            <!-- Left Panel (Illustration / Banner) - Hidden on mobile -->
            <div class="hidden lg:flex lg:col-span-6 bg-[#215a3c] text-white p-8 md:p-12 lg:p-16 flex-col justify-between relative overflow-hidden">
                <!-- Background decorative shapes -->
                <div class="absolute -top-12 -left-12 w-64 h-64 rounded-full border border-white/5 pointer-events-none"></div>
                <div class="absolute top-1/4 -right-16 w-48 h-48 rounded-full bg-white/[0.03] pointer-events-none"></div>
                <div class="absolute -bottom-16 left-1/3 w-80 h-80 rounded-full border border-white/5 pointer-events-none"></div>

                <!-- Logo & Brand Header -->
                <div class="flex items-center gap-3 relative z-10">
                    <div class="w-10 h-10 rounded-xl bg-[#5cdb95]/20 flex items-center justify-center border border-[#5cdb95]/30">
                        <!-- Custom Leaf Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#5cdb95" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 7 6 10 6 14c0 3 2.5 5 6 5m0-16c3.5 4 6 7 6 11 0 3-2.5 5-6 5" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg tracking-tight">Smart Compost Village</span>
                </div>

                <!-- Heading Welcome -->
                <div class="my-12 relative z-10 max-w-md">
                    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight leading-tight mb-4 text-[#ffffff]">
                        Selamat Datang di Smart Compost Village
                    </h1>
                    <p class="text-sm md:text-base text-white/80 leading-relaxed font-medium">
                        Mari kelola sampah organik kita bersama untuk menciptakan ekosistem yang lebih hijau dan berkelanjutan.
                    </p>
                </div>

                <!-- Quote card at bottom -->
                <div class="bg-black/15 backdrop-blur-[2px] rounded-2xl p-5 border border-white/10 relative z-10">
                    <p class="text-xs italic leading-relaxed text-white/90 mb-3 font-medium">
                        "Composting is a biological process that converts organic materials into a stable humus-like product."
                    </p>
                    <div>
                        <h4 class="text-xs font-bold text-white">R. T. Haug</h4>
                        <p class="text-[9px] text-[#5cdb95] font-extrabold uppercase tracking-widest mt-0.5">
                            PENULIS BUKU TEKNIS THE PRACTICAL HANDBOOK OF COMPOST ENGINEERING (1993)
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Panel (Login Form) -->
            <div class="lg:col-span-6 p-6 md:p-8 lg:p-16 flex flex-col justify-center">
                <div class="w-full max-w-sm mx-auto">
                    <!-- Mobile-only brand header -->
                    <div class="lg:hidden flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl bg-[#1e5c3f] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#5cdb95" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 7 6 10 6 14c0 3 2.5 5 6 5m0-16c3.5 4 6 7 6 11 0 3-2.5 5-6 5" />
                            </svg>
                        </div>
                        <span class="font-bold text-base text-[#1e293b] tracking-tight">Smart Compost Village</span>
                    </div>
                    <div class="mb-8">
                        <h2 class="text-2xl font-extrabold text-[#1e293b] leading-tight">Masuk ke Akun</h2>
                        <p class="text-xs text-[#64748b] font-semibold mt-1">Silakan masukkan detail akun Anda di bawah ini.</p>
                    </div>

                    <form method="POST" action="/login" @submit="isSubmitting = true" class="flex flex-col gap-5">
                        @csrf
                        <!-- Alamat Email -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Alamat Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#94a3b8]">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25H4.5a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </span>
                                <input type="email" 
                                       name="email"
                                       value="{{ old('email') }}"
                                       required
                                       placeholder="nama@email.com"
                                       class="w-full pl-10.5 pr-4 py-3 text-xs font-semibold text-[#0f172a] border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1e5c3f]/20 focus:border-[#1e5c3f] placeholder-[#94a3b8] shadow-sm transition-all @error('email') border-red-400 @else border-[#cbd5e1] @enderror">
                            </div>
                        </div>

                        <!-- Kata Sandi -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-extrabold text-[#475569] tracking-wider uppercase">Kata Sandi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#94a3b8]">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input :type="showPassword ? 'text' : 'password'" 
                                       name="password"
                                       required
                                       placeholder="••••••••"
                                       class="w-full pl-10.5 pr-10.5 py-3 text-xs font-semibold text-[#0f172a] border border-[#cbd5e1] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1e5c3f]/20 focus:border-[#1e5c3f] placeholder-[#94a3b8] shadow-sm transition-all">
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
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                :disabled="isSubmitting"
                                class="w-full bg-[#1e5c3f] hover:bg-[#15462e] text-white py-3 px-4 rounded-xl flex items-center justify-center gap-2 font-bold text-xs shadow-md transition-all active:scale-[0.98] cursor-pointer mt-2 disabled:opacity-60 disabled:cursor-not-allowed">
                            <span x-show="!isSubmitting">Masuk</span>
                            <span x-show="isSubmitting">Memproses...</span>
                            <svg x-show="!isSubmitting" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>

                    <!-- Link to Register -->
                    <div class="mt-8 text-center text-xs">
                        <span class="text-[#64748b] font-medium">Belum punya akun?</span>
                        <a href="/register" class="text-[#1e5c3f] hover:text-[#15462e] font-extrabold ml-1 hover:underline">Daftar sekarang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="text-[10px] font-bold text-[#94a3b8] uppercase tracking-widest mt-8">
            © 2026 smartcomposs
        </footer>
    </body>
</html>
