@php
    $slots = [
        ['name' => 'photo_front', 'label' => 'Foto Tampak Depan *', 'hint' => 'Terlihat lampu depan & body depan'],
        ['name' => 'photo_rear', 'label' => 'Foto Tampak Belakang *', 'hint' => 'Terlihat lampu belakang & plat nomor'],
        ['name' => 'photo_side', 'label' => 'Foto Tampak Samping *', 'hint' => 'Terlihat sisi kiri/kanan utuh'],
        ['name' => 'photo_speedometer', 'label' => 'Foto Speedometer *', 'hint' => 'Terlihat jelas angka kilometer (KM)'],
    ];
@endphp

<div class="space-y-2.5">
    <div>
        <p class="text-xs font-extrabold text-ink">Upload Foto Unit <span class="text-cta">(Wajib diisi semua 4 foto • Maks. 4MB/foto)</span></p>
        <p class="text-[11px] text-muted mt-0.5">Preview foto langsung muncul setelah dipilih — Anda dapat klik <strong>Ganti Foto</strong> atau <strong>Hapus</strong> jika salah pilih.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        @foreach ($slots as $slot)
            <div data-photo-slot class="relative rounded-[10px] border {{ $errors->has($slot['name']) ? 'border-red-400 bg-red-50/40' : 'border-line bg-canvas' }} p-3 flex flex-col justify-between gap-2.5">
                <div>
                    <p class="text-xs font-bold text-ink">{{ $slot['label'] }}</p>
                    <p class="text-[10px] text-muted">{{ $slot['hint'] }}</p>
                </div>

                <input
                    type="file"
                    name="{{ $slot['name'] }}"
                    accept="image/*"
                    required
                    data-photo-input
                    class="sr-only"
                >

                {{-- Empty State --}}
                <button
                    type="button"
                    data-photo-trigger
                    class="w-full h-32 rounded-[8px] border-2 border-dashed border-navy/30 hover:border-cta hover:bg-white transition flex flex-col items-center justify-center gap-1.5 text-center px-3 cursor-pointer"
                >
                    <span class="w-9 h-9 rounded-full bg-navy-light text-navy flex items-center justify-center font-extrabold text-base">+</span>
                    <span class="text-xs font-bold text-navy">Pilih Foto</span>
                    <span class="text-[10px] text-muted">JPG, PNG, WebP (Maks 4MB)</span>
                </button>

                {{-- Preview State --}}
                <div data-photo-preview-wrap class="hidden space-y-2">
                    <div class="relative rounded-[8px] overflow-hidden border border-line bg-white h-32">
                        <img data-photo-preview-img src="" alt="Preview {{ $slot['label'] }}" class="w-full h-full object-cover">
                    </div>
                    <p data-photo-filename class="text-[10px] text-muted truncate font-medium"></p>
                    <div class="grid grid-cols-2 gap-1.5">
                        <button type="button" data-photo-trigger class="py-1.5 px-2 rounded-[6px] bg-navy hover:bg-navy-dark text-white text-[11px] font-bold transition cursor-pointer">
                            Ganti Foto
                        </button>
                        <button type="button" data-photo-clear class="py-1.5 px-2 rounded-[6px] bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-[11px] font-bold transition cursor-pointer">
                            Hapus
                        </button>
                    </div>
                </div>

                @error($slot['name'])
                    <p class="text-[11px] font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
    </div>
</div>
