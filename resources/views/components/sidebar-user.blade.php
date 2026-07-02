<!-- Sidebar User component -->
<!-- Mobile Overlay Backdrop -->
<div x-show="mobileMenuOpen" 
     @click="mobileMenuOpen = false"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 md:hidden"
     style="display:none;"></div>

<aside class="w-64 bg-[#f4f5f6] border-r border-[#e2e8f0] flex flex-col justify-between h-screen p-6 shrink-0 transition-all duration-300"
       :class="mobileMenuOpen ? 'fixed inset-y-0 left-0 z-50 flex shadow-2xl' : 'hidden md:flex'">
    <!-- Top Part -->
    <div class="flex flex-col gap-8">
        <!-- Logo and Brand -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-[#0f5132] leading-tight font-sans tracking-tight">Smart Compost</h2>
                <p class="text-xs text-[#6c757d] font-medium font-sans">Village</p>
            </div>
            <!-- Mobile Menu Close Button -->
            <button @click="mobileMenuOpen = false" class="md:hidden text-[#495057] hover:text-black">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex flex-col gap-1.5">
            <!-- Dashboard -->
            <button @click="activeTab = 'dashboard'; mobileMenuOpen = false" 
                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer"
                :class="activeTab === 'dashboard' ? 'bg-[#1e5c3f] text-white shadow-md' : 'text-[#495057] hover:bg-[#e9ecef] hover:text-[#1e5c3f]'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                <span>Dashboard</span>
            </button>

            <!-- Add Deposit -->
            <button @click="activeTab = 'add_deposit'; mobileMenuOpen = false" 
                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer"
                :class="activeTab === 'add_deposit' ? 'bg-[#1e5c3f] text-white shadow-md' : 'text-[#495057] hover:bg-[#e9ecef] hover:text-[#1e5c3f]'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Setor Sampah</span>
            </button>

            <!-- Logbook / Setoran -->
            <button @click="activeTab = 'logbook'; mobileMenuOpen = false" 
                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer"
                :class="activeTab === 'logbook' ? 'bg-[#1e5c3f] text-white shadow-md' : 'text-[#495057] hover:bg-[#e9ecef] hover:text-[#1e5c3f]'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span>Logbook Pribadi</span>
            </button>

            <!-- Education -->
            <button @click="activeTab = 'education'; mobileMenuOpen = false" 
                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer"
                :class="activeTab === 'education' ? 'bg-[#1e5c3f] text-white shadow-md' : 'text-[#495057] hover:bg-[#e9ecef] hover:text-[#1e5c3f]'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-16.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-16.25v14.25" />
                </svg>
                <span>Edukasi & Tutorial</span>
            </button>
        </nav>
    </div>

    <!-- Bottom Part -->
    <div class="mt-auto pt-4 border-t border-[#e2e8f0]">
        <button onclick="confirmLogout(event);" 
            class="bg-[#fef2f2] text-[#dc2626] border border-[#fee2e2] hover:bg-[#fee2e2] hover:text-[#b91c1c] hover:border-[#fca5a5] w-full text-sm font-semibold py-3 px-4 rounded-xl flex items-center justify-center gap-2 cursor-pointer transition-all duration-200 active:scale-[0.98] shadow-sm">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                </svg>
            </span>
            <span>Log Out</span>
        </button>
    </div>
</aside>
