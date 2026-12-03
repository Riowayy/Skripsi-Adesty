<div class="space-y-1 text-xs text-[#25302B]">
    <p>Waktu pembayaran <span class="font-semibold" data-order-field="payment_timing"></span></p>
    <p>Status pembayaran <span class="font-semibold" data-order-field="payment_status"></span></p>
    <p class="break-all" data-order-field="payment_receipt"></p>
    <a class="rounded-lg border border-[#184C3A] px-3 py-2 font-semibold text-[#184C3A] hover:bg-[#EBF5F0] [&:not([hidden])]:inline-block"
        data-view-invoice target="_blank" rel="noopener noreferrer" hidden>Lihat Invoice</a>
<?php if ($actor ?? null): ?>
    <p class="font-semibold text-[#184C3A]" data-order-field="payment_proof_status"></p>
    <button class="rounded-lg border border-[#184C3A] px-3 py-2 font-semibold text-[#184C3A] hover:bg-[#EBF5F0]"
        data-view-payment-proof type="button" aria-controls="order-proof-viewer" aria-haspopup="dialog" hidden>Lihat Bukti Pembayaran</button>
    <dialog id="order-proof-viewer" data-payment-proof-viewer aria-labelledby="order-proof-title"
        class="fixed inset-0 !m-0 h-[100dvh] max-h-none w-screen max-w-none overflow-hidden border-0 bg-[#121814] p-0 text-white backdrop:bg-black/90">
        <div class="flex h-full flex-col">
            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 border-b border-white/15 bg-[#1D2620] px-3 py-2 sm:px-5">
                <h3 id="order-proof-title" class="mr-auto font-semibold">Bukti pembayaran QRIS</h3>
                <div class="flex items-center gap-1">
                    <button type="button" data-proof-zoom-out aria-label="Perkecil bukti" class="h-11 w-11 rounded-lg bg-white/10 text-lg hover:bg-white/20 disabled:opacity-40">−</button>
                    <output data-proof-zoom class="w-12 text-center tabular-nums">100%</output>
                    <button type="button" data-proof-zoom-in aria-label="Perbesar bukti" class="h-11 w-11 rounded-lg bg-white/10 text-lg hover:bg-white/20 disabled:opacity-40">+</button>
                </div>
                <button type="button" data-close-payment-proof aria-label="Tutup bukti pembayaran" autofocus
                    class="h-11 w-11 rounded-lg bg-white/10 text-xl hover:bg-white/20">×</button>
            </div>
            <div data-proof-scroll class="min-h-0 flex-1 overflow-auto overscroll-contain" tabindex="0" aria-label="Area gambar bukti pembayaran">
                <p data-proof-message class="px-4 py-6 text-center" role="status"></p>
                <div data-proof-frame class="h-full w-full">
                    <img class="h-full w-full object-contain" alt="Bukti pembayaran QRIS pelanggan" hidden>
                </div>
            </div>
        </div>
    </dialog>
    <button class="rounded-lg border border-[#184C3A] px-3 py-2 font-semibold text-[#184C3A] hover:bg-[#EBF5F0]" data-confirm-payment type="button" hidden>
        Konfirmasi Pembayaran
    </button>
<?php endif; ?>
</div>
