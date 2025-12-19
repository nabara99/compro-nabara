<div class="bg-white backdrop-blur-lg rounded-2xl p-8 border border-[#8B7E74]/30">
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-[#8B7E74]/10 border border-[#8B7E74]/50 rounded-lg text-[#323232] animate-pulse">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit="submit" class="space-y-6">
        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-[#323232] mb-2">
                Nama Lengkap <span class="text-[#8B7E74]">*</span>
            </label>
            <input type="text"
                   id="name"
                   wire:model="name"
                   class="w-full px-4 py-3 bg-[#A89F91]/10 border @error('name') border-[#8B7E74] @else border-[#8B7E74]/30 @enderror rounded-lg text-[#323232] placeholder-[#323232]/50 focus:outline-none focus:ring-2 focus:ring-[#8B7E74] focus:border-transparent transition-all duration-300"
                   placeholder="Masukkan nama lengkap Anda">
            @error('name')
                <p class="mt-2 text-sm text-[#8B7E74]">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-[#323232] mb-2">
                Email <span class="text-[#8B7E74]">*</span>
            </label>
            <input type="email"
                   id="email"
                   wire:model="email"
                   class="w-full px-4 py-3 bg-[#A89F91]/10 border @error('email') border-[#8B7E74] @else border-[#8B7E74]/30 @enderror rounded-lg text-[#323232] placeholder-[#323232]/50 focus:outline-none focus:ring-2 focus:ring-[#8B7E74] focus:border-transparent transition-all duration-300"
                   placeholder="nama@email.com">
            @error('email')
                <p class="mt-2 text-sm text-[#8B7E74]">{{ $message }}</p>
            @enderror
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="block text-sm font-medium text-[#323232] mb-2">
                Nomor Telepon
            </label>
            <input type="tel"
                   id="phone"
                   wire:model="phone"
                   class="w-full px-4 py-3 bg-[#A89F91]/10 border border-[#8B7E74]/30 rounded-lg text-[#323232] placeholder-[#323232]/50 focus:outline-none focus:ring-2 focus:ring-[#8B7E74] focus:border-transparent transition-all duration-300"
                   placeholder="+62 812 3456 7890">
        </div>

        <!-- Subject -->
        <div>
            <label for="subject" class="block text-sm font-medium text-[#323232] mb-2">
                Subjek <span class="text-[#8B7E74]">*</span>
            </label>
            <input type="text"
                   id="subject"
                   wire:model="subject"
                   class="w-full px-4 py-3 bg-[#A89F91]/10 border @error('subject') border-[#8B7E74] @else border-[#8B7E74]/30 @enderror rounded-lg text-[#323232] placeholder-[#323232]/50 focus:outline-none focus:ring-2 focus:ring-[#8B7E74] focus:border-transparent transition-all duration-300"
                   placeholder="Konsultasi Website">
            @error('subject')
                <p class="mt-2 text-sm text-[#8B7E74]">{{ $message }}</p>
            @enderror
        </div>

        <!-- Message -->
        <div>
            <label for="message" class="block text-sm font-medium text-[#323232] mb-2">
                Pesan <span class="text-[#8B7E74]">*</span>
            </label>
            <textarea id="message"
                      wire:model="message"
                      rows="5"
                      class="w-full px-4 py-3 bg-[#A89F91]/10 border @error('message') border-[#8B7E74] @else border-[#8B7E74]/30 @enderror rounded-lg text-[#323232] placeholder-[#323232]/50 focus:outline-none focus:ring-2 focus:ring-[#8B7E74] focus:border-transparent transition-all duration-300 resize-none"
                      placeholder="Ceritakan kebutuhan proyek Anda..."></textarea>
            @error('message')
                <p class="mt-2 text-sm text-[#8B7E74]">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit"
                wire:loading.attr="disabled"
                class="w-full px-8 py-4 bg-[#323232] text-white rounded-lg font-semibold text-lg transform hover:scale-105 hover:bg-[#8B7E74] transition-all duration-300 hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
            <span class="flex items-center justify-center">
                <span wire:loading.remove>Kirim Pesan</span>
                <span wire:loading class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Mengirim...
                </span>
            </span>
        </button>
    </form>
</div>
