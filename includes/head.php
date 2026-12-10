<?php

declare(strict_types=1);

$siteOrigin = 'https://www.duniapoolandpond.my.id';
$pageTitle = $pageTitle ?? 'Dunia Pool & Pond — The Pool Specialist Sejak 1997';
$metaDescription = $metaDescription ?? 'Dunia Pool & Pond adalah spesialis konstruksi kolam renang, sistem sirkulasi & filtrasi, pengadaan peralatan filter & pompa, bahan kimia, serta perawatan kolam sejak 1997 di Padalarang, Bandung Barat.';
$pageCanonical = $pageCanonical ?? ($siteOrigin . '/');
$pageRobots = $pageRobots ?? 'index, follow';
$pageOgType = $pageOgType ?? 'website';
$pageOgImage = $pageOgImage ?? ($siteOrigin . '/images/hero/kolam-villa.jpg');
$pageOgImageAlt = $pageOgImageAlt ?? 'Dunia Pool & Pond, spesialis konstruksi dan peralatan kolam renang sejak 1997';
$pageSchemas = $pageSchemas ?? [];
$bodyClass = $bodyClass ?? 'bg-white text-navy-900 font-sans antialiased selection:bg-gold-400/30 selection:text-navy-950 flex flex-col min-h-screen';
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-2TE1QECCQB"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-2TE1QECCQB');
    </script>

    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= e($pageTitle) ?></title>
    <meta content="<?= e($metaDescription) ?>" name="description" />
    <meta content="<?= e($pageRobots) ?>" name="robots" />
<?php if ($pageCanonical !== ''): ?>
    <link href="<?= e($pageCanonical) ?>" rel="canonical" />
<?php endif; ?>
    <meta content="<?= e($pageOgType) ?>" property="og:type" />
    <meta content="id_ID" property="og:locale" />
    <meta content="Dunia Pool &amp; Pond" property="og:site_name" />
    <meta content="<?= e($pageTitle) ?>" property="og:title" />
    <meta content="<?= e($metaDescription) ?>" property="og:description" />
<?php if ($pageCanonical !== ''): ?>
    <meta content="<?= e($pageCanonical) ?>" property="og:url" />
<?php endif; ?>
    <meta content="<?= e($pageOgImage) ?>" property="og:image" />
    <meta content="<?= e($pageOgImageAlt) ?>" property="og:image:alt" />
    <meta content="summary_large_image" name="twitter:card" />
    <meta content="<?= e($pageTitle) ?>" name="twitter:title" />
    <meta content="<?= e($metaDescription) ?>" name="twitter:description" />
    <meta content="<?= e($pageOgImage) ?>" name="twitter:image" />
    <link href="<?= e(resolve_image('images/brand/favicon-dpp', app_url('/images/brand/favicon-dpp.png'))) ?>" rel="icon" type="image/png" />
<?php foreach ($pageSchemas as $schemaItem): ?>
    <script type="application/ld+json"><?= json_encode($schemaItem, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>

    <!-- Google Fonts: Playfair Display (Editorial Serif) & Plus Jakarta Sans (Corporate UI Sans) -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            950: '#071322',
                            900: '#09182B',
                            850: '#0A1C32',
                            800: '#0E223B',
                            700: '#162F4F',
                        },
                        gold: {
                            300: '#EDD093',
                            400: '#DFB465',
                            500: '#CFA04E',
                            600: '#B8893A',
                            700: '#966D28',
                        },
                        cream: {
                            50: '#FBFAF8',
                            100: '#F6F2EA',
                            200: '#EDE6D8',
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'Cambria', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
                    },
                    boxShadow: {
                        'card-soft': '0 4px 24px rgba(9, 24, 43, 0.045)',
                        'card-hover': '0 14px 34px rgba(9, 24, 43, 0.09)',
                    }
                }
            }
        };
    </script>
    <style>
        a[href], button:not(:disabled), summary, select, label[for], [role="button"] {
            cursor: pointer;
        }
        button:disabled, input:disabled, select:disabled, textarea:disabled {
            cursor: not-allowed;
        }
        :focus-visible {
            outline: 2px solid #DFB465;
            outline-offset: 2px;
        }
        @media (prefers-reduced-motion: no-preference) {
            .reveal-up {
                opacity: 0;
                transform: translateY(18px);
                transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .reveal-up.is-visible {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '2556612014832848');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=2556612014832848&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
</head>
<body class="<?= e($bodyClass) ?>">
<a class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2 focus:rounded-md focus:bg-gold-400 focus:text-navy-900 focus:font-semibold focus:text-sm focus:shadow-lg" href="#main-content">
    Lewati ke konten utama
</a>
