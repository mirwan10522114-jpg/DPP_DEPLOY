<?php

declare(strict_types=1);

$pageTitle = 'Jasa Pembuatan & Renovasi Kolam Renang Bandung & Jawa Barat | Dunia Pool & Pond';
$activeNav = 'layanan';
$showPreFooterCta = false;
$metaDescription = 'Jasa pembuatan, renovasi kebocoran, instalasi ruang mesin, perawatan rutin, dan pengadaan alat kolam renang di Bandung Raya & Jawa Barat sejak 1997. Workshop Padalarang, WA 0821-1807-5560.';
$pageCanonical = 'https://www.duniapoolandpond.my.id/kolam-renang/bandung-jabar';
$pageOgImage = 'https://www.duniapoolandpond.my.id/images/proyek/proyek-4-cihideung.jpg';
$pageOgImageAlt = 'Konstruksi kolam renang semi-overflow di Cihideung, Parongpong, Bandung Barat oleh Dunia Pool & Pond';

$mapsUrl = 'https://www.google.com/maps/place/Alat+Kolam+Renang+Bandung+Barat/data=!4m2!3m1!1s0x2e68e331a6058d93:0x6f8552486c06e786?sa=X&ved=1t:242&hl=id&ictx=111';

$heroPhoto = resolve_image('images/proyek/proyek-4-cihideung');
$featuredPhoto = resolve_image('images/proyek/proyek-15-pajajaran-kota-bandung');

$regionalProjects = [
    [
        'location'    => 'Dago Pakar, Kota Bandung',
        'location_en' => 'Dago Pakar, Bandung City',
        'category'    => 'Konstruksi & Heat Pump',
        'category_en' => 'Construction & Heat Pump',
        'title'       => 'Kolam Renang Villa & Integrasi Heat Pump',
        'title_en'    => 'Highland Villa Pool & Heat Pump Integration',
        'summary'     => 'Struktur bak kedap air, mozaik biru gradasi, dek kayu, dan pemanas air heat pump untuk udara sejuk Bandung Utara.',
        'summary_en'  => 'Watertight shell, blue mosaic tiling, timber deck, and heat pump water heating tailored for cool North Bandung weather.',
        'img'         => resolve_image('images/proyek/proyek-16-dago-pakar-bandung'),
        'w'           => 768,
        'h'           => 1024,
        'alt'         => 'Finishing mozaik biru kolam renang dan unit heat pump di Dago Pakar, Bandung',
    ],
    [
        'location'    => 'Kota Baru Parahyangan, Bandung Barat',
        'location_en' => 'Kota Baru Parahyangan, West Bandung',
        'category'    => 'Konstruksi Semi-Overflow',
        'category_en' => 'Semi-Overflow Construction',
        'title'       => 'Kolam Residensial Batu Alam Hijau & Gutter',
        'title_en'    => 'Green Natural Stone Residential Pool & Gutter',
        'summary'     => 'Pengecoran bak kolam, saluran limpahan semi-overflow, lampu bawah air LED, ubin batu alam hijau, serta uji rendam statis.',
        'summary_en'  => 'Reinforced basin casting, side overflow gutter, underwater LED lighting, natural green stone tiles, and static soak test.',
        'img'         => resolve_image('images/proyek/proyek-10-kotabaru-parahyangan'),
        'w'           => 576,
        'h'           => 860,
        'alt'         => 'Konstruksi kolam renang batu alam hijau dengan gutter semi-overflow di Kota Baru Parahyangan, Bandung Barat',
    ],
    [
        'location'    => 'Lembang, Bandung Barat',
        'location_en' => 'Lembang, West Bandung',
        'category'    => 'Ruang Mesin & Filtrasi',
        'category_en' => 'Pump Room & Filtration',
        'title'       => 'Instalasi Sand Filter & Manifold 6 Valve',
        'title_en'    => 'Sand Filter & 6-Valve Color-Coded Manifold',
        'summary'     => 'Perakitan tabung sand filter fiberglass dan pipa PVC kelas AW berkode warna agar operasional dan backwash mudah dipantau.',
        'summary_en'  => 'Fiberglass sand filter setup and color-coded Class AW PVC manifold with 6 true-union ball valves for clear operation.',
        'img'         => resolve_image('images/proyek/proyek-31-ruang-mesin-lembang'),
        'w'           => 768,
        'h'           => 1024,
        'alt'         => 'Instalasi ruang mesin sand filter dan manifold pipa berkode warna di Lembang, Bandung Barat',
    ],
    [
        'location'    => 'Buah Batu, Kota Bandung',
        'location_en' => 'Buah Batu, Bandung City',
        'category'    => 'Konstruksi & Finishing',
        'category_en' => 'Construction & Finishing',
        'title'       => 'Kolam Residensial dengan Zona Tangga Dangkal',
        'title_en'    => 'Residential Pool with Dual Shallow Step Tiers',
        'summary'     => 'Pembangunan bak kolam dua level undakan keluarga, pemasangan keramik kolam diagonal, nat tahan klorin, dan bibir andesit.',
        'summary_en'  => 'Family-friendly dual shallow step tiers, diagonal pool tiling, chemical-resistant grouting, and andesite stone coping.',
        'img'         => resolve_image('images/proyek/proyek-20-konstruksi-buah-batu'),
        'w'           => 768,
        'h'           => 1024,
        'alt'         => 'Pengerjaan finishing keramik dan undakan dangkal kolam renang residensial di Buah Batu, Kota Bandung',
    ],
    [
        'location'    => 'Subang, Jawa Barat',
        'location_en' => 'Subang, West Java',
        'category'    => 'Water Treatment Hotel',
        'category_en' => 'Hotel Water Treatment',
        'title'       => 'Penjernihan & Sanitasi Air Kolam Laska Hotel',
        'title_en'    => 'Commercial Pool Water Treatment at Laska Hotel',
        'summary'     => 'Penyeimbangan pH dan klorin bebas, vacuuming fisik, pembersihan gutter overflow, serta pengecekan filtrasi ruang mesin.',
        'summary_en'  => 'Calibrated pH and chlorine sanitation, physical vacuuming, overflow grating cleaning, and filtration flow verification.',
        'img'         => resolve_image('images/proyek/proyek-7-laska-hotel-subang'),
        'w'           => 768,
        'h'           => 1024,
        'alt'         => 'Air jernih kolam renang sistem overflow Laska Hotel Subang setelah perawatan water treatment',
    ],
    [
        'location'    => 'Pharmindo, Kota Cimahi',
        'location_en' => 'Pharmindo, Cimahi City',
        'category'    => 'Waterproofing & Mozaik',
        'category_en' => 'Waterproofing & Mosaic',
        'title'       => 'Plesteran Kedap Air & Pemasangan Mozaik Kolam',
        'title_en'    => 'Watertight Plastering & Pool Mosaic Installation',
        'summary'     => 'Perataan plesteran struktur, aplikasi waterproofing kedap air, penempatan pipa dinding dan main drain, serta pemasangan mozaik biru.',
        'summary_en'  => 'Structural leveling, multi-layer waterproofing membrane, wall inlet and floor main drain piping, and blue pool mosaic tiling.',
        'img'         => resolve_image('images/proyek/proyek-12-pharmindo-cimahi'),
        'w'           => 768,
        'h'           => 1024,
        'alt'         => 'Tahap waterproofing dan pemasangan mozaik biru kolam renang residensial di Pharmindo, Kota Cimahi',
    ],
];

$coreServices = [
    [
        'num'       => '01',
        'title'     => 'Pembuatan Kolam Renang Baru (Rumah, Villa & Hotel)',
        'title_en'  => 'New Swimming Pool Construction (Home, Villa & Hotel)',
        'desc'      => 'Survei kontur lahan di Bandung & Jawa Barat, desain 3D, pembesian & pengecoran struktur kedap air, waterproofing berlapis, hingga pemasangan mozaik atau batu alam.',
        'desc_en'   => 'On-site contour survey across Bandung & West Java, 3D layout, watertight structural casting, dual waterproofing, and mosaic or natural stone finishing.',
        'detail'    => 'Mendukung sistem Skimmer Box, Semi-Overflow, dan Full Overflow beserta opsi pemanas air Heat Pump untuk kawasan sejuk.',
        'detail_en' => 'Supports Skimmer Box, Semi-Overflow, and Full Overflow systems plus optional Heat Pump water heating for highland areas.',
        'href'      => app_url('/layanan#konstruksi-kolam'),
        'wa'        => 'Halo Dunia Pool & Pond, saya ingin konsultasi pembuatan kolam renang baru di area Bandung / Jawa Barat.',
    ],
    [
        'num'       => '02',
        'title'     => 'Renovasi Kolam Bocor, Ganti Mozaik & Peremajaan Pipa',
        'title_en'  => 'Leak Renovation, Mosaic Re-Tiling & Pipe Overhaul',
        'desc'      => 'Pemeriksaan titik rembesan bak atau pipa, injeksi retak struktur, penggantian ubin/mozaik lepas, perbaikan nat tahan klorin, dan penataan ulang ruang mesin lama.',
        'desc_en'   => 'Leak diagnostics, structural crack epoxy injection, hollow mosaic replacement, chemical-resistant regrouting, and aging pump room overhauls.',
        'detail'    => 'Dilengkapi uji rendam air 3x24 jam sebelum serah terima untuk memastikan struktur kembali kedap.',
        'detail_en' => 'Verified with a 72-hour static water soak test prior to handover to confirm watertight structural performance.',
        'href'      => app_url('/layanan#renovasi-perbaikan'),
        'wa'        => 'Halo Dunia Pool & Pond, saya ingin konsultasi renovasi / perbaikan kebocoran kolam renang di area Bandung / Jawa Barat.',
    ],
    [
        'num'       => '03',
        'title'     => 'Sistem Sirkulasi, Ruang Mesin & Instalasi Heat Pump',
        'title_en'  => 'Circulation Engineering, Pump Rooms & Heat Pumps',
        'desc'      => 'Kalkulasi debit sirkulasi (turnover 4-6 jam) dan Total Dynamic Head (TDH), perakitan pipa PVC kelas AW dengan uji tekan 2,5-3,0 bar, pemasangan pompa, sand filter, lampu LED IP68 12V, dan pemanas air.',
        'desc_en'   => '4-6 hour turnover and Total Dynamic Head (TDH) sizing, 2.5-3.0 bar pressure-tested Class AW PVC manifolds, pumps, sand filters, 12V IP68 LEDs, and heaters.',
        'detail'    => 'Pengadaan peralatan resmi dari 15 merek termasuk AstralPool, Hayward, Pentair, Emaux, Waterco, dan DAB.',
        'detail_en' => 'Official supply across 15 brands including AstralPool, Hayward, Pentair, Emaux, Waterco, and DAB.',
        'href'      => app_url('/layanan#sirkulasi-filtrasi'),
        'wa'        => 'Halo Dunia Pool & Pond, saya membutuhkan instalasi ruang mesin / pompa / filter / heat pump kolam renang.',
    ],
    [
        'num'       => '04',
        'title'     => 'Perawatan Rutin, Penjernihan Air Hijau & Suplai Kimia',
        'title_en'  => 'Routine Maintenance, Green Pool Recovery & Chemicals',
        'desc'      => 'Kunjungan perawatan terjadwal (vacuum dasar, sikat dinding, backwash filter), pemulihan air kolam hijau/keruh, serta pengujian pH ideal (7,2-7,6) dan klorin bebas.',
        'desc_en'   => 'Scheduled maintenance visits (floor vacuuming, wall brushing, filter backwash), green pool shock recovery, and calibrated pH (7.2-7.6) and chlorine balancing.',
        'detail'    => 'Tersedia suplai bahan kimia (TCCA 90%, kaporit, soda ash, PAC, clarifier) serta suku cadang pompa dan filter.',
        'detail_en' => 'Direct supply of pool chemicals (TCCA 90%, granular chlorine, soda ash, PAC, clarifier) plus OEM pump and filter spare parts.',
        'href'      => app_url('/layanan#perawatan-kolam'),
        'wa'        => 'Halo Dunia Pool & Pond, saya ingin menanyakan perawatan rutin atau penjernihan air kolam di Bandung / Jawa Barat.',
    ],
];

$bandungFaqs = [
    [
        'q'    => 'Apakah tim Dunia Pool & Pond bisa survei langsung ke lokasi di Bandung dan luar kota Jawa Barat?',
        'q_en' => 'Can the Dunia Pool & Pond team conduct an on-site survey in Bandung and across West Java?',
        'a'    => 'Ya. Workshop kami berada di Jl. Karya Bakti No. 24, Kertamulya, Padalarang, Kabupaten Bandung Barat. Tim teknis kami rutin melakukan survei lapangan di Kota Bandung, Bandung Barat (Kota Baru Parahyangan, Lembang, Parongpong), Cimahi, Kabupaten Bandung, hingga Purwakarta, Subang, dan Pangandaran.',
        'a_en' => 'Yes. Our workshop is located at Jl. Karya Bakti No. 24, Kertamulya, Padalarang, West Bandung. Our engineers regularly survey sites across Bandung City, West Bandung (Kota Baru Parahyangan, Lembang, Parongpong), Cimahi, Bandung Regency, Purwakarta, Subang, and Pangandaran.',
    ],
    [
        'q'    => 'Bagaimana cara mendapatkan estimasi biaya (RAB) pembuatan atau renovasi kolam renang?',
        'q_en' => 'How do I get a budget estimate (BOQ) for building or renovating a swimming pool?',
        'a'    => 'Kirimkan perkiraan ukuran panjang, lebar, dan kedalaman kolam, lokasi proyek, serta pilihan sistem sirkulasi (skimmer atau overflow) melalui formulir di bawah atau WhatsApp 0821-1807-5560. Setelah evaluasi awal dan survei kontur lahan, kami menyusun RAB tertulis yang merinci struktur, waterproofing, finishing, dan merek mesin tanpa biaya tersembunyi.',
        'a_en' => 'Share your estimated pool length, width, depth, project location, and preferred circulation type (skimmer or overflow) via the form below or WhatsApp +62 821-1807-5560. Following site evaluation, we provide an itemized written BOQ covering civil structure, waterproofing, tiles, and equipment brands.',
    ],
    [
        'q'    => 'Untuk rumah atau villa di daerah dingin seperti Dago, Lembang, atau Parongpong, apakah kolam bisa pakai pemanas air?',
        'q_en' => 'Can pools in cool highland areas like Dago, Lembang, or Parongpong be fitted with water heating?',
        'a'    => 'Bisa. Untuk kawasan sejuk di Bandung Utara dan Bandung Barat, kami merancang jalur pipa bypass 3-valve dan instalasi unit Swimming Pool Heat Pump (water heater) ber-heat exchanger titanium beserta pengaman MCB/ELCB agar suhu air tetap hangat dan nyaman digunakan pagi maupun malam hari.',
        'a_en' => 'Yes. For cool highland areas in North and West Bandung, we engineer a dedicated 3-valve PVC AW bypass line and titanium heat-exchanger Swimming Pool Heat Pump with MCB/ELCB protection so pool water stays comfortably warm day and night.',
    ],
    [
        'q'    => 'Apa beda sistem Skimmer Box dan Overflow, dan mana yang cocok untuk lahan rumah saya?',
        'q_en' => 'What is the difference between Skimmer Box and Overflow systems, and which suits my yard?',
        'a'    => 'Sistem Skimmer Box menjaga level air 10-15 cm di bawah bibir kolam, tidak membutuhkan balancing tank, lebih ringkas ruang mesinnya, dan cocok untuk lahan rumah yang kompak. Sistem Overflow atau Semi-Overflow membuat air rata atau melimpah di tepi kolam, membersihkan permukaan air lebih merata, dan memerlukan saluran gutter serta balancing tank (8-12% volume kolam).',
        'a_en' => 'A Skimmer Box system keeps water 10-15 cm below the coping, needs no balancing tank, and fits compact residential yards economically. Overflow or Semi-Overflow keeps water flush with the rim for rapid surface skimming and requires a perimeter gutter plus a balancing tank (8-12% of pool volume).',
    ],
    [
        'q'    => 'Bagaimana jaminan agar kolam renang baru atau hasil renovasi tidak bocor?',
        'q_en' => 'How do you verify that a new or renovated swimming pool will not leak?',
        'a'    => 'Sebelum pengecoran struktur, seluruh rangkaian pipa PVC kelas AW menjalani hydrostatic pressure test pada tekanan 2,5 hingga 3,0 bar selama 24-48 jam. Setelah aplikasi waterproofing berlapis dan finishing selesai, bak kolam menjalani uji rendam air statis selama 3x24 jam sebelum berita acara serah terima dan garansi diterbitkan.',
        'a_en' => 'Prior to concrete casting, all Class AW PVC pipes undergo mandatory hydrostatic pressure testing at 2.5 to 3.0 bar for 24-48 hours. After multi-layer waterproofing and tiling, the basin passes a 72-hour static water soak test before handover and written warranty issuance.',
    ],
    [
        'q'    => 'Apakah Dunia Pool & Pond juga menjual pompa, sand filter, lampu kolam, dan bahan kimia tanpa paket konstruksi?',
        'q_en' => 'Does Dunia Pool & Pond also sell pool pumps, sand filters, underwater lights, and chemicals separately?',
        'a'    => 'Ya. Kami menyediakan 11 kategori peralatan, aksesori, bahan kimia air, dan suku cadang resmi dari 15 merek (AstralPool, Hayward, Pentair, Emaux, Waterco, DAB, Venezia, York, Boost, Viper Pool, serta material mozaik/keramik) dengan layanan pengiriman ke seluruh Indonesia dan konsultasi ukuran kapasitas gratis.',
        'a_en' => 'Yes. We supply 11 categories of equipment, accessories, water chemicals, and genuine spare parts across 15 brands (AstralPool, Hayward, Pentair, Emaux, Waterco, DAB, Venezia, York, Boost, Viper Pool, and pool tiles) with nationwide shipping across Indonesia.',
    ],
];

$faqSchemaItems = [];
foreach ($bandungFaqs as $fq) {
    $faqSchemaItems[] = [
        '@type' => 'Question',
        'name' => $fq['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $fq['a'],
        ],
    ];
}

$pageSchemas = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'HomeAndConstructionBusiness',
        'name' => 'Dunia Pool & Pond',
        'url' => 'https://www.duniapoolandpond.my.id/',
        'logo' => 'https://www.duniapoolandpond.my.id/images/brand/logo-dpp.png',
        'image' => $pageOgImage,
        'description' => $metaDescription,
        'foundingDate' => '1997-08-10',
        'telephone' => '+6282118075560',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jalan Karya Bakti No. 24, RT.05/RW.22, Kertamulya',
            'addressLocality' => 'Padalarang, Kabupaten Bandung Barat',
            'addressRegion' => 'Jawa Barat',
            'postalCode' => '40553',
            'addressCountry' => 'ID',
        ],
        'openingHours' => 'Mo-Sa 08:00-17:00',
        'areaServed' => [
            'Kota Bandung',
            'Kabupaten Bandung Barat',
            'Kota Cimahi',
            'Kabupaten Bandung',
            'Subang',
            'Purwakarta',
            'Pangandaran',
            'Jawa Barat',
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'serviceType' => 'Jasa Pembuatan, Renovasi, Sirkulasi, dan Perawatan Kolam Renang',
        'name' => 'Jasa Kolam Renang Bandung & Jawa Barat',
        'description' => $metaDescription,
        'url' => $pageCanonical,
        'provider' => [
            '@type' => 'HomeAndConstructionBusiness',
            'name' => 'Dunia Pool & Pond',
            'url' => 'https://www.duniapoolandpond.my.id/',
            'telephone' => '+6282118075560',
        ],
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Bandung Raya & Jawa Barat, Indonesia',
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqSchemaItems,
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => 'https://www.duniapoolandpond.my.id/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Layanan', 'item' => 'https://www.duniapoolandpond.my.id/layanan'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Kolam Renang Bandung & Jawa Barat', 'item' => $pageCanonical],
        ],
    ],
];

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<main class="flex-grow" id="main-content">
    <!-- SECTION 1: ASYMMETRIC SPLIT HERO (DIRECT GOOGLE ADS INTENT MATCH FOR BANDUNG & JAWA BARAT) -->
    <section class="relative overflow-hidden bg-navy-900 text-white border-b border-white/10">
        <div class="max-w-[1260px] mx-auto px-5 sm:px-8 lg:px-10 py-10 sm:py-14 lg:py-16">
            <nav aria-label="Breadcrumb" class="mb-4 -my-2 text-xs text-white/75">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a class="inline-flex items-center min-h-[44px] hover:text-gold-400 transition-colors" href="<?= e(app_url('/')) ?>" data-i18n-en="Home" data-i18n-id="Beranda">Beranda</a></li>
                    <li aria-hidden="true" class="text-white/40">/</li>
                    <li><a class="inline-flex items-center min-h-[44px] hover:text-gold-400 transition-colors" href="<?= e(app_url('/layanan')) ?>" data-i18n-en="Services" data-i18n-id="Layanan">Layanan</a></li>
                    <li aria-hidden="true" class="text-white/40">/</li>
                    <li aria-current="page" class="inline-flex items-center min-h-[44px] text-gold-400 font-medium" data-i18n-en="Bandung &amp; West Java" data-i18n-id="Bandung &amp; Jawa Barat">Bandung &amp; Jawa Barat</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left Column: Direct Headline, Proof & Dual Specific CTAs -->
                <div class="lg:col-span-7 space-y-5">
                    <p
                        class="text-gold-400 text-xs sm:text-sm font-semibold tracking-wide"
                        data-i18n-en="Workshop in Padalarang, West Bandung | Serving Since August 10, 1997"
                        data-i18n-id="Workshop di Padalarang, Bandung Barat | Spesialis Kolam Renang Sejak 10 Agustus 1997"
                    >
                        Workshop di Padalarang, Bandung Barat | Spesialis Kolam Renang Sejak 10 Agustus 1997
                    </p>

                    <h1
                        class="font-display font-semibold text-[30px] sm:text-4xl lg:text-[46px] text-white leading-[1.15] tracking-tight"
                        data-i18n-en="Swimming Pool Construction &amp; Renovation Specialist in Bandung &amp; West Java"
                        data-i18n-id="Jasa Pembuatan &amp; Renovasi Kolam Renang Bandung &amp; Jawa Barat"
                    >
                        Jasa Pembuatan &amp; Renovasi Kolam Renang Bandung &amp; Jawa Barat
                    </h1>

                    <p
                        class="text-white/85 text-sm sm:text-base leading-relaxed max-w-2xl"
                        data-i18n-en="Dunia Pool &amp; Pond handles pool construction from raw land, structural leak repairs, circulation pump rooms, heat pump installations, routine water care, and genuine equipment supply for homes, villas, and hotels across Greater Bandung and West Java."
                        data-i18n-id="Dunia Pool &amp; Pond mengerjakan pembangunan kolam renang dari nol, renovasi kebocoran, instalasi ruang mesin &amp; heat pump, perawatan air rutin, serta pengadaan peralatan resmi untuk rumah tinggal, villa, dan hotel di Bandung Raya maupun seluruh Jawa Barat."
                    >
                        Dunia Pool &amp; Pond mengerjakan pembangunan kolam renang dari nol, renovasi kebocoran, instalasi ruang mesin &amp; heat pump, perawatan air rutin, serta pengadaan peralatan resmi untuk rumah tinggal, villa, dan hotel di Bandung Raya maupun seluruh Jawa Barat.
                    </p>

                    <div class="pt-1 flex flex-col sm:flex-row sm:items-center gap-3.5">
                        <a
                            class="inline-flex items-center justify-center gap-2.5 bg-gold-400 hover:bg-gold-300 active:bg-gold-500 text-navy-950 font-semibold text-sm px-6 min-h-[48px] rounded-md shadow-sm transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-gold-300 focus-visible:outline-offset-2"
                            href="<?= e(dpp_wa_url('Halo Dunia Pool & Pond, saya datang dari halaman Kolam Renang Bandung & Jawa Barat dan ingin berkonsultasi mengenai kebutuhan kolam renang saya.')) ?>"
                            rel="noopener noreferrer"
                            target="_blank"
                        >
                            <span data-i18n-en="WhatsApp Consultation: 0821-1807-5560" data-i18n-id="Konsultasi WhatsApp: 0821-1807-5560">Konsultasi WhatsApp: 0821-1807-5560</span>
                            <?= render_icon('whatsapp-chat', 'w-4 h-4 shrink-0') ?>
                        </a>

                        <a
                            class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/15 active:bg-white/20 border border-white/30 hover:border-gold-400 text-white font-medium text-sm px-5 min-h-[48px] rounded-md transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-gold-400 focus-visible:outline-offset-2"
                            href="#form-estimasi"
                        >
                            <span data-i18n-en="Request Survey &amp; Estimate" data-i18n-id="Jadwalkan Survei &amp; RAB">Jadwalkan Survei &amp; RAB</span>
                        </a>
                    </div>

                    <!-- Verifiable Engineering Benchmarks (Inline Fact Strip, Not Stat-Card Cliché) -->
                    <dl class="pt-5 mt-2 border-t border-white/15 grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-5 text-xs">
                        <div>
                            <dt class="text-white/70" data-i18n-en="Operating Since" data-i18n-id="Berdiri Sejak">Berdiri Sejak</dt>
                            <dd class="font-sans font-bold text-base sm:text-lg text-gold-400 mt-0.5">1997</dd>
                        </div>
                        <div>
                            <dt class="text-white/70" data-i18n-en="Pipe Pressure Test" data-i18n-id="Uji Tekan Pipa">Uji Tekan Pipa</dt>
                            <dd class="font-sans font-bold text-base sm:text-lg text-white mt-0.5">2,5-3,0 Bar</dd>
                        </div>
                        <div>
                            <dt class="text-white/70" data-i18n-en="Static Leak Test" data-i18n-id="Uji Rendam Bak">Uji Rendam Bak</dt>
                            <dd class="font-sans font-bold text-base sm:text-lg text-white mt-0.5" data-i18n-en="3 x 24 Hours" data-i18n-id="3 x 24 Jam">3 x 24 Jam</dd>
                        </div>
                        <div>
                            <dt class="text-white/70" data-i18n-en="Official Brands" data-i18n-id="Merek Resmi">Merek Resmi</dt>
                            <dd class="font-sans font-bold text-base sm:text-lg text-white mt-0.5" data-i18n-en="15 Brands" data-i18n-id="15 Merek">15 Merek</dd>
                        </div>
                    </dl>
                </div>

                <!-- Right Column: Real Bandung Highland Pool Photo (LCP Hero Image, fetchpriority="high") -->
                <div class="lg:col-span-5">
                    <figure class="rounded-xl overflow-hidden border border-white/15 bg-navy-950 shadow-card-hover">
                        <div class="aspect-[4/3] sm:aspect-[16/11] lg:aspect-[4/5] w-full overflow-hidden bg-navy-850">
                            <img
                                alt="Konstruksi private pool sistem semi-overflow dengan mozaik biru dan dek kayu di Cihideung, Parongpong, Bandung Barat"
                                class="w-full h-full object-cover object-center"
                                fetchpriority="high"
                                height="1200"
                                src="<?= e($heroPhoto) ?>"
                                width="896"
                            />
                        </div>
                        <figcaption class="px-4 py-3.5 bg-navy-950/95 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 text-xs">
                            <span class="font-semibold text-white" data-i18n-en="Semi-Overflow Private Pool Project" data-i18n-id="Proyek Private Pool Semi-Overflow">Proyek Private Pool Semi-Overflow</span>
                            <span class="text-gold-400 font-medium">Cihideung, Parongpong, Bandung Barat</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: LAYANAN INTI BANDUNG & JABAR (EDITORIAL 5/7 SPLIT, VARIED RHYTHM) -->
    <section class="py-14 sm:py-20 bg-white border-b border-[#EFECE5]" id="layanan-bandung">
        <div class="max-w-[1260px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <!-- Left Sticky Context -->
                <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-5">
                    <p
                        class="text-xs font-bold uppercase tracking-[0.14em] text-[#8A621F]"
                        data-i18n-en="SCOPE OF WORK"
                        data-i18n-id="LINGKUP PENGERJAAN"
                    >
                        LINGKUP PENGERJAAN
                    </p>
                    <h2
                        class="font-display font-semibold text-2xl sm:text-3xl lg:text-[34px] text-navy-900 leading-tight"
                        data-i18n-en="One Local Engineering Team from Excavation to Water Clarity"
                        data-i18n-id="Satu Tim Teknis Lokal dari Galian Tanah hingga Air Siap Pakai"
                    >
                        Satu Tim Teknis Lokal dari Galian Tanah hingga Air Siap Pakai
                    </h2>
                    <p
                        class="text-sm text-[#4A5668] leading-relaxed"
                        data-i18n-en="Many pool problems start when civil builders and plumbing installers work separately. Based in Padalarang, our field team coordinates pool structure, Class AW piping, pump room sizing, and finishing under one written budget and schedule."
                        data-i18n-id="Banyak kendala kolam bocor atau sirkulasi tidak optimal terjadi karena tukang sipil dan teknisi pemipaan bekerja terpisah. Dari workshop kami di Padalarang, satu tim menangani struktur, jalur pipa PVC kelas AW, ruang mesin, hingga finishing dalam satu RAB tertulis."
                    >
                        Banyak kendala kolam bocor atau sirkulasi tidak optimal terjadi karena tukang sipil dan teknisi pemipaan bekerja terpisah. Dari workshop kami di Padalarang, satu tim menangani struktur, jalur pipa PVC kelas AW, ruang mesin, hingga finishing dalam satu RAB tertulis.
                    </p>

                    <!-- Direct Local Workshop Box -->
                    <div class="p-5 rounded-xl bg-cream-50 border border-[#E6DFD1] space-y-3">
                        <p class="text-xs font-bold text-navy-900 uppercase tracking-wide" data-i18n-en="Padalarang Office &amp; Workshop" data-i18n-id="Kantor &amp; Workshop Padalarang">Kantor &amp; Workshop Padalarang</p>
                        <p class="text-xs sm:text-[13px] text-[#4A5668] leading-relaxed">
                            Jalan Karya Bakti No. 24, RT.05/RW.22, Kertamulya, Kec. Padalarang, Kab. Bandung Barat, Jawa Barat 40553.
                        </p>
                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <a
                                class="inline-flex items-center justify-center gap-2 bg-navy-900 hover:bg-navy-700 text-white text-xs font-semibold px-4 min-h-[44px] rounded-md transition-colors"
                                href="<?= e($mapsUrl) ?>"
                                rel="noopener noreferrer"
                                target="_blank"
                            >
                                <span data-i18n-en="Open Google Maps" data-i18n-id="Buka Google Maps">Buka Google Maps</span>
                            </a>
                            <a
                                class="inline-flex items-center justify-center gap-2 bg-white hover:bg-cream-100 border border-[#D8D0C0] text-navy-900 text-xs font-semibold px-4 min-h-[44px] rounded-md transition-colors"
                                href="<?= e(app_url('/produk')) ?>"
                            >
                                <span data-i18n-en="Browse 11 Equipment Categories" data-i18n-id="Lihat Katalog 11 Kategori">Lihat Katalog 11 Kategori</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Editorial Service Rows (Not Cookie-Cutter Card Grid) -->
                <div class="lg:col-span-7 divide-y divide-[#EAE5DC] border-t border-b border-[#EAE5DC]">
                    <?php foreach ($coreServices as $svc): ?>
                        <article class="py-6 sm:py-7 first:pt-2 space-y-3">
                            <div class="flex items-start gap-4">
                                <span class="font-display text-xl sm:text-2xl font-bold text-[#8A621F] leading-none pt-1 shrink-0"><?= e($svc['num']) ?></span>
                                <div class="space-y-2.5 flex-1 min-w-0">
                                    <h3
                                        class="font-display text-xl sm:text-[22px] font-semibold text-navy-900 leading-snug"
                                        data-i18n-en="<?= e($svc['title_en']) ?>"
                                        data-i18n-id="<?= e($svc['title']) ?>"
                                    >
                                        <?= e($svc['title']) ?>
                                    </h3>
                                    <p
                                        class="text-sm text-[#4A5668] leading-relaxed"
                                        data-i18n-en="<?= e($svc['desc_en']) ?>"
                                        data-i18n-id="<?= e($svc['desc']) ?>"
                                    >
                                        <?= e($svc['desc']) ?>
                                    </p>
                                    <p
                                        class="text-xs sm:text-[13px] text-navy-900 font-medium bg-cream-50 border border-[#ECE6DA] rounded-lg px-3.5 py-2.5"
                                        data-i18n-en="<?= e($svc['detail_en']) ?>"
                                        data-i18n-id="<?= e($svc['detail']) ?>"
                                    >
                                        <?= e($svc['detail']) ?>
                                    </p>
                                    <div class="pt-1 flex flex-wrap items-center gap-3">
                                        <a
                                            class="inline-flex items-center justify-center gap-2 bg-navy-900 hover:bg-navy-700 text-white text-xs font-semibold px-4 min-h-[44px] rounded-md transition-colors"
                                            href="<?= e(dpp_wa_url($svc['wa'])) ?>"
                                            rel="noopener noreferrer"
                                            target="_blank"
                                        >
                                            <span data-i18n-en="Consult via WhatsApp" data-i18n-id="Tanya Layanan Ini">Tanya Layanan Ini</span>
                                            <?= render_icon('whatsapp-chat', 'w-3.5 h-3.5 text-gold-400 shrink-0') ?>
                                        </a>
                                        <a
                                            class="inline-flex items-center justify-center text-xs font-semibold text-navy-900 hover:text-[#8A621F] underline underline-offset-4 px-2 min-h-[44px] transition-colors"
                                            href="<?= e($svc['href']) ?>"
                                            data-i18n-en="Technical specifications"
                                            data-i18n-id="Detail spesifikasi teknis"
                                        >
                                            Detail spesifikasi teknis
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: DOKUMENTASI PROYEK NYATA DI BANDUNG RAYA & JAWA BARAT (ASYMMETRIC LEAD + 5-ITEM GRID) -->
    <section class="py-14 sm:py-20 bg-cream-50 border-b border-[#EAE5DC] reveal-up" id="proyek-bandung-jabar">
        <div class="max-w-[1260px] mx-auto px-5 sm:px-8 lg:px-10 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
                <div class="max-w-2xl space-y-2.5">
                    <p
                        class="text-xs font-bold uppercase tracking-[0.14em] text-[#8A621F]"
                        data-i18n-en="FIELD DOCUMENTATION"
                        data-i18n-id="DOKUMENTASI LAPANGAN"
                    >
                        DOKUMENTASI LAPANGAN
                    </p>
                    <h2
                        class="font-display font-semibold text-2xl sm:text-3xl lg:text-[34px] text-navy-900 leading-tight"
                        data-i18n-en="Completed Projects Across Bandung &amp; West Java"
                        data-i18n-id="Proyek Kolam Renang yang Dikerjakan di Bandung &amp; Jawa Barat"
                    >
                        Proyek Kolam Renang yang Dikerjakan di Bandung &amp; Jawa Barat
                    </h2>
                    <p
                        class="text-sm text-[#4A5668] leading-relaxed"
                        data-i18n-en="Real site photographs from residential homes, highland villas, pump rooms, and commercial hotels across Greater Bandung, West Bandung, and Subang."
                        data-i18n-id="Dokumentasi langsung dari pengerjaan rumah tinggal, villa, ruang mesin, dan hotel di Kota Bandung, Bandung Barat, hingga Subang."
                    >
                        Dokumentasi langsung dari pengerjaan rumah tinggal, villa, ruang mesin, dan hotel di Kota Bandung, Bandung Barat, hingga Subang.
                    </p>
                </div>
                <a
                    class="inline-flex items-center justify-center gap-2 bg-white hover:bg-navy-900 text-navy-900 hover:text-white border border-[#D4CCBC] font-semibold text-xs sm:text-sm px-5 min-h-[44px] rounded-md transition-colors self-start md:self-auto shrink-0"
                    href="<?= e(app_url('/proyek')) ?>"
                >
                    <span data-i18n-en="View Full Portfolio" data-i18n-id="Lihat Semua Portofolio">Lihat Semua Portofolio</span>
                </a>
            </div>

            <!-- Featured Lead Case (Horizontal Editorial Split) -->
            <article class="bg-white border border-[#E5DFD3] rounded-2xl overflow-hidden shadow-card-soft grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-7 bg-navy-900 aspect-[16/10] lg:aspect-auto">
                    <img
                        alt="Konstruksi kolam renang lengkung sistem skimmer box dengan mozaik biru dan batu alam tepi di Pajajaran, Kota Bandung"
                        class="w-full h-full object-cover"
                        height="576"
                        loading="lazy"
                        src="<?= e($featuredPhoto) ?>"
                        width="911"
                    />
                </div>
                <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-center space-y-4">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-bold text-[#8A621F]" data-i18n-en="Pajajaran, Bandung City" data-i18n-id="Pajajaran, Kota Bandung">Pajajaran, Kota Bandung</span>
                        <span aria-hidden="true" class="text-[#C4BCB0]">•</span>
                        <span class="text-[#4A5668]" data-i18n-en="Skimmer Box System" data-i18n-id="Sistem Skimmer Box">Sistem Skimmer Box</span>
                    </div>
                    <h3
                        class="font-display text-2xl font-semibold text-navy-900 leading-snug"
                        data-i18n-en="Curved Residential Swimming Pool Optimized for a Compact Courtyard"
                        data-i18n-id="Kolam Renang Lengkung Residensial untuk Halaman Rumah Kompak"
                    >
                        Kolam Renang Lengkung Residensial untuk Halaman Rumah Kompak
                    </h3>
                    <p
                        class="text-sm text-[#4A5668] leading-relaxed"
                        data-i18n-en="Watertight curved concrete shell casting, skimmer box and floor main drain circulation, royal-blue mosaic tiling, contoured natural stone coping, and stainless steel access ladder."
                        data-i18n-id="Pengecoran bak kolam lengkung kedap air yang memaksimalkan halaman belakang rumah, dilengkapi sistem sirkulasi skimmer box, main drain dasar, mozaik biru, batu alam tepi, dan tangga stainless steel."
                    >
                        Pengecoran bak kolam lengkung kedap air yang memaksimalkan halaman belakang rumah, dilengkapi sistem sirkulasi skimmer box, main drain dasar, mozaik biru, batu alam tepi, dan tangga stainless steel.
                    </p>
                    <div class="pt-2">
                        <a
                            class="inline-flex items-center justify-center gap-2 bg-navy-900 hover:bg-navy-700 text-white text-xs font-semibold px-5 min-h-[44px] rounded-md transition-colors"
                            href="<?= e(dpp_wa_url('Halo Dunia Pool & Pond, saya tertarik dengan konsep kolam renang residensial seperti proyek Pajajaran Bandung.')) ?>"
                            rel="noopener noreferrer"
                            target="_blank"
                        >
                            <span data-i18n-en="Discuss Similar Pool Concept" data-i18n-id="Diskusikan Konsep Serupa">Diskusikan Konsep Serupa</span>
                            <?= render_icon('whatsapp-chat', 'w-4 h-4 text-gold-400 shrink-0') ?>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Secondary 6 Real Regional Projects (Balanced 1 -> 2 -> 3 Grid) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($regionalProjects as $proj): ?>
                    <article class="bg-white border border-[#E5DFD3] rounded-xl overflow-hidden flex flex-col">
                        <div class="aspect-[4/3] w-full overflow-hidden bg-navy-900">
                            <img
                                alt="<?= e($proj['alt']) ?>"
                                class="w-full h-full object-cover object-center"
                                height="<?= (int) $proj['h'] ?>"
                                loading="lazy"
                                src="<?= e($proj['img']) ?>"
                                width="<?= (int) $proj['w'] ?>"
                            />
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <p class="text-xs font-bold text-[#8A621F]" data-i18n-en="<?= e($proj['location_en']) ?>" data-i18n-id="<?= e($proj['location']) ?>">
                                    <?= e($proj['location']) ?>
                                </p>
                                <h3 class="font-display text-lg font-semibold text-navy-900 leading-snug" data-i18n-en="<?= e($proj['title_en']) ?>" data-i18n-id="<?= e($proj['title']) ?>">
                                    <?= e($proj['title']) ?>
                                </h3>
                                <p class="text-xs sm:text-[13px] text-[#4A5668] leading-relaxed" data-i18n-en="<?= e($proj['summary_en']) ?>" data-i18n-id="<?= e($proj['summary']) ?>">
                                    <?= e($proj['summary']) ?>
                                </p>
                            </div>
                            <p class="pt-3 border-t border-[#F0ECE2] text-xs font-semibold text-navy-900" data-i18n-en="<?= e($proj['category_en']) ?>" data-i18n-id="<?= e($proj['category']) ?>">
                                <?= e($proj['category']) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SECTION 4: CAKUPAN WILAYAH BANDUNG RAYA & JAWA BARAT + STANDAR KONTROL MUTU (DARK NAVY BAND) -->
    <section class="py-14 sm:py-20 bg-navy-900 text-white reveal-up" id="wilayah-layanan">
        <div class="max-w-[1260px] mx-auto px-5 sm:px-8 lg:px-10 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Left: Regional Coverage Breakdown -->
            <div class="lg:col-span-6 space-y-5">
                <p
                    class="text-xs font-bold uppercase tracking-[0.14em] text-gold-400"
                    data-i18n-en="SERVICE COVERAGE"
                    data-i18n-id="JANGKAUAN WILAYAH LAYANAN"
                >
                    JANGKAUAN WILAYAH LAYANAN
                </p>
                <h2
                    class="font-display font-semibold text-2xl sm:text-3xl text-white leading-tight"
                    data-i18n-en="Active Field Coverage Across Greater Bandung &amp; West Java"
                    data-i18n-id="Cakupan Survei &amp; Pengerjaan Aktif di Bandung Raya dan Jawa Barat"
                >
                    Cakupan Survei &amp; Pengerjaan Aktif di Bandung Raya dan Jawa Barat
                </h2>
                <p
                    class="text-sm text-white/80 leading-relaxed"
                    data-i18n-en="With our workshop positioned directly in Padalarang near the West Bandung highway corridor, our construction crew and maintenance technicians reach sites across Bandung Raya and West Java efficiently."
                    data-i18n-id="Berbasis di Padalarang dekat akses tol Bandung Barat, mobilisasi tim konstruksi, survei lapangan, pengiriman alat, maupun kunjungan perawatan berlangsung terukur ke berbagai area."
                >
                    Berbasis di Padalarang dekat akses tol Bandung Barat, mobilisasi tim konstruksi, survei lapangan, pengiriman alat, maupun kunjungan perawatan berlangsung terukur ke berbagai area.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-5 rounded-xl bg-navy-850 border border-white/10 space-y-2.5">
                        <h3 class="font-display text-lg font-semibold text-gold-400" data-i18n-en="Greater Bandung" data-i18n-id="Bandung Raya">Bandung Raya</h3>
                        <ul class="space-y-1.5 text-xs sm:text-[13px] text-white/85">
                            <li>Kota Bandung (Dago, Dago Pakar, Ciumbuleuit, Setiabudi, Pajajaran, Buah Batu, Cijagra)</li>
                            <li>Bandung Barat (Padalarang, Kota Baru Parahyangan, Lembang, Parongpong, Cihideung)</li>
                            <li>Kota Cimahi (Pharmindo &amp; sekitarnya)</li>
                            <li>Kabupaten Bandung (Cicalengka, Soreang &amp; sekitarnya)</li>
                        </ul>
                    </div>
                    <div class="p-5 rounded-xl bg-navy-850 border border-white/10 space-y-2.5">
                        <h3 class="font-display text-lg font-semibold text-gold-400" data-i18n-en="West Java &amp; Intercity" data-i18n-id="Jawa Barat &amp; Antar Kota">Jawa Barat &amp; Antar Kota</h3>
                        <ul class="space-y-1.5 text-xs sm:text-[13px] text-white/85">
                            <li>Purwakarta &amp; Subang (villa, resort, dan hotel komersial)</li>
                            <li>Garut, Sumedang, Tasikmalaya, Cirebon &amp; Pangandaran</li>
                            <li>Cianjur, Sukabumi, Bogor &amp; proyek khusus Jabodetabek</li>
                            <li>Pengiriman mesin, filter, lampu &amp; kimia ke seluruh Indonesia</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right: Verifiable Construction & Hydraulic Quality Gates -->
            <div class="lg:col-span-6 space-y-4">
                <p
                    class="text-xs font-bold uppercase tracking-[0.14em] text-gold-400"
                    data-i18n-en="FIELD QUALITY GATES"
                    data-i18n-id="STANDAR KONTROL MUTU LAPANGAN"
                >
                    STANDAR KONTROL MUTU LAPANGAN
                </p>
                <div class="space-y-3.5">
                    <div class="p-5 rounded-xl bg-white/[0.04] border border-white/12 flex items-start gap-4">
                        <span class="font-display text-lg font-bold text-gold-400 shrink-0">01</span>
                        <div>
                            <h3 class="font-sans font-bold text-sm sm:text-base text-white" data-i18n-en="Hydrostatic Pressure Test (2.5-3.0 Bar)" data-i18n-id="Uji Tekan Pipa Hydrostatic (2,5-3,0 Bar)">Uji Tekan Pipa Hydrostatic (2,5-3,0 Bar)</h3>
                            <p class="text-xs sm:text-[13px] text-white/80 leading-relaxed mt-1" data-i18n-en="All Class AW PVC circulation lines are pressure-tested for 24-48 hours before structural pouring to prevent hidden underground pipe leaks." data-i18n-id="Seluruh pipa PVC kelas AW diuji tekan 24-48 jam sebelum pengecoran struktur untuk mencegah kebocoran tersembunyi di bawah struktur kolam.">
                                Seluruh pipa PVC kelas AW diuji tekan 24-48 jam sebelum pengecoran struktur untuk mencegah kebocoran tersembunyi di bawah struktur kolam.
                            </p>
                        </div>
                    </div>
                    <div class="p-5 rounded-xl bg-white/[0.04] border border-white/12 flex items-start gap-4">
                        <span class="font-display text-lg font-bold text-gold-400 shrink-0">02</span>
                        <div>
                            <h3 class="font-sans font-bold text-sm sm:text-base text-white" data-i18n-en="4-6 Hour Turnover Rate &amp; TDH Sizing" data-i18n-id="Kalkulasi Turnover 4-6 Jam &amp; TDH Pompa">Kalkulasi Turnover 4-6 Jam &amp; TDH Pompa</h3>
                            <p class="text-xs sm:text-[13px] text-white/80 leading-relaxed mt-1" data-i18n-en="Pump capacity (HP) and sand filter diameter are matched mathematically to total pool volume and piping friction loss so electricity stays efficient." data-i18n-id="Kapasitas pompa dan diameter tabung sand filter dihitung sesuai kubikasi air kolam dan hambatan pipa agar filtrasi jernih dan listrik efisien.">
                                Kapasitas pompa dan diameter tabung sand filter dihitung sesuai kubikasi air kolam dan hambatan pipa agar filtrasi jernih dan listrik efisien.
                            </p>
                        </div>
                    </div>
                    <div class="p-5 rounded-xl bg-white/[0.04] border border-white/12 flex items-start gap-4">
                        <span class="font-display text-lg font-bold text-gold-400 shrink-0">03</span>
                        <div>
                            <h3 class="font-sans font-bold text-sm sm:text-base text-white" data-i18n-en="3 x 24 Hour Static Soak Test &amp; Written Warranty" data-i18n-id="Uji Rendam 3 x 24 Jam &amp; Serah Terima Tertulis">Uji Rendam 3 x 24 Jam &amp; Serah Terima Tertulis</h3>
                            <p class="text-xs sm:text-[13px] text-white/80 leading-relaxed mt-1" data-i18n-en="After multi-layer waterproofing and tiling, the pool basin undergoes a 72-hour static water level check accompanied by written handover documentation." data-i18n-id="Setelah waterproofing berlapis dan pemasangan mozaik selesai, bak kolam direndam air statis selama 3 x 24 jam disertai berita acara serah terima.">
                                Setelah waterproofing berlapis dan pemasangan mozaik selesai, bak kolam direndam air statis selama 3 x 24 jam disertai berita acara serah terima.
                            </p>
                        </div>
                    </div>
                    <div class="p-5 rounded-xl bg-white/[0.04] border border-white/12 flex items-start gap-4">
                        <span class="font-display text-lg font-bold text-gold-400 shrink-0">04</span>
                        <div>
                            <h3 class="font-sans font-bold text-sm sm:text-base text-white" data-i18n-en="Direct After-Sales &amp; Genuine Spare Parts" data-i18n-id="Dukungan Purna Jual &amp; Suku Cadang Resmi">Dukungan Purna Jual &amp; Suku Cadang Resmi</h3>
                            <p class="text-xs sm:text-[13px] text-white/80 leading-relaxed mt-1" data-i18n-id="Ketersediaan mechanical seal, impeller, o-ring, media pasir silika, dan bahan kimia dari 15 merek resmi tetap terjamin setelah kolam beroperasi." data-i18n-en="Genuine mechanical seals, impellers, O-rings, silica filter sand, and water chemicals across 15 official brands remain supported long after handover.">
                                Ketersediaan mechanical seal, impeller, o-ring, media pasir silika, dan bahan kimia dari 15 merek resmi tetap terjamin setelah kolam beroperasi.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="pt-2">
                    <a
                        class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-gold-400 hover:text-gold-300 underline underline-offset-4 min-h-[44px]"
                        href="<?= e(app_url('/manajemen-proyek')) ?>"
                        data-i18n-en="Read all 7 stages of our Project Management SOP"
                        data-i18n-id="Pelajari 7 tahapan lengkap SOP Manajemen Proyek kami"
                    >
                        Pelajari 7 tahapan lengkap SOP Manajemen Proyek kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 5: FORMULIR KONSULTASI & ESTIMASI RAB BANDUNG & JABAR (DIRECT CONVERSION) -->
    <section class="py-14 sm:py-20 bg-white border-b border-[#EFECE5]" id="form-estimasi">
        <div class="max-w-[1260px] mx-auto px-5 sm:px-8 lg:px-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-5">
                <p
                    class="text-xs font-bold uppercase tracking-[0.14em] text-[#8A621F]"
                    data-i18n-en="FREE INITIAL CONSULTATION"
                    data-i18n-id="KONSULTASI AWAL GRATIS"
                >
                    KONSULTASI AWAL GRATIS
                </p>
                <h2
                    class="font-display font-semibold text-2xl sm:text-3xl text-navy-900 leading-tight"
                    data-i18n-en="Request a Site Survey &amp; Written Pool Budget Estimate"
                    data-i18n-id="Minta Jadwal Survei Lokasi &amp; Estimasi RAB Kolam Renang"
                >
                    Minta Jadwal Survei Lokasi &amp; Estimasi RAB Kolam Renang
                </h2>
                <p
                    class="text-sm text-[#4A5668] leading-relaxed"
                    data-i18n-en="Fill out the short technical brief beside this section. Your specifications are formatted directly into a WhatsApp message to our Padalarang engineering desk (0821-1807-5560) with no intermediary."
                    data-i18n-id="Lengkapi data singkat di samping agar tim teknis kami di Padalarang dapat langsung meninjau ukuran lahan, kebutuhan sistem sirkulasi, atau kendala kolam Anda melalui WhatsApp resmi 0821-1807-5560."
                >
                    Lengkapi data singkat di samping agar tim teknis kami di Padalarang dapat langsung meninjau ukuran lahan, kebutuhan sistem sirkulasi, atau kendala kolam Anda melalui WhatsApp resmi 0821-1807-5560.
                </p>

                <div class="p-5 rounded-xl bg-cream-50 border border-[#E6DFD1] space-y-3 text-xs sm:text-[13px] text-[#4A5668]">
                    <p class="font-bold text-navy-900" data-i18n-en="What you receive from the initial consultation:" data-i18n-id="Yang Anda dapatkan saat konsultasi awal:">Yang Anda dapatkan saat konsultasi awal:</p>
                    <ul class="space-y-2 list-disc pl-4">
                        <li data-i18n-en="Circulation system recommendation (skimmer, semi-overflow, or full overflow) matched to your yard." data-i18n-id="Rekomendasi sistem sirkulasi (skimmer, semi-overflow, atau full overflow) sesuai luas lahan.">Rekomendasi sistem sirkulasi (skimmer, semi-overflow, atau full overflow) sesuai luas lahan.</li>
                        <li data-i18n-en="Pump power (HP) and sand filter sizing based on estimated water volume." data-i18n-id="Perkiraan spesifikasi pompa, tabung sand filter, dan kebutuhan ruang mesin.">Perkiraan spesifikasi pompa, tabung sand filter, dan kebutuhan ruang mesin.</li>
                        <li data-i18n-en="Site survey scheduling across Bandung Raya and West Java before finalizing the written BOQ." data-i18n-id="Penjadwalan survei lokasi untuk wilayah Bandung Raya dan Jawa Barat sebelum penyusunan RAB tertulis.">Penjadwalan survei lokasi untuk wilayah Bandung Raya dan Jawa Barat sebelum penyusunan RAB tertulis.</li>
                    </ul>
                </div>

                <div class="pt-1 text-xs text-[#4A5668] space-y-1">
                    <p class="font-semibold text-navy-900" data-i18n-en="Direct Operating Hours" data-i18n-id="Jam Operasional Resmi">Jam Operasional Resmi</p>
                    <p data-i18n-en="Monday - Saturday, 08:00 - 17:00 WIB | WhatsApp: 0821-1807-5560" data-i18n-id="Senin - Sabtu, 08:00 - 17:00 WIB | WhatsApp: 0821-1807-5560">Senin - Sabtu, 08:00 - 17:00 WIB | WhatsApp: 0821-1807-5560</p>
                </div>
            </div>

            <div class="lg:col-span-7 bg-cream-50 border border-[#E5DFD3] rounded-2xl p-6 sm:p-8 shadow-card-soft">
                <div class="hidden mb-5 p-4 rounded-xl bg-[#ECFDF3] border border-[#ABEFC6] text-[#067647] text-xs sm:text-sm font-medium" id="bjSuccessAlert" role="status">
                    Draf konsultasi siap dan tab WhatsApp resmi Dunia Pool &amp; Pond (0821-1807-5560) telah dibuka.
                </div>
                <div class="hidden mb-5 p-4 rounded-xl bg-[#FEF3F2] border border-[#FECDCA] text-[#B42318] text-xs sm:text-sm font-medium" id="bjErrorAlert" role="alert">
                    Mohon lengkapi bidang wajib yang ditandai merah terlebih dahulu.
                </div>

                <form class="space-y-4" id="bandungJabarForm" novalidate>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-navy-900 mb-1.5" for="bjName" data-i18n-en="Your Name *" data-i18n-id="Nama Anda *">Nama Anda *</label>
                            <input
                                autocomplete="name"
                                class="w-full min-h-[44px] px-3.5 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900"
                                data-i18n-placeholder-en="Your full name"
                                data-i18n-placeholder-id="Masukkan nama Anda"
                                id="bjName"
                                name="name"
                                placeholder="Masukkan nama Anda"
                                required
                                type="text"
                            />
                            <p class="text-[#B42318] text-xs mt-1 hidden" id="bjErrName">Isi nama minimal 2 karakter.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-navy-900 mb-1.5" for="bjCity" data-i18n-en="District / City in West Java *" data-i18n-id="Area / Kota di Bandung &amp; Jawa Barat *">Area / Kota di Bandung &amp; Jawa Barat *</label>
                            <input
                                class="w-full min-h-[44px] px-3.5 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900"
                                data-i18n-placeholder-en="E.g., Dago, Padalarang, Cimahi, Subang"
                                data-i18n-placeholder-id="Misal: Dago, Padalarang, Cimahi, Subang"
                                id="bjCity"
                                name="city"
                                placeholder="Misal: Dago, Padalarang, Cimahi, Subang"
                                required
                                type="text"
                            />
                            <p class="text-[#B42318] text-xs mt-1 hidden" id="bjErrCity">Isi lokasi proyek atau kecamatan/kota Anda.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-navy-900 mb-1.5" for="bjService" data-i18n-en="Service Needed *" data-i18n-id="Kebutuhan Layanan *">Kebutuhan Layanan *</label>
                            <select class="w-full min-h-[44px] px-3.5 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900" id="bjService" name="service">
                                <option value="Pembuatan Kolam Renang Baru">Pembuatan Kolam Renang Baru</option>
                                <option value="Renovasi & Perbaikan Kebocoran">Renovasi &amp; Perbaikan Kebocoran</option>
                                <option value="Instalasi Ruang Mesin / Pompa / Filter">Instalasi Ruang Mesin / Pompa / Filter</option>
                                <option value="Instalasi Heat Pump Pemanas Kolam">Instalasi Heat Pump Pemanas Kolam</option>
                                <option value="Perawatan Rutin & Penjernihan Air">Perawatan Rutin &amp; Penjernihan Air</option>
                                <option value="Pembelian Alat & Bahan Kimia Kolam">Pembelian Alat &amp; Bahan Kimia Kolam</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-navy-900 mb-1.5" for="bjSystem" data-i18n-en="Circulation System Preference" data-i18n-id="Pilihan Sistem Sirkulasi">Pilihan Sistem Sirkulasi</label>
                            <select class="w-full min-h-[44px] px-3.5 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900" id="bjSystem" name="system">
                                <option value="Belum menentukan (minta rekomendasi teknis)">Belum menentukan (minta rekomendasi)</option>
                                <option value="Sistem Skimmer Box">Sistem Skimmer Box</option>
                                <option value="Sistem Semi-Overflow">Sistem Semi-Overflow</option>
                                <option value="Sistem Full Overflow">Sistem Full Overflow</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-navy-900 mb-1.5" for="bjDimensions" data-i18n-en="Estimated Pool Size / Scope Details *" data-i18n-id="Perkiraan Ukuran Kolam atau Kendala Saat Ini *">Perkiraan Ukuran Kolam atau Kendala Saat Ini *</label>
                        <textarea
                            class="w-full px-3.5 py-2.5 rounded-lg border border-[#C9D0DC] bg-white text-sm text-navy-900 focus:border-navy-900 focus:ring-navy-900"
                            data-i18n-placeholder-en="E.g., 7m x 3m yard space, 1.4m depth, or describe pool leak / equipment needs..."
                            data-i18n-placeholder-id="Misal: ukuran lahan 7m x 3m, kedalaman 1,4m, atau jelaskan titik bocor / alat yang dicari..."
                            id="bjDimensions"
                            name="dimensions"
                            placeholder="Misal: ukuran lahan 7m x 3m, kedalaman 1,4m, atau jelaskan titik bocor / alat yang dicari..."
                            required
                            rows="4"
                        ></textarea>
                        <p class="text-[#B42318] text-xs mt-1 hidden" id="bjErrDimensions">Tuliskan uraian ukuran atau kebutuhan minimal 8 karakter.</p>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <button
                            class="flex-1 inline-flex items-center justify-center gap-2.5 bg-gold-400 hover:bg-gold-300 active:bg-gold-500 text-navy-950 font-semibold text-sm px-6 min-h-[48px] rounded-md shadow-sm transition-colors"
                            type="submit"
                        >
                            <span data-i18n-en="Send Brief to Official WhatsApp" data-i18n-id="Kirim ke WhatsApp Resmi">Kirim ke WhatsApp Resmi</span>
                            <?= render_icon('whatsapp-chat', 'w-4 h-4 shrink-0') ?>
                        </button>
                        <button
                            class="inline-flex items-center justify-center gap-2 bg-white hover:bg-cream-100 active:bg-cream-200 text-navy-900 border border-[#D4CCBC] font-semibold text-sm px-5 min-h-[48px] rounded-md transition-colors"
                            id="bjCopyBtn"
                            type="button"
                        >
                            <span data-i18n-en="Copy Consultation Text" data-i18n-id="Salin Teks Konsultasi">Salin Teks Konsultasi</span>
                        </button>
                    </div>

                    <p class="text-xs text-[#067647] font-semibold hidden" id="bjCopyAlert" role="status">
                        Teks konsultasi berhasil disalin ke papan klip.
                    </p>
                </form>
            </div>
        </div>
    </section>

    <!-- SECTION 6: FAQ TEKNIS KHUSUS BANDUNG & JAWA BARAT -->
    <section class="py-14 sm:py-20 bg-cream-50 reveal-up" id="faq-bandung">
        <div class="max-w-[960px] mx-auto px-5 sm:px-8 lg:px-10 space-y-8">
            <div class="space-y-2.5">
                <p
                    class="text-xs font-bold uppercase tracking-[0.14em] text-[#8A621F]"
                    data-i18n-en="COMMON QUESTIONS"
                    data-i18n-id="PERTANYAAN UMUM"
                >
                    PERTANYAAN UMUM
                </p>
                <h2
                    class="font-display font-semibold text-2xl sm:text-3xl text-navy-900 leading-tight"
                    data-i18n-en="Questions About Building &amp; Renovating Pools in Bandung &amp; West Java"
                    data-i18n-id="Tanya Jawab Seputar Jasa Kolam Renang di Bandung &amp; Jawa Barat"
                >
                    Tanya Jawab Seputar Jasa Kolam Renang di Bandung &amp; Jawa Barat
                </h2>
            </div>

            <div class="divide-y divide-[#E5DFD3] border border-[#E5DFD3] rounded-2xl overflow-hidden bg-white">
                <?php foreach ($bandungFaqs as $index => $faq): ?>
                    <details class="group bg-white" <?= $index === 0 ? 'open' : '' ?>>
                        <summary class="flex items-center justify-between gap-4 p-5 sm:p-6 min-h-[56px] text-sm sm:text-[15px] font-bold text-navy-900 hover:bg-cream-50 list-none select-none">
                            <span data-i18n-en="<?= e($faq['q_en']) ?>" data-i18n-id="<?= e($faq['q']) ?>"><?= e($faq['q']) ?></span>
                            <span aria-hidden="true" class="text-[#8A621F] font-bold text-lg group-open:rotate-45 transition-transform duration-150 shrink-0">+</span>
                        </summary>
                        <div class="px-5 sm:px-6 pb-6 text-xs sm:text-sm text-[#4A5668] leading-relaxed" data-i18n-en="<?= e($faq['a_en']) ?>" data-i18n-id="<?= e($faq['a']) ?>">
                            <?= e($faq['a']) ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php
$pageScripts = <<<'HTML'
<script>
    (function () {
        const form = document.getElementById('bandungJabarForm');
        const copyBtn = document.getElementById('bjCopyBtn');
        const successAlert = document.getElementById('bjSuccessAlert');
        const errorAlert = document.getElementById('bjErrorAlert');
        const copyAlert = document.getElementById('bjCopyAlert');

        function buildWaText() {
            const name = document.getElementById('bjName').value.trim();
            const city = document.getElementById('bjCity').value.trim();
            const service = document.getElementById('bjService').value;
            const system = document.getElementById('bjSystem').value;
            const dimensions = document.getElementById('bjDimensions').value.trim();

            return [
                'Halo Dunia Pool & Pond,',
                '',
                `Nama: ${name}`,
                `Lokasi Proyek: ${city}`,
                `Kebutuhan: ${service}`,
                `Sistem Sirkulasi: ${system}`,
                '',
                'Uraian Ukuran / Kebutuhan:',
                dimensions,
                '',
                'Sumber: Halaman Kolam Renang Bandung & Jawa Barat (duniapoolandpond.my.id/kolam-renang/bandung-jabar)'
            ].join('\n');
        }

        function setFieldState(inputId, errId, isInvalid) {
            const input = document.getElementById(inputId);
            const err = document.getElementById(errId);
            if (!input || !err) return;
            err.classList.toggle('hidden', !isInvalid);
            input.setAttribute('aria-invalid', isInvalid ? 'true' : 'false');
            input.classList.toggle('border-[#B42318]', isInvalid);
            input.classList.toggle('border-[#C9D0DC]', !isInvalid);
        }

        function validateForm() {
            const name = document.getElementById('bjName').value.trim();
            const city = document.getElementById('bjCity').value.trim();
            const dimensions = document.getElementById('bjDimensions').value.trim();

            const nameBad = name.length < 2;
            const cityBad = city.length < 2;
            const dimBad = dimensions.length < 8;

            setFieldState('bjName', 'bjErrName', nameBad);
            setFieldState('bjCity', 'bjErrCity', cityBad);
            setFieldState('bjDimensions', 'bjErrDimensions', dimBad);

            const hasError = nameBad || cityBad || dimBad;
            errorAlert?.classList.toggle('hidden', !hasError);
            if (hasError) {
                successAlert?.classList.add('hidden');
                const firstInvalid = document.querySelector('#bandungJabarForm [aria-invalid="true"]');
                if (firstInvalid) firstInvalid.focus();
            }
            return !hasError;
        }

        form?.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!validateForm()) return;
            const encoded = encodeURIComponent(buildWaText());
            successAlert?.classList.remove('hidden');
            window.open(`https://wa.me/6282118075560?text=${encoded}`, '_blank', 'noopener,noreferrer');
        });

        copyBtn?.addEventListener('click', function () {
            if (!validateForm()) return;
            const text = buildWaText();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    copyAlert?.classList.remove('hidden');
                    setTimeout(() => copyAlert?.classList.add('hidden'), 4000);
                });
            }
        });
    })();
</script>
HTML;

require __DIR__ . '/../includes/footer.php';
