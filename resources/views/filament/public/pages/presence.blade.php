<x-filament-panels::page>
    <x-filament::section>
        {{-- Header Branding --}}
        <div class="flex items-center mb-6 space-x-6">
            <img src="{{ asset('images/germas.png') }}" alt="Logo Germas" class="w-20 h-20 shadow-md">

            <div>
                <h2 class="text-xl font-semibold text-gray-800">Presensi Rapat</h2>
                <p class="text-sm text-gray-600">Aplikasi untuk merekam dan mengelola notulen rapat dengan mudah dan efisien.</p>
                <p class="text-sm text-gray-500">Versi: 1.0.0</p>
            </div>
        </div>

        {{-- Formulir Presensi --}}
        <form wire:submit="submit">
            {{ $this->form }}

            {{-- Tombol Submit dan Kembali --}}
            <div class="flex items-center gap-4 mt-4">
                <x-filament::button type="submit" wire:loading.attr="disabled" wire:loading.class="opacity-50">
                    {{ __('Submit') }}
                </x-filament::button>

                <x-filament::button
                    tag="a"
                    href="{{ url()->previous() }}"
                    color="gray"
                    icon="heroicon-o-arrow-left"
                >
                    Kembali
                </x-filament::button>
            </div>
        </form>
    </x-filament::section>
</x-filament-panels::page>
