<?php

use app\models\SiteSettings;
use yii\helpers\Url;

$settings = SiteSettings::get();
$currentRoute = Yii::$app->controller ? (string) Yii::$app->controller->route : '';
$isHome = ($currentRoute === 'site/index');

$navItems = [
    ['label' => 'About Us', 'url' => ['/site/about'], 'active' => ($currentRoute === 'site/about')],
    ['label' => 'Services', 'url' => ['/service/index'], 'active' => str_starts_with($currentRoute, 'service/')],
    ['label' => 'Projects', 'url' => ['/portfolio/index'], 'active' => str_starts_with($currentRoute, 'portfolio/')],
    ['label' => 'Gallery', 'url' => ['/site/gallery'], 'active' => ($currentRoute === 'site/gallery')],
    ['label' => 'Cost Estimator', 'url' => ['/estimator/index'], 'active' => ($currentRoute === 'estimator/index')],
    ['label' => 'Contact Us', 'url' => ['/site/contact'], 'active' => ($currentRoute === 'site/contact')],
];
?>

<header class="site-header fixed top-0 left-0 right-0 z-50 border-b py-3.5 md:py-4 px-4 sm:px-6 lg:px-10 <?= $isHome ? 'is-transparent' : 'is-solid' ?>"
        data-hero-transparent="<?= $isHome ? '1' : '0' ?>"
        x-data="{ mobileOpen: false }"
        :class="{ 'is-solid': mobileOpen }">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
        <!-- Brand Mark -->
        <?= $this->render('_logo', ['size' => 'md', 'showTagline' => true, 'tone' => 'auto']) ?>

        <!-- Desktop Navigation -->
        <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-4 xl:gap-6">
            <?php foreach ($navItems as $item): ?>
                <a href="<?= Url::to($item['url']) ?>"
                   class="nav-link whitespace-nowrap <?= $item['active'] ? 'active' : '' ?>">
                    <?= $item['label'] ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- Desktop Consultation CTA -->
        <div class="hidden lg:flex items-center gap-3 shrink-0">
            <button type="button"
                    @click="$dispatch('open-inquiry-modal', { source: 'Header Consultation Button', message: 'Hello, I would like to schedule a design consultation with NJ Interiors.' })"
                    class="nj-btn-primary btn-sm">
                <span>Book a Consultation</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Trigger -->
        <div class="lg:hidden flex items-center gap-2">
            <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="header-mobile-trigger p-2.5 rounded-lg border transition-colors focus:outline-none"
                    aria-label="Toggle navigation menu"
                    :aria-expanded="mobileOpen.toString()">
                <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 -translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-3"
         @click.away="mobileOpen = false"
         class="lg:hidden absolute top-full left-0 right-0 bg-[#F5F1E8] border-b border-[#918478]/25 shadow-2xl px-6 py-6 flex flex-col gap-3">
        <nav aria-label="Mobile Navigation" class="flex flex-col gap-1.5">
            <?php foreach ($navItems as $item): ?>
                <a href="<?= Url::to($item['url']) ?>"
                   @click="mobileOpen = false"
                   class="px-4 py-3 rounded-xl text-xs font-semibold tracking-[0.18em] uppercase transition-colors <?= $item['active'] ? 'bg-[#191919] text-[#F5F1E8]' : 'text-[#191919] hover:bg-[#191919]/5' ?>">
                    <?= $item['label'] ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="pt-3 border-t border-[#918478]/20 flex flex-col gap-2.5">
            <button type="button"
                    @click="mobileOpen = false; $dispatch('open-inquiry-modal', { source: 'Mobile Menu CTA', message: 'Hello, I would like to book a consultation with NJ Interiors.' })"
                    class="nj-btn-primary w-full text-center py-3">
                Book a Consultation
            </button>
        </div>
    </div>
</header>
