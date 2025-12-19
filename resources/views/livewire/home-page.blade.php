<div>
    {{-- Hero Section --}}
    <section id="home" class="min-h-screen flex items-center justify-center pt-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto text-center"
             x-data="{ show: false }"
             x-init="setTimeout(() => show = true, 100)">
            <div x-show="show"
                 x-transition:enter="transition ease-out duration-1000"
                 x-transition:enter-start="opacity-0 transform translate-y-10"
                 x-transition:enter-end="opacity-100 transform translate-y-0">

                <h1 class="text-5xl md:text-7xl font-bold mb-6 text-[#323232]">
                    {{ $settings['company_name'] ?? 'TeknoDigital' }}
                </h1>

                <p class="text-xl md:text-2xl text-[#323232] mb-4">
                    {{ $settings['company_tagline'] ?? 'Solusi Digital Transformation & IT Terpercaya' }}
                </p>

                <p class="text-lg text-[#323232]/70 mb-12 max-w-3xl mx-auto">
                    {{ $settings['company_description'] ?? 'Kami membantu bisnis Anda berkembang dengan teknologi terkini' }}
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="#kontak"
                       class="px-8 py-4 bg-[#323232] text-white rounded-lg font-semibold text-lg transform hover:scale-105 hover:bg-[#8B7E74] transition-all duration-300">
                        Mulai Konsultasi
                    </a>
                    <a href="#portfolio"
                       class="px-8 py-4 border-2 border-[#323232] text-[#323232] rounded-lg font-semibold text-lg hover:bg-[#A89F91]/20 transition-all duration-300">
                        Lihat Portfolio
                    </a>
                </div>
            </div>

            {{-- Floating Elements --}}
            <div class="mt-20 relative h-64">
                <div class="absolute left-1/4 top-0 w-20 h-20 bg-[#A89F91]/30 rounded-lg rotate-45 animate-bounce" style="animation-delay: 0s; animation-duration: 3s;"></div>
                <div class="absolute right-1/4 top-10 w-16 h-16 bg-[#8B7E74]/30 rounded-full animate-bounce" style="animation-delay: 0.5s; animation-duration: 3.5s;"></div>
                <div class="absolute left-1/3 bottom-10 w-12 h-12 bg-[#A89F91]/30 rounded-lg rotate-12 animate-bounce" style="animation-delay: 1s; animation-duration: 4s;"></div>
            </div>
        </div>
    </section>

    {{-- Services Section --}}
    <section id="layanan" class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16"
                 x-data="{ show: false }"
                 x-intersect="show = true">
                <div x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-10"
                     x-transition:enter-end="opacity-100 transform translate-y-0">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4 text-[#323232]">
                        Layanan Kami
                    </h2>
                    <p class="text-[#323232]/70 text-lg">Solusi teknologi lengkap untuk kebutuhan bisnis Anda</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $index => $service)
                <div x-data="{ show: false, hover: false }"
                     x-intersect="setTimeout(() => show = true, {{ $index * 100 }})"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-10"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     @mouseenter="hover = true"
                     @mouseleave="hover = false"
                     class="group relative bg-[#A89F91]/10 backdrop-blur-lg rounded-2xl p-8 border border-[#8B7E74]/30 hover:border-[#8B7E74] transition-all duration-500 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-[#8B7E74]/20">

                    <div class="absolute inset-0 bg-[#8B7E74]/0 group-hover:bg-[#8B7E74]/10 rounded-2xl transition-all duration-500"></div>

                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-[#323232] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-[#323232] mb-4 group-hover:text-[#8B7E74] transition-colors duration-300">
                            {{ $service->title }}
                        </h3>

                        <p class="text-[#323232]/70 leading-relaxed">
                            {{ $service->description }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Portfolio Section --}}
    <section id="portfolio" class="py-20 px-4 sm:px-6 lg:px-8 bg-[#A89F91]/10">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16"
                 x-data="{ show: false }"
                 x-intersect="show = true">
                <div x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-10"
                     x-transition:enter-end="opacity-100 transform translate-y-0">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4 text-[#323232]">
                        Portfolio Kami
                    </h2>
                    <p class="text-[#323232]/70 text-lg">Proyek-proyek yang telah kami kerjakan dengan sukses</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($portfolios as $index => $portfolio)
                <div x-data="{ show: false, hover: false }"
                     x-intersect="setTimeout(() => show = true, {{ $index * 100 }})"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     @mouseenter="hover = true"
                     @mouseleave="hover = false"
                     class="group relative bg-white backdrop-blur-lg rounded-2xl overflow-hidden border border-[#8B7E74]/30 hover:border-[#8B7E74] transition-all duration-500 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-[#8B7E74]/20">

                    <div class="h-48 bg-[#323232] flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-[#8B7E74]/0 group-hover:bg-[#8B7E74]/20 transition-all duration-500"></div>
                        <span class="relative z-10 text-4xl font-bold text-white/80">{{ substr($portfolio->title, 0, 2) }}</span>
                    </div>

                    <div class="p-6">
                        @if($portfolio->is_featured)
                        <span class="inline-block px-3 py-1 bg-[#8B7E74] text-white text-xs font-semibold rounded-full mb-3">
                            Featured
                        </span>
                        @endif

                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-[#8B7E74]">{{ $portfolio->category }}</span>
                            @if($portfolio->project_date)
                            <span class="text-sm text-[#323232]/50">{{ $portfolio->project_date->format('Y') }}</span>
                            @endif
                        </div>

                        <h3 class="text-xl font-bold text-[#323232] mb-2 group-hover:text-[#8B7E74] transition-colors duration-300">
                            {{ $portfolio->title }}
                        </h3>

                        <p class="text-[#323232]/70 text-sm mb-4 line-clamp-2">
                            {{ $portfolio->description }}
                        </p>

                        @if($portfolio->client)
                        <p class="text-[#323232]/50 text-sm mb-4">
                            Client: <span class="text-[#323232]/70">{{ $portfolio->client }}</span>
                        </p>
                        @endif

                        @if($portfolio->technologies)
                        <div class="flex flex-wrap gap-2">
                            @foreach($portfolio->technologies as $tech)
                            <span class="px-2 py-1 bg-[#A89F91]/20 border border-[#8B7E74]/30 text-[#323232] text-xs rounded">
                                {{ $tech }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Team Section --}}
    <section id="tim" class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16"
                 x-data="{ show: false }"
                 x-intersect="show = true">
                <div x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-10"
                     x-transition:enter-end="opacity-100 transform translate-y-0">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4 text-[#323232]">
                        Tim Kami
                    </h2>
                    <p class="text-[#323232]/70 text-lg">Kenali para ahli di balik kesuksesan proyek Anda</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($teamMembers as $index => $member)
                <div x-data="{ show: false, hover: false }"
                     x-intersect="setTimeout(() => show = true, {{ $index * 100 }})"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-10"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     @mouseenter="hover = true"
                     @mouseleave="hover = false"
                     class="group text-center">

                    <div class="relative mb-6 inline-block">
                        <div class="w-48 h-48 mx-auto rounded-full bg-[#323232] p-1 group-hover:scale-105 transition-transform duration-500">
                            <div class="w-full h-full rounded-full bg-[#A89F91]/30 flex items-center justify-center text-4xl font-bold text-[#323232]">
                                {{ substr($member->name, 0, 2) }}
                            </div>
                        </div>
                        <div class="absolute inset-0 rounded-full bg-[#8B7E74] blur-xl opacity-0 group-hover:opacity-30 transition-opacity duration-500"></div>
                    </div>

                    <h3 class="text-xl font-bold text-[#323232] mb-2">{{ $member->name }}</h3>
                    <p class="text-[#8B7E74] mb-3">{{ $member->position }}</p>

                    @if($member->bio)
                    <p class="text-[#323232]/70 text-sm mb-4 px-4">{{ $member->bio }}</p>
                    @endif

                    <div class="flex justify-center space-x-3">
                        @if($member->linkedin)
                        <a href="{{ $member->linkedin }}" target="_blank"
                           class="w-10 h-10 flex items-center justify-center rounded-full bg-[#A89F91]/20 text-[#323232]/70 hover:bg-[#323232] hover:text-white transition-all duration-300 transform hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonial Section --}}
    <section id="testimonial" class="py-20 px-4 sm:px-6 lg:px-8 bg-[#A89F91]/10">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16"
                 x-data="{ show: false }"
                 x-intersect="show = true">
                <div x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-10"
                     x-transition:enter-end="opacity-100 transform translate-y-0">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4 text-[#323232]">
                        Testimoni Klien
                    </h2>
                    <p class="text-[#323232]/70 text-lg">Apa kata klien kami tentang layanan kami</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($testimonials as $index => $testimonial)
                <div x-data="{ show: false }"
                     x-intersect="setTimeout(() => show = true, {{ $index * 100 }})"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-10"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     class="group relative bg-white backdrop-blur-lg rounded-2xl p-8 border border-[#8B7E74]/30 hover:border-[#8B7E74] transition-all duration-500 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-[#8B7E74]/20">

                    <div class="absolute top-6 right-6 text-6xl text-[#A89F91]/20 font-serif">"</div>

                    <div class="relative z-10">
                        <div class="flex mb-4">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                            <svg class="w-5 h-5 text-[#8B7E74]" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endfor
                        </div>

                        <p class="text-[#323232] mb-6 leading-relaxed italic">
                            "{{ $testimonial->testimonial }}"
                        </p>

                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-[#323232] flex items-center justify-center text-white font-bold mr-4">
                                {{ substr($testimonial->client_name, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-[#323232] font-semibold">{{ $testimonial->client_name }}</h4>
                                <p class="text-[#323232]/70 text-sm">{{ $testimonial->client_position }}</p>
                                @if($testimonial->client_company)
                                <p class="text-[#8B7E74] text-sm">{{ $testimonial->client_company }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contact Section --}}
    <section id="kontak" class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16"
                 x-data="{ show: false }"
                 x-intersect="show = true">
                <div x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-10"
                     x-transition:enter-end="opacity-100 transform translate-y-0">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4 text-[#323232]">
                        Hubungi Kami
                    </h2>
                    <p class="text-[#323232]/70 text-lg">Mari diskusikan proyek Anda bersama kami</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- Contact Info --}}
                <div x-data="{ show: false }"
                     x-intersect="show = true"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform -translate-x-10"
                     x-transition:enter-end="opacity-100 transform translate-x-0">

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4 group">
                            <div class="w-12 h-12 bg-[#323232] rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 group-hover:bg-[#8B7E74] transition-all duration-300">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-[#323232] font-semibold mb-1">Alamat</h3>
                                <p class="text-[#323232]/70">{{ $settings['company_address'] ?? 'Jakarta, Indonesia' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 group">
                            <div class="w-12 h-12 bg-[#323232] rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 group-hover:bg-[#8B7E74] transition-all duration-300">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-[#323232] font-semibold mb-1">Email</h3>
                                <p class="text-[#323232]/70">{{ $settings['company_email'] ?? 'info@teknodigital.id' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 group">
                            <div class="w-12 h-12 bg-[#323232] rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 group-hover:bg-[#8B7E74] transition-all duration-300">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-[#323232] font-semibold mb-1">Telepon</h3>
                                <p class="text-[#323232]/70">{{ $settings['company_phone'] ?? '+62 21 1234 5678' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Contact Form --}}
                <div x-data="{ show: false }"
                     x-intersect="show = true"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-x-10"
                     x-transition:enter-end="opacity-100 transform translate-x-0">

                    @livewire('contact-form')
                </div>
            </div>
        </div>
    </section>
</div>
