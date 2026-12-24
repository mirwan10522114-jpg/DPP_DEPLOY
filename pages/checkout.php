<?php

declare(strict_types=1);

$pageTitle = 'Ringkasan Konsultasi & Penawaran Harga WhatsApp | Dunia Pool & Pond';
$activeNav = 'produk';
$showPreFooterCta = false;
$metaDescription = 'Ringkasan item pilihan dari Katalog Dunia Pool & Pond untuk konsultasi dan permintaan penawaran harga resmi langsung via WhatsApp tanpa pembayaran otomatis di website.';
$pageCanonical = 'https://www.duniapoolandpond.my.id/checkout';
$pageRobots = 'noindex, follow';
$pageSchemas = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Ringkasan Konsultasi & Penawaran Harga WhatsApp',
        'description' => $metaDescription,
        'url' => $pageCanonical,
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => 'Dunia Pool & Pond',
            'url' => 'https://www.duniapoolandpond.my.id/',
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => 'https://www.duniapoolandpond.my.id/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Katalog Produk', 'item' => 'https://www.duniapoolandpond.my.id/produk'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Ringkasan Konsultasi', 'item' => $pageCanonical],
        ],
    ],
];

$metaCatalog = get_meta_catalog_items();
$catalogJson = json_encode($metaCatalog, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$defaultWaCatalog = dpp_wa_catalog_url('Halo Dunia Pool & Pond, saya ingin berkonsultasi dan menanyakan penawaran harga resmi untuk peralatan atau layanan kolam renang.');
$defaultWaTech = dpp_wa_url('Halo Dunia Pool & Pond, saya ingin berkonsultasi dan menanyakan penawaran harga resmi untuk peralatan atau layanan kolam renang.');

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<main class="flex-grow bg-cream-50" id="main-content">
    <!-- Compact Architectural Header Band (No Em Dash, No Pill Badge Cliché) -->
    <section class="bg-navy-900 text-white border-b border-white/10">
        <div class="max-w-[1260px] mx-auto px-5 sm:px-8 lg:px-10 py-10 sm:py-12">
            <nav aria-label="Breadcrumb" class="mb-3 -my-2 text-xs text-white/75">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a class="inline-flex items-center min-h-[44px] hover:text-gold-400 transition-colors" href="<?= e(app_url('/')) ?>" data-i18n-en="Home" data-i18n-id="Beranda">Beranda</a></li>
                    <li aria-hidden="true" class="text-white/40">/</li>
                    <li><a class="inline-flex items-center min-h-[44px] hover:text-gold-400 transition-colors" href="<?= e(app_url('/produk')) ?>" data-i18n-en="Product Catalog" data-i18n-id="Katalog Produk">Katalog Produk</a></li>
                    <li aria-hidden="true" class="text-white/40">/</li>
                    <li aria-current="page" class="inline-flex items-center min-h-[44px] text-gold-400 font-medium" data-i18n-en="Consultation Summary" data-i18n-id="Ringkasan Konsultasi">Ringkasan Konsultasi</li>
                </ol>
            </nav>

            <div class="max-w-3xl space-y-3">
                <p
                    class="text-gold-400 text-xs font-bold uppercase tracking-[0.14em]"
                    data-i18n-en="OFFICIAL WHATSAPP CONSULTATION &amp; QUOTE"
                    data-i18n-id="KONSULTASI &amp; PENAWARAN HARGA RESMI WHATSAPP"
                >
                    KONSULTASI &amp; PENAWARAN HARGA RESMI WHATSAPP
                </p>
                <h1
                    class="font-display font-semibold text-2xl sm:text-4xl text-white leading-tight"
                    data-i18n-en="Selected Items &amp; Direct WhatsApp Quote Summary"
                    data-i18n-id="Ringkasan Item Pilihan &amp; Konsultasi Harga via WhatsApp"
                >
                    Ringkasan Item Pilihan &amp; Konsultasi Harga via WhatsApp
                </h1>
                <p
                    class="text-sm sm:text-[15px] text-white/80 leading-relaxed"
                    data-i18n-en="Actual pricing depends on brand, specifications, and pool requirements. No automatic payment is processed on this website; consultation and official price quotes are handled directly via WhatsApp."
                    data-i18n-id="Harga asli menyesuaikan merek, spesifikasi, dan kebutuhan kolam. Tidak ada pembayaran otomatis di website; konsultasi dan penawaran harga resmi dilakukan langsung via WhatsApp."
                >
                    Harga asli menyesuaikan merek, spesifikasi, dan kebutuhan kolam. Tidak ada pembayaran otomatis di website; konsultasi dan penawaran harga resmi dilakukan langsung via WhatsApp.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Checkout Consultation Content -->
    <section class="py-10 sm:py-14">
        <div class="max-w-[1260px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left Column (7 cols): Item List + Unknown Notice + Empty Consultation + Optional Brief -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Selected Items Container (Hidden when empty) -->
                    <div class="hidden bg-white border border-[#E5DFD3] rounded-2xl shadow-card-soft overflow-hidden" id="checkoutItemsPanel">
                        <div class="px-5 sm:px-6 py-4 border-b border-[#EFECE5] flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="font-display text-xl font-semibold text-navy-900" data-i18n-en="Selected Catalog Items" data-i18n-id="Daftar Item Pilihan Anda">Daftar Item Pilihan Anda</h2>
                                <p class="text-xs text-[#4A5668] mt-0.5" id="checkoutItemsMeta">0 item dipilih</p>
                            </div>
                            <button
                                class="inline-flex items-center justify-center min-h-[44px] px-3.5 rounded-md border border-[#D8D0C0] bg-cream-50 hover:bg-cream-100 text-xs font-semibold text-navy-900 transition-colors"
                                id="clearAllItemsBtn"
                                type="button"
                                data-i18n-en="Clear List"
                                data-i18n-id="Kosongkan Daftar"
                            >
                                Kosongkan Daftar
                            </button>
                        </div>

                        <!-- Coupon Banner if ?coupon=... present -->
                        <div class="hidden px-5 sm:px-6 py-3 bg-[#FCF9F2] border-b border-[#EADAB8] text-xs text-navy-900 flex items-center justify-between gap-2" id="checkoutCouponBanner">
                            <span>
                                <strong class="text-[#8A621F]">Kode Referensi / Kupon:</strong>
                                <code class="ml-1.5 px-2 py-0.5 rounded bg-white border border-[#E6DFD1] font-mono text-xs font-bold text-navy-900" id="checkoutCouponCode"></code>
                            </span>
                            <span class="text-[#4A5668]">Akan disertakan di pesan WhatsApp</span>
                        </div>

                        <!-- Dynamic Item Rows -->
                        <ul class="divide-y divide-[#EFECE5]" id="checkoutItemsList"></ul>

                        <!-- Unrecognized IDs Notice (only if unknown IDs were passed in query string) -->
                        <div class="hidden px-5 sm:px-6 py-4 bg-[#FFFBEB] border-t border-[#FDE68A] text-xs text-[#78350F] space-y-1.5" id="checkoutUnknownBox" role="status">
                            <p class="font-bold">Catatan Kode Katalog Tambahan:</p>
                            <p id="checkoutUnknownText"></p>
                        </div>
                    </div>

                    <!-- Empty State Consultation Card (Shown by default when no products param or list cleared) -->
                    <div class="bg-white border border-[#E5DFD3] rounded-2xl p-6 sm:p-8 shadow-card-soft space-y-5" id="checkoutEmptyPanel">
                        <div class="space-y-2">
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#8A621F]" data-i18n-en="CONSULTATION READY" data-i18n-id="SIAP KONSULTASI">SIAP KONSULTASI</p>
                            <h2 class="font-display text-2xl font-semibold text-navy-900" data-i18n-en="No Catalog Items Selected Yet" data-i18n-id="Belum Ada Item Katalog yang Dipilih">Belum Ada Item Katalog yang Dipilih</h2>
                            <p class="text-sm text-[#4A5668] leading-relaxed" data-i18n-en="Browse our 11 equipment categories or pick items from the quick catalog selector below to build a WhatsApp consultation summary, or chat directly with our team." data-i18n-id="Anda dapat memilih peralatan pada halaman Katalog Produk, menambahkan item lewat daftar cepat di bawah, atau langsung menghubungi tim kami melalui WhatsApp untuk konsultasi dan penawaran harga resmi.">
                                Anda dapat memilih peralatan pada halaman Katalog Produk, menambahkan item lewat daftar cepat di bawah, atau langsung menghubungi tim kami melalui WhatsApp untuk konsultasi dan penawaran harga resmi.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row flex-wrap gap-3 pt-1">
                            <a
                                class="inline-flex items-center justify-center gap-2 bg-navy-900 hover:bg-navy-700 text-white font-semibold text-xs sm:text-sm px-5 min-h-[48px] rounded-md transition-colors"
                                href="<?= e(app_url('/produk')) ?>"
                            >
                                <span data-i18n-en="Browse Product Catalog" data-i18n-id="Pilih Produk di Katalog">Pilih Produk di Katalog</span>
                            </a>
                            <a
                                class="inline-flex items-center justify-center gap-2 bg-gold-400 hover:bg-gold-300 text-navy-950 font-semibold text-xs sm:text-sm px-5 min-h-[48px] rounded-md transition-colors"
                                data-wa-track="empty_catalog_wa"
                                href="<?= e($defaultWaCatalog) ?>"
                                rel="noopener noreferrer"
                                target="_blank"
                            >
                                <span>Chat WhatsApp: 0812-2324-4631</span>
                                <?= render_icon('whatsapp-chat', 'w-4 h-4 shrink-0') ?>
                            </a>
                            <a
                                class="inline-flex items-center justify-center gap-2 bg-cream-50 hover:bg-cream-100 border border-[#D8D0C0] text-navy-900 font-semibold text-xs sm:text-sm px-5 min-h-[48px] rounded-md transition-colors"
                                data-wa-track="empty_tech_wa"
                                href="<?= e($defaultWaTech) ?>"
                                rel="noopener noreferrer"
                                target="_blank"
                            >
                                <span>Chat WhatsApp: 0821-1807-5560</span>
                                <?= render_icon('whatsapp-chat', 'w-4 h-4 shrink-0') ?>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Catalog Item Adder (All 21 Official Meta IDs so users can add/adjust directly) -->
                    <div class="bg-white border border-[#E5DFD3] rounded-2xl p-5 sm:p-6 shadow-card-soft space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                            <div>
                                <h2 class="font-display text-lg sm:text-xl font-semibold text-navy-900" data-i18n-en="Add Another Product or Service" data-i18n-id="Tambah Item Produk atau Layanan Lain">Tambah Item Produk atau Layanan Lain</h2>
                                <p class="text-xs text-[#4A5668] mt-0.5" data-i18n-en="Pick any item from our 21 official Meta catalog entries to include in your WhatsApp inquiry." data-i18n-id="Pilih item dari 21 kode katalog resmi untuk ditambahkan ke ringkasan konsultasi WhatsApp Anda.">
                                    Pilih item dari 21 kode katalog resmi untuk ditambahkan ke ringkasan konsultasi WhatsApp Anda.
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="flex-1">
                                <label class="sr-only" for="quickAddSelect">Pilih produk atau layanan katalog</label>
                                <select class="w-full min-h-[44px] pl-3.5 pr-9 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900 truncate" id="quickAddSelect">
                                    <optgroup label="Produk Fisik (DPP-PROD-01 s.d. DPP-PROD-12)">
                                        <?php foreach ($metaCatalog as $item): ?>
                                            <?php if ($item['type'] === 'Produk Fisik'): ?>
                                                <option value="<?= e($item['id']) ?>"><?= e($item['id']) ?> - <?= e($item['name']) ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <optgroup label="Layanan &amp; Jasa (DPP-JASA-01 s.d. DPP-JASA-09)">
                                        <?php foreach ($metaCatalog as $item): ?>
                                            <?php if ($item['type'] !== 'Produk Fisik'): ?>
                                                <option value="<?= e($item['id']) ?>"><?= e($item['id']) ?> - <?= e($item['name']) ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </optgroup>
                                </select>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <label class="sr-only" for="quickAddQty">Jumlah unit</label>
                                <input
                                    aria-label="Jumlah unit"
                                    class="w-20 min-h-[44px] px-3 rounded-lg border border-[#C9D0DC] bg-white text-sm text-center font-semibold text-navy-900 focus:border-navy-900 focus:ring-navy-900"
                                    id="quickAddQty"
                                    max="999"
                                    min="1"
                                    type="number"
                                    value="1"
                                />
                                <button
                                    class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-lg bg-navy-900 hover:bg-navy-700 text-white text-xs sm:text-sm font-semibold transition-colors shrink-0"
                                    id="quickAddBtn"
                                    type="button"
                                >
                                    + Tambah Item
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Optional Customer Context Fields (Improves Quote Accuracy, Never Blocks WhatsApp Click) -->
                    <div class="bg-white border border-[#E5DFD3] rounded-2xl p-5 sm:p-6 shadow-card-soft space-y-4">
                        <div>
                            <h2 class="font-display text-lg sm:text-xl font-semibold text-navy-900" data-i18n-en="Additional Details (Optional)" data-i18n-id="Detail Tambahan untuk Penawaran (Opsional)">Detail Tambahan untuk Penawaran (Opsional)</h2>
                            <p class="text-xs text-[#4A5668] mt-0.5" data-i18n-en="Fill in your name, city, or pool specifications if you want them automatically included in the WhatsApp message." data-i18n-id="Boleh dikosongkan. Jika diisi, data ini otomatis masuk ke pesan WhatsApp agar tim lebih cepat menyiapkan penawaran harga resmi.">
                                Boleh dikosongkan. Jika diisi, data ini otomatis masuk ke pesan WhatsApp agar tim lebih cepat menyiapkan penawaran harga resmi.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-navy-900 mb-1.5" for="coName">Nama Anda (Opsional)</label>
                                <input
                                    autocomplete="name"
                                    class="w-full min-h-[44px] px-3.5 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900"
                                    id="coName"
                                    placeholder="Masukkan nama Anda"
                                    type="text"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-navy-900 mb-1.5" for="coCity">Kota / Lokasi Proyek (Opsional)</label>
                                <input
                                    class="w-full min-h-[44px] px-3.5 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900"
                                    id="coCity"
                                    placeholder="Misal: Bandung, Padalarang, Jakarta"
                                    type="text"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-navy-900 mb-1.5" for="coNotes">Catatan Spesifikasi / Ukuran Kolam / Merek (Opsional)</label>
                            <textarea
                                class="w-full px-3.5 py-2.5 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900"
                                id="coNotes"
                                placeholder="Misal: pompa 1 HP merek Hayward, ukuran kolam 7m x 3m, atau butuh pengiriman luar kota..."
                                rows="3"
                            ></textarea>
                        </div>
                    </div>
                </div>

                <!-- Right Column (5 cols, sticky): Official WhatsApp Consultation Summary Box -->
                <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-5">
                    <div class="bg-navy-900 text-white rounded-2xl border border-gold-400/35 p-6 sm:p-7 shadow-card-hover space-y-5">
                        <div class="space-y-1.5 pb-4 border-b border-white/15">
                            <p class="text-gold-400 text-[11px] font-bold uppercase tracking-[0.14em]">TANPA PAYMENT GATEWAY</p>
                            <h2 class="font-display text-2xl font-semibold text-white">Ringkasan Konsultasi</h2>
                        </div>

                        <!-- Mandatory Clear Business Notice -->
                        <div class="rounded-xl bg-white/[0.06] border border-gold-400/35 p-4 text-xs sm:text-[13px] text-white/90 leading-relaxed">
                            Harga asli menyesuaikan merek, spesifikasi, dan kebutuhan kolam. Tidak ada pembayaran otomatis di website; konsultasi dan penawaran harga resmi dilakukan langsung via WhatsApp.
                        </div>

                        <!-- Summary Key-Value Rows -->
                        <dl class="space-y-3 text-xs sm:text-sm">
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-white/75">Jumlah Item Dipilih</dt>
                                <dd class="font-semibold text-white" id="summaryItemCount">0 item (0 unit)</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-white/75">Harga Resmi</dt>
                                <dd class="font-semibold text-gold-400">Konsultasi via WhatsApp</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-white/75">Pembayaran Website</dt>
                                <dd class="font-semibold text-white">Tidak Ada (Konfirmasi Langsung)</dd>
                            </div>
                            <div class="hidden flex items-center justify-between gap-3" id="summaryCouponRow">
                                <dt class="text-white/75">Kode Referensi</dt>
                                <dd class="font-mono font-semibold text-gold-300" id="summaryCouponVal"></dd>
                            </div>
                        </dl>

                        <!-- Primary WhatsApp CTA (6281223244631 per Meta Commerce flow) -->
                        <div class="pt-2 space-y-3">
                            <a
                                class="w-full inline-flex items-center justify-center gap-2.5 bg-gold-400 hover:bg-gold-300 active:bg-gold-500 text-navy-950 font-bold text-sm px-5 min-h-[50px] rounded-lg shadow-md transition-colors text-center"
                                data-wa-track="primary_checkout_wa"
                                href="<?= e($defaultWaCatalog) ?>"
                                id="primaryWaCheckoutBtn"
                                rel="noopener noreferrer"
                                target="_blank"
                            >
                                <span>Konsultasi &amp; Tanyakan Harga via WhatsApp</span>
                                <?= render_icon('whatsapp-chat', 'w-4 h-4 shrink-0') ?>
                            </a>

                            <a
                                class="w-full inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/15 border border-white/25 hover:border-gold-400 text-white font-semibold text-xs sm:text-sm px-4 min-h-[44px] rounded-lg transition-colors text-center"
                                data-wa-track="secondary_tech_wa"
                                href="<?= e($defaultWaTech) ?>"
                                id="secondaryWaCheckoutBtn"
                                rel="noopener noreferrer"
                                target="_blank"
                            >
                                <span>Alternatif WhatsApp Teknis: 0821-1807-5560</span>
                                <?= render_icon('whatsapp-chat', 'w-4 h-4 text-gold-400 shrink-0') ?>
                            </a>

                            <button
                                class="w-full inline-flex items-center justify-center gap-2 bg-transparent hover:bg-white/10 border border-white/20 text-white/90 font-medium text-xs px-4 min-h-[44px] rounded-lg transition-colors"
                                id="copySummaryBtn"
                                type="button"
                            >
                                Salin Ringkasan Konsultasi
                            </button>

                            <p class="hidden text-xs text-[#6CE9A6] font-semibold text-center" id="copySummaryAlert" role="status">
                                Ringkasan konsultasi berhasil disalin ke papan klip.
                            </p>
                        </div>

                        <!-- Live WhatsApp Message Preview -->
                        <div class="pt-3 border-t border-white/15 space-y-2">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-white/70">Pratinjau Pesan WhatsApp:</p>
                            <pre class="text-[11.5px] leading-relaxed text-white/85 bg-navy-950/80 border border-white/10 rounded-lg p-3.5 whitespace-pre-wrap break-words font-sans max-h-48 overflow-y-auto" id="waPreviewText"></pre>
                        </div>
                    </div>

                    <!-- Official Contacts & Links Card -->
                    <div class="bg-white border border-[#E5DFD3] rounded-2xl p-5 text-xs text-[#4A5668] space-y-2.5 shadow-card-soft">
                        <p class="font-bold text-navy-900">Kontak Resmi Dunia Pool &amp; Pond</p>
                        <p>WhatsApp Katalog &amp; Penawaran: <strong class="text-navy-900">0812-2324-4631</strong></p>
                        <p>WhatsApp Konsultasi Teknis: <strong class="text-navy-900">0821-1807-5560</strong></p>
                        <p>Workshop: Jl. Karya Bakti No. 24, RT.05/RW.22, Kertamulya, Kec. Padalarang, Kab. Bandung Barat, Jawa Barat 40553.</p>
                        <div class="pt-2 flex flex-wrap gap-3 border-t border-[#F0ECE2]">
                            <a class="inline-flex items-center min-h-[44px] font-semibold text-navy-900 hover:text-[#8A621F] underline underline-offset-4" href="<?= e(app_url('/produk')) ?>">Kembali ke Katalog Produk</a>
                            <a class="inline-flex items-center min-h-[44px] font-semibold text-navy-900 hover:text-[#8A621F] underline underline-offset-4" href="<?= e(app_url('/layanan')) ?>">Lihat Daftar Layanan</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>

<?php
$pageScripts = '<script id="meta-catalog-data" type="application/json">' . $catalogJson . '</script>' . <<<'HTML'
<script>
    (function () {
        const dataEl = document.getElementById('meta-catalog-data');
        const META_CATALOG = dataEl ? JSON.parse(dataEl.textContent || '{}') : {};
        const WA_CATALOG_NUM = '6281223244631';
        const WA_TECH_NUM = '6282118075560';

        const state = {
            items: [],      // { id, qty, known, name, type, href, img }
            coupon: '',
            hasTrackedCheckout: false
        };

        const itemsPanel = document.getElementById('checkoutItemsPanel');
        const emptyPanel = document.getElementById('checkoutEmptyPanel');
        const itemsList = document.getElementById('checkoutItemsList');
        const itemsMeta = document.getElementById('checkoutItemsMeta');
        const couponBanner = document.getElementById('checkoutCouponBanner');
        const couponCodeEl = document.getElementById('checkoutCouponCode');
        const summaryCouponRow = document.getElementById('summaryCouponRow');
        const summaryCouponVal = document.getElementById('summaryCouponVal');
        const unknownBox = document.getElementById('checkoutUnknownBox');
        const unknownText = document.getElementById('checkoutUnknownText');
        const summaryItemCount = document.getElementById('summaryItemCount');
        const primaryWaBtn = document.getElementById('primaryWaCheckoutBtn');
        const secondaryWaBtn = document.getElementById('secondaryWaCheckoutBtn');
        const waPreviewText = document.getElementById('waPreviewText');
        const copySummaryBtn = document.getElementById('copySummaryBtn');
        const copySummaryAlert = document.getElementById('copySummaryAlert');
        const clearAllBtn = document.getElementById('clearAllItemsBtn');
        const quickAddSelect = document.getElementById('quickAddSelect');
        const quickAddQty = document.getElementById('quickAddQty');
        const quickAddBtn = document.getElementById('quickAddBtn');
        const coName = document.getElementById('coName');
        const coCity = document.getElementById('coCity');
        const coNotes = document.getElementById('coNotes');

        function safeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function parseQuery() {
            const params = new URLSearchParams(window.location.search);
            const rawProducts = (params.get('products') || '').trim();
            const rawCoupon = (params.get('coupon') || '').trim();
            state.coupon = rawCoupon;

            if (!rawProducts) return;

            const merged = new Map();
            rawProducts.split(',').forEach(entry => {
                const trimmed = entry.trim();
                if (!trimmed) return;
                const parts = trimmed.split(':');
                const rawId = (parts[0] || '').trim().toUpperCase();
                if (!rawId) return;
                const parsedQty = parseInt(parts[1] || '1', 10);
                const qty = Number.isFinite(parsedQty) && parsedQty > 0 ? Math.min(parsedQty, 999) : 1;

                if (merged.has(rawId)) {
                    merged.set(rawId, Math.min(999, merged.get(rawId) + qty));
                } else {
                    merged.set(rawId, qty);
                }
            });

            merged.forEach((qty, id) => {
                const catalogEntry = META_CATALOG[id] || null;
                state.items.push({
                    id,
                    qty,
                    known: Boolean(catalogEntry),
                    name: catalogEntry ? catalogEntry.name : ('Item Katalog (' + id + ')'),
                    type: catalogEntry ? catalogEntry.type : 'Kode Katalog Lainnya',
                    href: catalogEntry ? catalogEntry.href : '/produk',
                    img: catalogEntry ? catalogEntry.img : ''
                });
            });
        }

        function syncUrlQuery() {
            try {
                const params = new URLSearchParams();
                if (state.items.length > 0) {
                    const serialized = state.items.map(it => it.id + ':' + it.qty).join(',');
                    params.set('products', serialized);
                }
                if (state.coupon) {
                    params.set('coupon', state.coupon);
                }
                const qs = params.toString();
                const nextUrl = window.location.pathname + (qs ? ('?' + qs) : '');
                window.history.replaceState(null, '', nextUrl);
            } catch (e) {}
        }

        function getTotalQty() {
            return state.items.reduce((sum, it) => sum + it.qty, 0);
        }

        function getKnownContentIds() {
            return state.items.filter(it => it.known).map(it => it.id);
        }

        function getPixelContents() {
            return state.items.filter(it => it.known).map(it => ({
                id: it.id,
                quantity: it.qty
            }));
        }

        function buildWaMessage() {
            const lines = ['Halo Dunia Pool & Pond,'];
            if (state.items.length > 0) {
                lines.push('Saya ingin berkonsultasi dan menanyakan penawaran harga resmi untuk item berikut:');
                lines.push('');
                state.items.forEach((it, idx) => {
                    lines.push((idx + 1) + '. [' + it.id + '] ' + it.name + ' (Jumlah: ' + it.qty + ')');
                });
            } else {
                lines.push('Saya ingin berkonsultasi dan menanyakan penawaran harga resmi peralatan / layanan kolam renang.');
            }

            if (state.coupon) {
                lines.push('');
                lines.push('Kode Referensi / Kupon: ' + state.coupon);
            }

            const nameVal = (coName?.value || '').trim();
            const cityVal = (coCity?.value || '').trim();
            const notesVal = (coNotes?.value || '').trim();

            if (nameVal || cityVal || notesVal) {
                lines.push('');
                if (nameVal) lines.push('Nama: ' + nameVal);
                if (cityVal) lines.push('Lokasi Proyek: ' + cityVal);
                if (notesVal) lines.push('Catatan: ' + notesVal);
            }

            lines.push('');
            lines.push('Sumber: Halaman Konsultasi Katalog (duniapoolandpond.my.id/checkout)');
            return lines.join('\n');
        }

        function updateWaLinksAndPreview() {
            const msg = buildWaMessage();
            const encoded = encodeURIComponent(msg);
            if (primaryWaBtn) primaryWaBtn.href = 'https://wa.me/' + WA_CATALOG_NUM + '?text=' + encoded;
            if (secondaryWaBtn) secondaryWaBtn.href = 'https://wa.me/' + WA_TECH_NUM + '?text=' + encoded;
            if (waPreviewText) waPreviewText.textContent = msg;
        }

        function render() {
            const count = state.items.length;
            const totalQty = getTotalQty();

            if (summaryItemCount) {
                summaryItemCount.textContent = count + ' item (' + totalQty + ' unit)';
            }

            const hasCoupon = Boolean(state.coupon);
            couponBanner?.classList.toggle('hidden', !hasCoupon);
            summaryCouponRow?.classList.toggle('hidden', !hasCoupon);
            if (hasCoupon) {
                if (couponCodeEl) couponCodeEl.textContent = state.coupon;
                if (summaryCouponVal) summaryCouponVal.textContent = state.coupon;
            }

            if (count === 0) {
                itemsPanel?.classList.add('hidden');
                emptyPanel?.classList.remove('hidden');
                if (itemsList) itemsList.innerHTML = '';
                unknownBox?.classList.add('hidden');
                updateWaLinksAndPreview();
                return;
            }

            itemsPanel?.classList.remove('hidden');
            emptyPanel?.classList.add('hidden');
            if (itemsMeta) {
                itemsMeta.textContent = count + ' item dipilih (' + totalQty + ' total unit)';
            }

            const unknownItems = state.items.filter(it => !it.known);
            if (unknownItems.length > 0 && unknownBox && unknownText) {
                unknownBox.classList.remove('hidden');
                unknownText.textContent = 'Kode berikut belum ada di daftar katalog singkat (' + unknownItems.map(i => i.id + ' x' + i.qty).join(', ') + '), namun tetap disertakan otomatis ke pesan WhatsApp agar langsung dicek oleh tim kami.';
            } else {
                unknownBox?.classList.add('hidden');
            }

            if (itemsList) {
                itemsList.innerHTML = state.items.map((item, idx) => {
                    const thumbHtml = item.img
                        ? '<img alt="' + safeHtml(item.name) + '" class="w-full h-full object-contain" height="80" src="' + safeHtml(item.img) + '" width="80" />'
                        : '<span class="text-[10px] font-bold text-[#8A621F] text-center px-1">' + safeHtml(item.id) + '</span>';

                    const badgeColor = item.known
                        ? 'bg-cream-50 border-[#E6DFD1] text-navy-900'
                        : 'bg-[#FFFBEB] border-[#FDE68A] text-[#78350F]';

                    return (
                        '<li class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">' +
                            '<div class="flex items-start gap-4 min-w-0 flex-1">' +
                                '<div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl border border-[#EFECE5] bg-white p-1.5 flex items-center justify-center shrink-0 overflow-hidden">' +
                                    thumbHtml +
                                '</div>' +
                                '<div class="min-w-0 space-y-1.5">' +
                                    '<div class="flex flex-wrap items-center gap-2">' +
                                        '<span class="px-2 py-0.5 rounded border text-[11px] font-mono font-bold ' + badgeColor + '">' + safeHtml(item.id) + '</span>' +
                                        '<span class="text-[11px] font-semibold text-[#8A621F]">' + safeHtml(item.type) + '</span>' +
                                    '</div>' +
                                    '<h3 class="font-display font-semibold text-base sm:text-[17px] text-navy-900 leading-snug">' + safeHtml(item.name) + '</h3>' +
                                    '<div class="flex flex-wrap items-center gap-3 text-xs text-[#4A5668]">' +
                                        '<span>Harga: <strong class="text-navy-900">Tanya via WhatsApp</strong></span>' +
                                        (item.known ? '<a class="inline-flex items-center min-h-[44px] -my-2 text-navy-900 hover:text-[#8A621F] underline underline-offset-4 font-medium" href="' + safeHtml(item.href) + '">Lihat detail</a>' : '') +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                            '<div class="flex items-center justify-between sm:justify-end gap-2.5 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-[#F4F0E8]">' +
                                '<div class="inline-flex items-center rounded-lg border border-[#D4CCBC] bg-cream-50">' +
                                    '<button aria-label="Kurangi jumlah ' + safeHtml(item.name) + '" class="w-11 h-11 flex items-center justify-center text-navy-900 hover:bg-cream-100 font-bold text-base rounded-l-lg transition-colors" data-action="dec" data-idx="' + idx + '" type="button">-</button>' +
                                    '<span aria-label="Jumlah unit" class="min-w-[36px] text-center text-sm font-bold text-navy-900 px-1">' + item.qty + '</span>' +
                                    '<button aria-label="Tambah jumlah ' + safeHtml(item.name) + '" class="w-11 h-11 flex items-center justify-center text-navy-900 hover:bg-cream-100 font-bold text-base rounded-r-lg transition-colors" data-action="inc" data-idx="' + idx + '" type="button">+</button>' +
                                '</div>' +
                                '<button aria-label="Hapus ' + safeHtml(item.name) + '" class="min-h-[44px] px-3 rounded-lg border border-[#E5DFD3] hover:border-[#B42318] hover:text-[#B42318] text-xs font-semibold text-[#4A5668] transition-colors" data-action="remove" data-idx="' + idx + '" type="button">Hapus</button>' +
                            '</div>' +
                        '</li>'
                    );
                }).join('');
            }

            updateWaLinksAndPreview();
        }

        function trackPixelInitial() {
            if (typeof window.fbq !== 'function') return;
            const knownIds = getKnownContentIds();
            const contents = getPixelContents();
            const totalQty = getTotalQty();

            if (knownIds.length > 0) {
                window.fbq('track', 'ViewContent', {
                    content_ids: knownIds,
                    contents: contents,
                    content_type: 'product'
                });
                if (!state.hasTrackedCheckout) {
                    state.hasTrackedCheckout = true;
                    window.fbq('track', 'InitiateCheckout', {
                        content_ids: knownIds,
                        contents: contents,
                        num_items: totalQty,
                        content_type: 'product'
                    });
                }
            } else {
                window.fbq('track', 'ViewContent', {
                    content_name: 'Halaman Konsultasi Katalog Dunia Pool & Pond',
                    content_type: 'product'
                });
            }
        }

        function trackWaClick(sourceLabel) {
            const knownIds = getKnownContentIds();
            const contents = getPixelContents();
            const totalQty = getTotalQty();

            if (typeof window.fbq === 'function') {
                const payload = {
                    content_type: 'product',
                    num_items: totalQty
                };
                if (knownIds.length > 0) {
                    payload.content_ids = knownIds;
                    payload.contents = contents;
                }
                window.fbq('track', 'Contact', payload);
                window.fbq('trackCustom', 'WhatsAppCheckoutClick', Object.assign({ source: sourceLabel }, payload));
            }
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'whatsapp_checkout_click', {
                    event_category: 'meta_commerce_checkout',
                    event_label: sourceLabel,
                    item_count: totalQty,
                    content_ids: knownIds.join(',')
                });
            }
        }

        // Event Delegation for qty controls & remove
        itemsList?.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-action]');
            if (!btn) return;
            const idx = parseInt(btn.getAttribute('data-idx') || '-1', 10);
            const action = btn.getAttribute('data-action');
            if (idx < 0 || idx >= state.items.length) return;

            if (action === 'inc') {
                state.items[idx].qty = Math.min(999, state.items[idx].qty + 1);
            } else if (action === 'dec') {
                if (state.items[idx].qty > 1) {
                    state.items[idx].qty -= 1;
                } else {
                    state.items.splice(idx, 1);
                }
            } else if (action === 'remove') {
                state.items.splice(idx, 1);
            }
            syncUrlQuery();
            render();
        });

        clearAllBtn?.addEventListener('click', () => {
            state.items = [];
            syncUrlQuery();
            render();
        });

        quickAddBtn?.addEventListener('click', () => {
            const selectedId = (quickAddSelect?.value || '').trim().toUpperCase();
            if (!selectedId || !META_CATALOG[selectedId]) return;
            const parsedQty = parseInt(quickAddQty?.value || '1', 10);
            const addQty = Number.isFinite(parsedQty) && parsedQty > 0 ? Math.min(parsedQty, 999) : 1;

            const existing = state.items.find(it => it.id === selectedId);
            if (existing) {
                existing.qty = Math.min(999, existing.qty + addQty);
            } else {
                const entry = META_CATALOG[selectedId];
                state.items.push({
                    id: selectedId,
                    qty: addQty,
                    known: true,
                    name: entry.name,
                    type: entry.type,
                    href: entry.href,
                    img: entry.img
                });
            }
            if (quickAddQty) quickAddQty.value = '1';
            syncUrlQuery();
            render();

            if (typeof window.fbq === 'function') {
                window.fbq('track', 'AddToCart', {
                    content_ids: [selectedId],
                    content_name: META_CATALOG[selectedId].name,
                    content_type: 'product'
                });
            }
        });

        [coName, coCity, coNotes].forEach(el => {
            el?.addEventListener('input', updateWaLinksAndPreview);
        });

        document.querySelectorAll('[data-wa-track]').forEach(link => {
            link.addEventListener('click', () => {
                trackWaClick(link.getAttribute('data-wa-track') || 'checkout_wa');
            });
        });

        copySummaryBtn?.addEventListener('click', () => {
            const text = buildWaMessage();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    copySummaryAlert?.classList.remove('hidden');
                    setTimeout(() => copySummaryAlert?.classList.add('hidden'), 4000);
                });
            }
        });

        parseQuery();
        render();
        trackPixelInitial();
    })();
</script>
HTML;

require __DIR__ . '/../includes/footer.php';
