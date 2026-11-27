<div class="space-y-1 text-xs text-[#25302B]">
    <p>Waktu pembayaran <span class="font-semibold" data-order-field="payment_timing"></span></p>
    <p>Status pembayaran <span class="font-semibold" data-order-field="payment_status"></span></p>
    <p class="break-all" data-order-field="payment_receipt"></p>
<?php if ($actor ?? null): ?>
    <button class="rounded-lg border border-[#184C3A] px-3 py-2 font-semibold text-[#184C3A] hover:bg-[#EBF5F0]" data-confirm-payment type="button" hidden>
        Konfirmasi Pembayaran
    </button>
<?php endif; ?>
</div>
