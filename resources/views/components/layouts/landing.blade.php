<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased bg-[#DDD0C8] text-[#323232] overflow-x-hidden">
    <!-- Animated Background -->
    <div class="fixed inset-0 z-0">
        <div class="absolute inset-0 bg-[#DDD0C8]"></div>
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 -left-4 w-72 h-72 bg-[#A89F91]/50 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-[#8B7E74]/50 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-[#A89F91]/50 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
        </div>
    </div>

    <!-- Navigation -->
    <nav x-data="{
        scrolled: false,
        mobileMenuOpen: false,
        activeSection: 'home'
    }"
    x-init="
        window.addEventListener('scroll', () => {
            scrolled = window.pageYOffset > 50
        });

        // Update active section on scroll
        const sections = ['home', 'layanan', 'portfolio', 'tim', 'testimonial', 'kontak'];
        window.addEventListener('scroll', () => {
            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    const rect = element.getBoundingClientRect();
                    if (rect.top <= 100 && rect.bottom >= 100) {
                        activeSection = section;
                    }
                }
            });
        });
    "
    :class="scrolled ? 'bg-white/90 backdrop-blur-lg shadow-lg shadow-[#8B7E74]/10' : 'bg-transparent'"
    class="fixed top-0 w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="#home" class="text-2xl font-bold text-[#323232] hover:text-[#8B7E74] hover:scale-105 transition-all duration-300">
                        TeknoDigital
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex space-x-1">
                    <a href="#home"
                       :class="activeSection === 'home' ? 'text-[#323232] bg-[#A89F91]/20' : 'text-[#323232]/70 hover:text-[#323232]'"
                       class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-[#A89F91]/10">
                        Beranda
                    </a>
                    <a href="#layanan"
                       :class="activeSection === 'layanan' ? 'text-[#323232] bg-[#A89F91]/20' : 'text-[#323232]/70 hover:text-[#323232]'"
                       class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-[#A89F91]/10">
                        Layanan
                    </a>
                    <a href="#portfolio"
                       :class="activeSection === 'portfolio' ? 'text-[#323232] bg-[#A89F91]/20' : 'text-[#323232]/70 hover:text-[#323232]'"
                       class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-[#A89F91]/10">
                        Portfolio
                    </a>
                    <a href="#tim"
                       :class="activeSection === 'tim' ? 'text-[#323232] bg-[#A89F91]/20' : 'text-[#323232]/70 hover:text-[#323232]'"
                       class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-[#A89F91]/10">
                        Tim
                    </a>
                    <a href="#testimonial"
                       :class="activeSection === 'testimonial' ? 'text-[#323232] bg-[#A89F91]/20' : 'text-[#323232]/70 hover:text-[#323232]'"
                       class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-[#A89F91]/10">
                        Testimoni
                    </a>
                    <a href="#kontak"
                       class="px-6 py-2 bg-[#323232] text-white rounded-lg font-medium hover:bg-[#8B7E74] hover:shadow-lg hover:shadow-[#8B7E74]/30 transition-all duration-300 hover:scale-105">
                        Hubungi Kami
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-[#323232] hover:text-[#8B7E74] p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95"
             class="md:hidden bg-white/95 backdrop-blur-lg">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="#home" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-lg text-[#323232] hover:text-[#8B7E74] hover:bg-[#A89F91]/10">Beranda</a>
                <a href="#layanan" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-lg text-[#323232] hover:text-[#8B7E74] hover:bg-[#A89F91]/10">Layanan</a>
                <a href="#portfolio" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-lg text-[#323232] hover:text-[#8B7E74] hover:bg-[#A89F91]/10">Portfolio</a>
                <a href="#tim" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-lg text-[#323232] hover:text-[#8B7E74] hover:bg-[#A89F91]/10">Tim</a>
                <a href="#testimonial" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-lg text-[#323232] hover:text-[#8B7E74] hover:bg-[#A89F91]/10">Testimoni</a>
                <a href="#kontak" @click="mobileMenuOpen = false" class="block px-3 py-2 bg-[#323232] text-white rounded-lg text-center font-medium">Hubungi Kami</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="relative z-10">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="relative z-10 bg-[#A89F91]/20 backdrop-blur-lg border-t border-[#8B7E74]/20 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-2xl font-bold text-[#323232] mb-4">
                        TeknoDigital
                    </h3>
                    <p class="text-[#323232]/70 mb-4">
                        Solusi Digital Transformation & IT Terpercaya untuk bisnis Anda.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-[#323232]/70 hover:text-[#8B7E74] transition-colors duration-300">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="text-[#323232]/70 hover:text-[#8B7E74] transition-colors duration-300">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a href="#" class="text-[#323232]/70 hover:text-[#8B7E74] transition-colors duration-300">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/></svg>
                        </a>
                        <a href="#" class="text-[#323232]/70 hover:text-[#8B7E74] transition-colors duration-300">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold text-[#323232] mb-4">Menu Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="#layanan" class="text-[#323232]/70 hover:text-[#8B7E74] transition-colors duration-300">Layanan</a></li>
                        <li><a href="#portfolio" class="text-[#323232]/70 hover:text-[#8B7E74] transition-colors duration-300">Portfolio</a></li>
                        <li><a href="#tim" class="text-[#323232]/70 hover:text-[#8B7E74] transition-colors duration-300">Tim Kami</a></li>
                        <li><a href="#kontak" class="text-[#323232]/70 hover:text-[#8B7E74] transition-colors duration-300">Kontak</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold text-[#323232] mb-4">Kontak</h4>
                    <ul class="space-y-2 text-[#323232]/70">
                        <li>Jakarta Selatan, Indonesia</li>
                        <li>+62 21 1234 5678</li>
                        <li>info@teknodigital.id</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-[#8B7E74]/20 mt-8 pt-8 text-center text-[#323232]/70">
                <p>&copy; {{ date('Y') }} TeknoDigital. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @livewireScripts

    <style>
        @keyframes blob {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</body>
</html>
