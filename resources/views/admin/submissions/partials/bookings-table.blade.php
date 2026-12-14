<div class="overflow-x-auto">
    <table class="w-full text-left text-xs sm:text-sm">
        <thead class="bg-[#F8FAFC] text-[11px] uppercase text-muted border-b border-line">
            <tr>
                <th class="px-4 py-3 font-bold">Kode &amp; Pengunjung</th>
                <th class="px-4 py-3 font-bold">Unit Dicek</th>
                <th class="px-4 py-3 font-bold">Jadwal Kunjungan</th>
                <th class="px-4 py-3 font-bold">Catatan</th>
                <th class="px-4 py-3 font-bold text-right">Status &amp; Follow Up</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line/80">
            @forelse ($bookings as $bk)
                @php
                    $bkCode = '#BK-' . str_pad((string) $bk->id, 4, '0', STR_PAD_LEFT);
                    $unitName = $bk->motorcycle?->full_name ?? 'Unit Showroom';
                    $visitFmt = $bk->visit_date?->translatedFormat('d F Y') ?? '-';
                    $waMsg = "Halo {$bk->customer_name}, kami dari Sanjaya Motor Bandung mengonfirmasi jadwal cek unit {$unitName} ({$bkCode}) pada {$visitFmt} sesi {$bk->visit_slot} di Jl. Ibu Inggit Garnasih (Ciateul) No. 147, Bandung.";
                @endphp
                <tr class="hover:bg-canvas/70">
                    <td class="px-4 py-3">
                        <span class="text-[11px] font-extrabold text-ready">{{ $bkCode }}</span>
                        <p class="font-bold text-ink">{{ $bk->customer_name }}</p>
                        <p class="text-[11px] text-muted">{{ $bk->customer_wa }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-bold text-navy">{{ $unitName }}</p>
                        <p class="text-[11px] text-muted">{{ $bk->motorcycle?->plate_number ?? '-' }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-bold text-ink">{{ $visitFmt }}</p>
                        <p class="text-[11px] text-muted">{{ $bk->visit_slot }}</p>
                    </td>
                    <td class="px-4 py-3 text-xs text-muted max-w-[220px]">{{ $bk->notes ?: '-' }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <form action="{{ route('admin.bookings.status', $bk) }}" method="POST" class="inline-flex">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="h-8 px-2 text-xs font-bold bg-canvas border border-line rounded-[6px]">
                                    @foreach ($bookingStatuses as $bkKey => $bkLabel)
                                        <option value="{{ $bkKey }}" @selected($bk->status === $bkKey)>{{ $bkLabel }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <a href="https://wa.me/{{ $bk->customer_wa }}?text={{ rawurlencode($waMsg) }}" target="_blank" rel="noopener" class="px-2.5 py-1.5 rounded-[6px] bg-whatsapp hover:bg-ready text-white text-xs font-bold">
                                Follow Up WA
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada pengajuan jadwal cek unit.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="p-4 border-t border-line">{{ $bookings->links() }}</div>
