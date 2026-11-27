<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Kasir Penjualan Harian — Toko Berkat Ikhtiar</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: '#184C3A',
            'brand-dark': '#0f3327',
            'brand-light': '#e8f2ed',
            amber: '#C47A35',
            'bg-page': '#FCFBF7',
            'border-base': '#E4E5DF',
            'text-main': '#1C201D',
            'text-muted': '#5D6660',
            'text-subtle': '#87918A'
          },
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
          }
        }
      }
    }
  </script>
<link rel="stylesheet" href="../assets/css/pages/kasir-penjualan.css">
</head>
<body class="min-h-screen antialiased flex flex-col items-center">
<!-- TOP COMPACT HEADER (64px) -->
<header class="w-full bg-white border-b border-[#E4E5DF] sticky top-0 z-30 shadow-[0_1px_3px_rgba(0,0,0,0.03)]">
<div class="max-w-[1440px] h-16 mx-auto px-6 flex items-center justify-between">
<!-- Kiri: Logo SVG clean & Nama Toko -->
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-[#184C3A] text-white flex items-center justify-center shadow-sm">
<svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
<path d="M12 3L2 8.5V11H22V8.5L12 3ZM4 19.5V12.5H6.5V19.5H4ZM8.5 19.5V12.5H11V19.5H8.5ZM13 19.5V12.5H15.5V19.5H13ZM17.5 19.5V12.5H20V19.5H17.5ZM2 21.5H22V20H2V21.5Z"></path>
</svg>
</div>
<div class="flex flex-col">
<span class="text-base font-bold text-[#184C3A] leading-tight tracking-tight">Toko Berkat Ikhtiar</span>
<span class="text-xs text-[#5D6660] font-medium leading-tight">Kasir — Penjualan Harian</span>
</div>
</div>
<!-- Kanan: Status Mode Demo & Kasir Operasional -->
<div class="flex items-center gap-3">

<div class="h-4 w-px bg-[#E4E5DF]"></div>
<div class="flex items-center gap-2 text-[#1C201D] text-xs font-semibold">
<span class="material-symbols-outlined text-[18px] text-[#184C3A]">storefront</span>
<span>Kasir Operasional</span>
</div>
</div>
</div>
</header>
<!-- MAIN CONTAINER (1440px max width) -->
<main class="w-full max-w-[1440px] px-6 py-6 flex flex-col gap-6 flex-1 pb-28">
<!-- MAIN WORKSPACE: 2-COLUMN (65% : 35%) -->
<div class="grid grid-cols-12 gap-6 items-start">
<!-- KOLOM KIRI: KATALOG PRODUK (~65%) -->
<section class="col-span-12 lg:col-span-7 xl:col-span-8 flex flex-col gap-4">
<!-- Header Katalog & Filter Pencarian -->
<div class="bg-white p-5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
<div>
<h1 class="text-lg font-bold text-[#184C3A] leading-snug">Pilih Produk</h1>
<p class="text-sm text-[#5D6660]">Pilih kue yang dibeli pelanggan.</p>
</div>
<!-- Input Pencarian -->
<div class="relative w-full sm:w-72">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#87918A] text-[19px]">search</span>
<input class="w-full pl-9 pr-3 py-2 bg-[#FCFBF7] border border-[#E4E5DF] rounded-lg text-sm text-[#1C201D] placeholder:text-[#87918A] focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] transition-all" id="searchProduct" oninput="filterProducts()" placeholder="Cari nama kue..." type="text">
</div>
</div>
<!-- Grid 6 Produk Simulasi Konsisten -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4" id="productGrid">
<!-- Produk 1: Putu Ayu -->
<div class="product-card bg-white p-3.5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between hover:border-[#184C3A]/50 transition-all" data-name="putu ayu">
<div>
<div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#F1EFE9] mb-3">
<img alt="Kue Putu Ayu" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8lrQwi3XV1tPTKBKXsQ3U6TBf0yA5Nt62bDChHfptkYRwHgBcTcbB8mnWBZ_umYgaF9mscGJV98jPzZoyVfxK2IutPmnUNjoYrEfcROK_70ctwUCCmLu0OkKJMkhIW-4uTL6cWbBOU-E7CI7Kz9YkCDJ_lnddfVyEU_J7_R_kkZ9UxYTj1pt2khKwqIvll0oB40IwO-ModFJ4E_sRCisl_GnUmP6GYLz-TFvuN_2f">
<span class="absolute top-2 right-2 bg-white/95 backdrop-blur-xs text-[#184C3A] font-semibold text-[11px] px-2 py-0.5 rounded border border-[#E4E5DF] shadow-xs">
                  Stok: 12 pcs
                </span>
</div>
<h3 class="text-[15px] font-semibold text-[#1C201D] line-clamp-1 mb-1">Putu Ayu</h3>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#F1EFE9] mt-2">
<span class="text-[17px] font-bold text-[#184C3A]">Rp3.000</span>
<button class="px-3.5 py-1.5 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-[9px] text-xs font-semibold tracking-wide flex items-center gap-1 active:scale-95 transition-all" onclick="addToCart('p1', 'Putu Ayu', 3000, 12)" type="button">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>Tambah</span>
</button>
</div>
</div>
<!-- Produk 2: Risoles -->
<div class="product-card bg-white p-3.5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between hover:border-[#184C3A]/50 transition-all" data-name="risoles">
<div>
<div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#F1EFE9] mb-3">
<img alt="Risoles Gurih" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDFpV3LZ1n1g4BrqYbhlHJ-PkII-JHME0Eq7dWiCuoKr5-YXGIxSNkXS2m9WPJOlIj-nAJk4rmoof8Qm8cke-a0kwsXdfO2jMZGjRHnXLN9aiulySjjnUMBZmOX-N16GLC_nNpdITJfkAmPESxdWV995evQKoy1NbUOilxwvNjlJh8YxdG3hyHN3-Luq0XgpRn5AF4KRNpjBlmJV_51Z1chCmALD-Kr-pzqJVs3xi_C">
<span class="absolute top-2 right-2 bg-white/95 backdrop-blur-xs text-[#184C3A] font-semibold text-[11px] px-2 py-0.5 rounded border border-[#E4E5DF] shadow-xs">
                  Stok: 16 pcs
                </span>
</div>
<h3 class="text-[15px] font-semibold text-[#1C201D] line-clamp-1 mb-1">Risoles</h3>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#F1EFE9] mt-2">
<span class="text-[17px] font-bold text-[#184C3A]">Rp4.000</span>
<button class="px-3.5 py-1.5 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-[9px] text-xs font-semibold tracking-wide flex items-center gap-1 active:scale-95 transition-all" onclick="addToCart('p2', 'Risoles', 4000, 16)" type="button">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>Tambah</span>
</button>
</div>
</div>
<!-- Produk 3: Pastel -->
<div class="product-card bg-white p-3.5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between hover:border-[#184C3A]/50 transition-all" data-name="pastel">
<div>
<div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#F1EFE9] mb-3">
<img alt="Pastel Renyah" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBZUNCpAuAWSQVukoQ95DavsNZ-GsAxPL_gdPUYE0novqigGeW9H1cih8f_xmD-NFJUeSBfxs1MOpLUrrG75jworcGf_8PAL7gaNimTSHfVg8aMvkZwBMFiFzKAkiauQfNMSar4-hluNjSCceP_11HsH9pRdCOtL7vYzJ0W4OZ_vR-_F11QnpFKqCvWS5KCDp6vNVzDBZbuiOMoXoe62ftOyAd64G4DdhVQSfVe9yvv">
<span class="absolute top-2 right-2 bg-white/95 backdrop-blur-xs text-[#184C3A] font-semibold text-[11px] px-2 py-0.5 rounded border border-[#E4E5DF] shadow-xs">
                  Stok: 9 pcs
                </span>
</div>
<h3 class="text-[15px] font-semibold text-[#1C201D] line-clamp-1 mb-1">Pastel</h3>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#F1EFE9] mt-2">
<span class="text-[17px] font-bold text-[#184C3A]">Rp3.500</span>
<button class="px-3.5 py-1.5 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-[9px] text-xs font-semibold tracking-wide flex items-center gap-1 active:scale-95 transition-all" onclick="addToCart('p3', 'Pastel', 3500, 9)" type="button">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>Tambah</span>
</button>
</div>
</div>
<!-- Produk 4: Roti Goreng -->
<div class="product-card bg-white p-3.5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between hover:border-[#184C3A]/50 transition-all" data-name="roti goreng">
<div>
<div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#F1EFE9] mb-3">
<img alt="Roti Goreng" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBGuELnhzUQ0uOME84v8nPaCYx4iV5Qp6z7Tq2rmUBI1-lcIeK5fIEo0K8GqErekOAjUyAZ_cFKKFC-LKbCLubHN6JiKbMcaM8Vbbd79Cr7UQmDbuk55X1jlnYqbkPrx6L7v6fJSY8acQcII_4oAR6Sw2ZNH_svzl99Qw8I4NsyJeADEv5F0OtXPs9Tlyfv3Y8GomeQoQp19-oscblKtYinblxvT3GzNecRBhd3SnSh">
<span class="absolute top-2 right-2 bg-white/95 backdrop-blur-xs text-[#184C3A] font-semibold text-[11px] px-2 py-0.5 rounded border border-[#E4E5DF] shadow-xs">
                  Stok: 14 pcs
                </span>
</div>
<h3 class="text-[15px] font-semibold text-[#1C201D] line-clamp-1 mb-1">Roti Goreng</h3>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#F1EFE9] mt-2">
<span class="text-[17px] font-bold text-[#184C3A]">Rp4.000</span>
<button class="px-3.5 py-1.5 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-[9px] text-xs font-semibold tracking-wide flex items-center gap-1 active:scale-95 transition-all" onclick="addToCart('p4', 'Roti Goreng', 4000, 14)" type="button">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>Tambah</span>
</button>
</div>
</div>
<!-- Produk 5: Gabin Fla -->
<div class="product-card bg-white p-3.5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between hover:border-[#184C3A]/50 transition-all" data-name="gabin fla">
<div>
<div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#F1EFE9] mb-3">
<img alt="Kue Gabin Fla" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAU46528jKbe09mHZ4E0XFCfowjumYTPKHoDHcPay8ZXZaMVgh06QGaokuVHHd6FgBjA7npL4H5xjG2bJpVUBGrk0I6tSKFZbTD05jWLKar5ZmFxf9FrOWhg8Y86w6Zi4nf4AO6E72u5PNadTJLQsxjadZpE4O5lHeeeM-m1zoygQRlfEk5WkL_jIlRLa6jK9sbHnqqgv-g-WJaiInHWI85eyycvUlg53piv4woD500">
<span class="absolute top-2 right-2 bg-white/95 backdrop-blur-xs text-[#184C3A] font-semibold text-[11px] px-2 py-0.5 rounded border border-[#E4E5DF] shadow-xs">
                  Stok: 8 pcs
                </span>
</div>
<h3 class="text-[15px] font-semibold text-[#1C201D] line-clamp-1 mb-1">Gabin Fla</h3>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#F1EFE9] mt-2">
<span class="text-[17px] font-bold text-[#184C3A]">Rp4.000</span>
<button class="px-3.5 py-1.5 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-[9px] text-xs font-semibold tracking-wide flex items-center gap-1 active:scale-95 transition-all" onclick="addToCart('p5', 'Gabin Fla', 4000, 8)" type="button">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>Tambah</span>
</button>
</div>
</div>
<!-- Produk 6: Nona Manis -->
<div class="product-card bg-white p-3.5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between hover:border-[#184C3A]/50 transition-all" data-name="nona manis">
<div>
<div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#F1EFE9] mb-3">
<img alt="Kue Nona Manis" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD5xanjLl7cA4ybl-84KeM-mzeaF1q-t_420_N3pcOK8kLmx3cu4wLLo-U5Gh6JewmVXwYZR2huVwyVLfnvNuozWVPs5phJpbtYTv0cY5RmYHsQRnmwyw_dT6tCQsTAc1pYqkjlGOCbyrYY7L-n9geaR719zK1IsocH90VKGqjbfg62lZNjs0CmdO3cV2pt3h_YRQkNaq9f5R6C_YT-eyYfxIi8m0fqxRIIxRAPesRr">
<span class="absolute top-2 right-2 bg-white/95 backdrop-blur-xs text-[#184C3A] font-semibold text-[11px] px-2 py-0.5 rounded border border-[#E4E5DF] shadow-xs">
                  Stok: 10 pcs
                </span>
</div>
<h3 class="text-[15px] font-semibold text-[#1C201D] line-clamp-1 mb-1">Nona Manis</h3>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#F1EFE9] mt-2">
<span class="text-[17px] font-bold text-[#184C3A]">Rp3.000</span>
<button class="px-3.5 py-1.5 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-[9px] text-xs font-semibold tracking-wide flex items-center gap-1 active:scale-95 transition-all" onclick="addToCart('p6', 'Nona Manis', 3000, 10)" type="button">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>Tambah</span>
</button>
</div>
</div>
</div>
</section>
<!-- KOLOM KANAN: PANEL TRANSAKSI (~35%) -->
<aside class="col-span-12 lg:col-span-5 xl:col-span-4 sticky top-24">
<div class="bg-white rounded-xl border border-[#E4E5DF] p-5 shadow-[0_1px_4px_rgba(0,0,0,0.03)] flex flex-col gap-4">
<!-- Header Panel Transaksi -->
<div class="flex items-center justify-between pb-3 border-b border-[#E4E5DF]">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[#184C3A] text-[20px]">shopping_cart</span>
<h2 class="text-base font-bold text-[#1C201D]">Transaksi Saat Ini</h2>
</div>
<button class="text-xs text-[#87918A] hover:text-red-600 transition-colors font-medium flex items-center gap-1" onclick="clearCart()" type="button">
<span class="material-symbols-outlined text-[14px]">delete_sweep</span>
<span>Kosongkan</span>
</button>
</div>
<!-- Daftar Produk Terpilih (Keranjang) -->
<div class="flex flex-col gap-2.5 max-h-[260px] overflow-y-auto pr-0.5" id="cartItemList"><div class="p-2.5 bg-[#FCFBF7] rounded-lg border border-[#E4E5DF] flex flex-col gap-1.5">
            <!-- Baris 1: Nama Produk & Ikon Hapus -->
            <div class="flex items-center justify-between">
              <span class="text-[13px] font-semibold text-[#1C201D] truncate pr-2">Putu Ayu</span>
              <button type="button" onclick="removeItem('p1')" class="text-[#87918A] hover:text-red-600 transition-colors p-0.5">
                <span class="material-symbols-outlined text-[16px]">delete</span>
              </button>
            </div>
            <!-- Baris 2: Harga Satuan -->
            <div class="text-[11px] text-[#5D6660]">
              Rp3.000 / pcs
            </div>
            <!-- Baris 3: Stepper [-] qty [+] & Subtotal -->
            <div class="flex items-center justify-between pt-1">
              <div class="flex items-center border border-[#E4E5DF] rounded bg-white overflow-hidden">
                <button type="button" onclick="updateQty('p1', -1)" class="w-6 h-6 flex items-center justify-center hover:bg-[#F1EFE9] text-[#1C201D] transition-colors text-xs font-bold leading-none">−</button>
                <span class="w-7 text-center text-xs font-semibold text-[#1C201D]">3</span>
                <button type="button" onclick="updateQty('p1', 1)" class="w-6 h-6 flex items-center justify-center hover:bg-[#F1EFE9] text-[#1C201D] transition-colors text-xs font-bold leading-none">+</button>
              </div>
              <span class="text-xs font-bold text-[#184C3A]">Rp9.000</span>
            </div>
          </div><div class="p-2.5 bg-[#FCFBF7] rounded-lg border border-[#E4E5DF] flex flex-col gap-1.5">
            <!-- Baris 1: Nama Produk & Ikon Hapus -->
            <div class="flex items-center justify-between">
              <span class="text-[13px] font-semibold text-[#1C201D] truncate pr-2">Risoles</span>
              <button type="button" onclick="removeItem('p2')" class="text-[#87918A] hover:text-red-600 transition-colors p-0.5">
                <span class="material-symbols-outlined text-[16px]">delete</span>
              </button>
            </div>
            <!-- Baris 2: Harga Satuan -->
            <div class="text-[11px] text-[#5D6660]">
              Rp4.000 / pcs
            </div>
            <!-- Baris 3: Stepper [-] qty [+] & Subtotal -->
            <div class="flex items-center justify-between pt-1">
              <div class="flex items-center border border-[#E4E5DF] rounded bg-white overflow-hidden">
                <button type="button" onclick="updateQty('p2', -1)" class="w-6 h-6 flex items-center justify-center hover:bg-[#F1EFE9] text-[#1C201D] transition-colors text-xs font-bold leading-none">−</button>
                <span class="w-7 text-center text-xs font-semibold text-[#1C201D]">1</span>
                <button type="button" onclick="updateQty('p2', 1)" class="w-6 h-6 flex items-center justify-center hover:bg-[#F1EFE9] text-[#1C201D] transition-colors text-xs font-bold leading-none">+</button>
              </div>
              <span class="text-xs font-bold text-[#184C3A]">Rp4.000</span>
            </div>
          </div></div>
<!-- Ringkasan Total -->
<div class="pt-3 border-t border-[#E4E5DF] flex flex-col gap-1.5">
<div class="flex items-center justify-between text-xs text-[#5D6660]">
<span>Jumlah Produk</span>
<span class="font-semibold text-[#1C201D]" id="summaryTotalQty">4 pcs</span>
</div>
<div class="flex items-baseline justify-between mt-1">
<span class="text-sm font-semibold text-[#1C201D]">Total Pembayaran</span>
<span class="text-[28px] font-bold text-[#184C3A] leading-none" id="summaryTotalPrice">Rp13.000</span>
</div>
</div>
<!-- Metode Pembayaran -->
<div class="pt-3 border-t border-[#E4E5DF] flex flex-col gap-3">
<label class="text-xs font-semibold text-[#5D6660] uppercase tracking-wider">Metode Pembayaran</label>
<div class="grid grid-cols-2 gap-2">
<button class="py-2 px-3 rounded-lg border text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#184C3A] border-[#184C3A] text-white shadow-xs" id="btnPayCash" onclick="setPaymentMethod('cash')" type="button">
<span class="material-symbols-outlined text-[16px]">payments</span>
<span>Tunai</span>
</button>
<button class="py-2 px-3 rounded-lg border text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#FCFBF7] border-[#E4E5DF] text-[#5D6660] hover:text-[#1C201D]" id="btnPayQris" onclick="setPaymentMethod('qris')" type="button">
<span class="material-symbols-outlined text-[16px]">qr_code_2</span>
<span>QRIS Statis</span>
</button>
</div>
<!-- Area Khusus QRIS Statis (Ditampilkan jika QRIS aktif) -->
<div class="hidden p-3 bg-[#FCFBF7] border border-[#E4E5DF] rounded-lg flex flex-col items-center text-center gap-2" id="qrisSection">
<div class="w-32 h-32 bg-white p-1.5 border border-[#E4E5DF] rounded-md flex items-center justify-center shadow-xs">
<!-- SVG QR Code Statis Bersih -->
<svg class="w-full h-full text-[#184C3A]" fill="currentColor" viewBox="0 0 100 100">
<path d="M10 10h30v30h-30z m5 5v20h20v-20z M60 10h30v30h-30z m5 5v20h20v-20z M10 60h30v30h-30z m5 5v20h20v-20z M20 20h10v10h-10z M70 20h10v10h-10z M20 70h10v10h-10z M45 10h10v15h-10z M45 35h10v20h-10z M60 45h15v10h-15z M10 45h20v10h-20z M60 60h10v10h-10z M75 60h15v10h-15z M60 75h10v15h-10z M75 80h15v10h-15z M45 65h10v25h-10z"></path>
</svg>
</div>
<p class="text-[11px] text-[#5D6660] leading-snug">
                Pastikan pembayaran QRIS telah diterima sebelum menyimpan transaksi.
              </p>
</div>
<!-- Formulir Pembayaran (Uang Pembeli & Kembalian) -->
<div class="flex flex-col gap-2">
<label class="text-xs font-semibold text-[#1C201D]" for="buyerCashInput">Uang Pembeli (Rp)</label>
<div class="relative">
<span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#5D6660]">Rp</span>
<input class="w-full pl-9 pr-3 py-2 bg-[#FCFBF7] border border-[#E4E5DF] rounded-lg text-sm font-bold text-[#1C201D] focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] transition-all" id="buyerCashInput" oninput="calculateChange()" step="1000" type="number" value="20000">
</div>
<!-- 4 Tombol Cepat -->
<div class="grid grid-cols-4 gap-1.5 pt-0.5">
<button class="py-1 px-1 bg-[#FCFBF7] hover:bg-[#F1EFE9] border border-[#E4E5DF] rounded text-[11px] font-semibold text-[#1C201D] transition-all" onclick="setQuickCash('exact')" type="button">Uang Pas</button>
<button class="py-1 px-1 bg-[#FCFBF7] hover:bg-[#F1EFE9] border border-[#E4E5DF] rounded text-[11px] font-semibold text-[#1C201D] transition-all" onclick="setQuickCash(20000)" type="button">Rp20.000</button>
<button class="py-1 px-1 bg-[#FCFBF7] hover:bg-[#F1EFE9] border border-[#E4E5DF] rounded text-[11px] font-semibold text-[#1C201D] transition-all" onclick="setQuickCash(50000)" type="button">Rp50.000</button>
<button class="py-1 px-1 bg-[#FCFBF7] hover:bg-[#F1EFE9] border border-[#E4E5DF] rounded text-[11px] font-semibold text-[#1C201D] transition-all" onclick="setQuickCash(100000)" type="button">Rp100.000</button>
</div>
<!-- Baris Kembalian -->
<div class="p-2.5 bg-[#FCFBF7] border border-[#E4E5DF] rounded-lg flex flex-col gap-0.5 mt-1">
<div class="flex items-center justify-between text-xs">
<span class="font-medium text-[#5D6660]">Kembalian:</span>
<span class="font-bold text-sm text-[#C47A35]" id="displayChange">Rp7.000</span>
</div>
<span class="text-[11px] text-[#184C3A] font-medium" id="changeNote">Uang pembayaran mencukupi.</span>
</div>
</div>
</div>
<!-- Tombol Aksi Utama -->
<button class="w-full py-3 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-xl text-sm font-bold flex items-center justify-center gap-2 shadow-sm active:scale-[0.99] transition-all" onclick="saveTransaction()" type="button">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
<span>Simpan Transaksi</span>
</button>
</div>
</aside>
</div>
<!-- TRANSAKSI HARI INI (RINGKASAN TABEL RIWAYAT DI BAWAH) -->
<section class="w-full bg-white rounded-xl border border-[#E4E5DF] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] mt-2">
<div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E4E5DF]">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[#184C3A] text-[20px]">receipt_long</span>
<h2 class="text-base font-bold text-[#1C201D]">Transaksi Hari Ini</h2>
</div>
<span class="text-xs text-[#5D6660] font-medium">Diperbarui secara lokal</span>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left text-xs text-[#1C201D]">
<thead>
<tr class="border-b border-[#E4E5DF] text-[#5D6660] uppercase tracking-wider text-[11px] font-semibold">
<th class="py-2.5 px-3">No. Transaksi</th>
<th class="py-2.5 px-3">Waktu</th>
<th class="py-2.5 px-3">Jumlah Produk</th>
<th class="py-2.5 px-3">Metode</th>
<th class="py-2.5 px-3 text-right">Total</th>
<th class="py-2.5 px-3 text-center">Status</th>
</tr>
</thead>
<tbody class="divide-y divide-[#F1EFE9]" id="todayTrxBody">
<tr class="hover:bg-[#FCFBF7] transition-colors">
<td class="py-2.5 px-3 font-semibold text-[#184C3A]">#TRX-001</td>
<td class="py-2.5 px-3 text-[#5D6660]">09.15 WITA</td>
<td class="py-2.5 px-3">5 pcs</td>
<td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded bg-[#F1EFE9] text-[#1C201D] font-medium">Tunai</span></td>
<td class="py-2.5 px-3 text-right font-bold text-[#1C201D]">Rp18.000</td>
<td class="py-2.5 px-3 text-center"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Selesai</span></td>
</tr>
<tr class="hover:bg-[#FCFBF7] transition-colors">
<td class="py-2.5 px-3 font-semibold text-[#184C3A]">#TRX-002</td>
<td class="py-2.5 px-3 text-[#5D6660]">09.42 WITA</td>
<td class="py-2.5 px-3">2 pcs</td>
<td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded bg-[#F1EFE9] text-[#1C201D] font-medium">QRIS</span></td>
<td class="py-2.5 px-3 text-right font-bold text-[#1C201D]">Rp8.000</td>
<td class="py-2.5 px-3 text-center"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Selesai</span></td>
</tr>
</tbody>
</table>
</div>
</section>
</main>
<!-- LOGIC SCRIPT -->
<script src="../assets/js/pages/kasir-penjualan.js"></script>

<?php
$activePage = 'penjualan';
require __DIR__ . '/partials/navbar.php';
?>
</body>
</html>