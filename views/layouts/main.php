<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\models\SiteSettings;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

AppAsset::register($this);
$settings = SiteSettings::get();
$currentRoute = Yii::$app->controller ? (string) Yii::$app->controller->route : '';
$isHome = ($currentRoute === 'site/index');

if ($isHome) {
    $pageTitle = $this->title ?: 'NJ Interiors | Luxury Interior Designers in Bhubaneswar';
} else {
    $rawTitle = trim((string) $this->title);
    if ($rawTitle === '') {
        $pageTitle = Html::encode($settings->meta_title ?: 'NJ Interiors | Luxury Interior Designers in Bhubaneswar');
    } elseif (stripos($rawTitle, 'NJ Interiors') !== false) {
        $pageTitle = Html::encode($rawTitle);
    } else {
        $pageTitle = Html::encode($rawTitle) . ' | NJ Interiors';
    }
}

$metaDesc = $this->params['meta_description']
    ?? $settings->meta_description
    ?? 'Discover NJ Interiors, a Bhubaneswar-based interior design studio established in 2016, blending generations of craftsmanship with modern residential and commercial design.';

$canonicalUrl = $this->params['canonical_url'] ?? Yii::$app->request->absoluteUrl;
$ogImage = $this->params['og_image'] ?? (Yii::$app->request->hostInfo . Yii::getAlias('@web/images/hero-poster.webp'));

$schemaData = [
    '@context' => 'https://schema.org',
    '@type' => 'InteriorDesign',
    'name' => 'NJ Interiors',
    'alternateName' => 'NJ Interiors Bhubaneswar',
    'description' => $metaDesc,
    'foundingDate' => '2016',
    'slogan' => 'Crafting Luxury with Care.',
    'url' => Url::home(true),
    'logo' => Yii::$app->request->hostInfo . Yii::getAlias('@web/images/logo.jpeg'),
    'image' => $ogImage,
    'founder' => [
        '@type' => 'Person',
        'name' => 'Nitesh Jangda',
        'jobTitle' => 'Creative Director',
    ],
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Bhubaneswar',
        'addressRegion' => 'Odisha',
        'addressCountry' => 'IN',
    ],
    'areaServed' => ['Bhubaneswar', 'Cuttack', 'Odisha', 'India'],
];
if ($settings->hasVerifiedPhone()) {
    $schemaData['telephone'] = $settings->phone_primary;
}
if ($settings->hasVerifiedEmail()) {
    $schemaData['email'] = $settings->email;
}
$sameAs = array_values(array_filter([
    $settings->facebook_url ?: (Yii::$app->params['brand']['facebookUrl'] ?? null),
    $settings->instagram_url ?: (Yii::$app->params['brand']['instagramUrl'] ?? null),
    Yii::$app->params['brand']['youtubeUrl'] ?? null,
]));
if (!empty($sameAs)) {
    $schemaData['sameAs'] = $sameAs;
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-full nj-loading">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?= Html::encode($metaDesc) ?>">
    <?= Html::csrfMetaTags() ?>
    <title><?= $pageTitle ?></title>
    <link rel="canonical" href="<?= Html::encode($canonicalUrl) ?>">

    <!-- Brand Favicons -->
    <link rel="icon" type="image/jpeg" href="<?= Yii::getAlias('@web/images/logo.jpeg') ?>">
    <link rel="apple-touch-icon" href="<?= Yii::getAlias('@web/images/logo.jpeg') ?>">

    <!-- Open Graph / Social Metadata -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="NJ Interiors">
    <meta property="og:title" content="<?= $pageTitle ?>">
    <meta property="og:description" content="<?= Html::encode($metaDesc) ?>">
    <meta property="og:url" content="<?= Html::encode($canonicalUrl) ?>">
    <meta property="og:image" content="<?= Html::encode($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $pageTitle ?>">
    <meta name="twitter:description" content="<?= Html::encode($metaDesc) ?>">
    <meta name="twitter:image" content="<?= Html::encode($ogImage) ?>">

    <!-- Google Fonts: Cormorant Garamond & Manrope -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Manrope"', 'sans-serif'],
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        editorial: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                    },
                    colors: {
                        ivory: '#F5F1E8',
                        charcoal: '#191919',
                        antique: '#B49A72',
                        taupe: '#918478',
                    }
                }
            }
        };
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- LocalBusiness / InteriorDesign Structured Data -->
    <script type="application/ld+json"><?= Json::encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

    <?php $this->head() ?>
    <noscript><style>#nj-preloader{display:none!important;}html.nj-loading{overflow:auto!important;}</style></noscript>
</head>
<body class="min-h-screen bg-[#F5F1E8] text-[#191919] font-sans antialiased flex flex-col">
<?php $this->beginBody() ?>

    <!-- Architectural Image-Sync Preloader -->
    <div id="nj-preloader" class="nj-preloader" role="status" aria-live="polite" aria-label="Loading NJ Interiors">
        <span class="nj-pl-corner nj-pl-corner--tl" aria-hidden="true"></span>
        <span class="nj-pl-corner nj-pl-corner--tr" aria-hidden="true"></span>
        <span class="nj-pl-corner nj-pl-corner--bl" aria-hidden="true"></span>
        <span class="nj-pl-corner nj-pl-corner--br" aria-hidden="true"></span>

        <div class="nj-pl-inner">
            <div class="nj-pl-emblem">
                <img src="<?= Yii::getAlias('@web/images/logo.jpeg') ?>" alt="NJ Interiors" loading="eager">
            </div>
            <p class="nj-pl-title">NJ <span>Interiors</span></p>
            <p class="nj-pl-tagline">Crafting Luxury with Care.</p>

            <div class="nj-pl-track" aria-hidden="true">
                <div id="nj-preloader-bar" class="nj-pl-bar"></div>
            </div>
            <p class="nj-pl-meta">
                <span>Loading Spaces</span>
                <span id="nj-preloader-pct" class="nj-pl-pct">0%</span>
            </p>
        </div>
    </div>

    <!-- Site Header -->
    <?= $this->render('_header') ?>

    <!-- Flash Notifications -->
    <div class="fixed top-20 right-4 sm:right-6 z-[110] flex flex-col gap-3 pointer-events-none max-w-md w-full">
        <?php foreach (['success', 'error', 'info', 'warning'] as $type): ?>
            <?php if (Yii::$app->session->hasFlash($type)): ?>
                <div class="pointer-events-auto toast-enter flex items-start gap-3 p-4 rounded-2xl shadow-xl border <?= $type === 'success' ? 'bg-[#191919] border-[#B49A72] text-[#F5F1E8]' : 'bg-red-950 border-red-400/50 text-red-50' ?>"
                     x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)">
                    <div class="shrink-0 mt-0.5">
                        <?php if ($type === 'success'): ?>
                            <svg class="w-5 h-5 text-[#B49A72]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        <?php else: ?>
                            <svg class="w-5 h-5 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 text-sm font-medium">
                        <?= Yii::$app->session->getFlash($type) ?>
                    </div>
                    <button type="button" @click="show = false" class="opacity-70 hover:opacity-100 shrink-0" aria-label="Dismiss notification">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!-- Main Content -->
    <main class="flex-grow nj-page-transition <?= $isHome ? '' : 'pt-20 md:pt-24' ?>">
        <?= $content ?>
    </main>

    <!-- Global Consultation Modal -->
    <?= $this->render('_inquiry_modal') ?>

    <!-- Floating WhatsApp Enquiry Button (uses verified centralised contact number when set) -->
    <?php
    $waHref = $settings->hasVerifiedWhatsapp()
        ? $settings->whatsappUrl('Hello Nitesh Jangda & NJ Interiors team, I would like to enquire about an interior design project.')
        : Url::to(['/site/contact']);
    $waExternal = $settings->hasVerifiedWhatsapp();
    ?>
    <aside aria-label="WhatsApp Enquiry" class="fixed bottom-5 right-5 z-40 flex items-center group">
        <a href="<?= Html::encode($waHref) ?>"
           <?= $waExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
           class="flex items-center gap-2.5 px-4 py-3 rounded-full bg-[#191919] text-[#F5F1E8] border border-[#B49A72]/50 shadow-xl hover:bg-[#B49A72] hover:text-[#191919] transition-all duration-300"
           aria-label="<?= $waExternal ? 'Enquire with NJ Interiors on WhatsApp' : 'Contact NJ Interiors (WhatsApp number pending configuration)' ?>"
           title="<?= $waExternal ? 'WhatsApp NJ Interiors' : 'WhatsApp number pending configuration — opens Contact page' ?>">
            <svg class="w-5 h-5 fill-current text-[#25D366] group-hover:text-[#191919] transition-colors shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
            <span class="hidden sm:inline text-[11px] font-semibold uppercase tracking-[0.16em]">
                WhatsApp Enquiry
            </span>
        </a>
    </aside>

    <!-- Footer -->
    <?= $this->render('_footer') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
