<?php

/** @var yii\web\View $this */
/** @var app\models\CmsPage|null $page */
/** @var app\models\SiteSettings $settings */
/** @var app\models\HeroStyle[] $heroPresets */
/** @var array $heroPresetsJson */
/** @var app\models\Service[] $services */
/** @var app\models\Project[] $projects */
/** @var app\models\Testimonial[] $testimonials */

use app\components\Media;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

$this->title = 'NJ Interiors | Luxury Interior Designers in Bhubaneswar';
$this->params['meta_description'] = 'Discover NJ Interiors, a Bhubaneswar-based interior design studio established in 2016, blending generations of craftsmanship with modern residential and commercial design.';
$this->params['canonical_url'] = Url::to(['/site/index'], true);

$desktopPosterUrl = Yii::getAlias('@web/images/walkthrough-desktop-poster.webp');
$desktopSeqBaseUrl = Yii::getAlias('@web/images/walkthrough-desktop');
$desktopFrameCount = count(glob(Yii::getAlias('@app/web/images/walkthrough-desktop/frame_*.webp')) ?: []) ?: 224;
$mobilePosterUrl = Yii::getAlias('@web/images/mobile-hero-poster.webp');
$mobileSeqBaseUrl = Yii::getAlias('@web/images/mobile-hero-webp');
$mobileFrameCount = count(glob(Yii::getAlias('@app/web/images/mobile-hero-webp/frame_*.webp')) ?: []) ?: 68;

$projectCategories = [];
foreach ($projects as $proj) {
    if ($proj->category && !in_array($proj->category, $projectCategories, true)) {
        $projectCategories[] = $proj->category;
    }
}

$directorPortraitPath = null;
foreach (['uploads/site/nitesh-jangda.webp', 'uploads/site/nitesh-jangda.jpg', 'uploads/site/director-portrait.webp', 'uploads/site/director-portrait.jpg', 'images/nitesh.png'] as $candidate) {
    if (is_file(Yii::getAlias('@app/web/' . $candidate))) {
        $directorPortraitPath = $candidate;
        break;
    }
}

$philosophy = [
    [
        'num' => '01',
        'title' => 'Timeless Aesthetics',
        'text' => 'Composed proportions, restrained material palettes and enduring architectural clarity that transcend fleeting trends.',
    ],
    [
        'num' => '02',
        'title' => 'Thoughtful Functionality',
        'text' => 'Intelligent spatial planning, natural light flow and ergonomic detailing shaped around everyday living and working.',
    ],
    [
        'num' => '03',
        'title' => 'Exceptional Craftsmanship',
        'text' => 'Grounded in four generations of civil construction, woodworking and architectural metalwork precision.',
    ],
    [
        'num' => '04',
        'title' => 'Personalised Experiences',
        'text' => 'Every space is tailored closely to each client’s personality, lifestyle, aspirations and architectural context.',
    ],
];

$processSteps = [
    [
        'step' => '01',
        'title' => 'Discover',
        'text' => 'Understanding your lifestyle, functional needs, spatial constraints and architectural aspirations through an in-depth consultation.',
    ],
    [
        'step' => '02',
        'title' => 'Conceptualise',
        'text' => 'Developing spatial zoning, mood direction, material palettes and architectural concepts aligned with your vision.',
    ],
    [
        'step' => '03',
        'title' => 'Design',
        'text' => 'Translating concepts into detailed drawings, custom joinery specifications, metalwork details and 3D visualisations.',
    ],
    [
        'step' => '04',
        'title' => 'Execute',
        'text' => 'Disciplined site engineering, in-house craftsmanship, quality supervision and transparent milestone coordination.',
    ],
    [
        'step' => '05',
        'title' => 'Deliver',
        'text' => 'Careful finishing, final styling and a thorough walkthrough handover crafted for years of effortless living.',
    ],
];
?>

<!-- =========================================================================
     1. SCROLL-TRANSFORM CINEMATIC HERO WALKTHROUGH
     Desktop (>=768px): 210 WebP frames from 1_aXxm45vO_frames (16:9)
     Mobile  (<768px) : 68 portrait WebP frames (9:16)
     ========================================================================= -->
<section id="scroll-transform-hero" class="text-[#FFFFFF]">
    <div class="scroll-hero-sticky">
        <!-- Instant Poster Fallbacks (Viewport-matched) -->
        <img id="scroll-hero-poster-desktop"
             src="<?= Html::encode($desktopPosterUrl) ?>"
             alt=""
             class="hidden md:block absolute inset-0 w-full h-full object-cover z-0"
             aria-hidden="true">
        <img id="scroll-hero-poster-mobile"
             src="<?= Html::encode($mobilePosterUrl) ?>"
             alt=""
             class="md:hidden absolute inset-0 w-full h-full object-cover z-0"
             aria-hidden="true">

        <!-- Scroll-Scrubbed Canvas (Unfiltered Original Frames) -->
        <canvas id="scroll-hero-canvas"
                class="absolute inset-0 w-full h-full block z-[1]"
                data-desktop-base="<?= Html::encode($desktopSeqBaseUrl) ?>"
                data-desktop-frames="<?= $desktopFrameCount ?>"
                data-mobile-base="<?= Html::encode($mobileSeqBaseUrl) ?>"
                data-mobile-frames="<?= $mobileFrameCount ?>"
                data-version="<?= (int) @filemtime(Yii::getAlias('@app/web/images/walkthrough-desktop-poster.webp')) ?>"
                aria-hidden="true"></canvas>

        <!-- Scroll-Synced Editorial Captions (Hero + 4 Philosophy Pillars) -->
        <div class="relative z-20 w-full h-full max-w-5xl mx-auto">
            <!-- Opening Hero (0% - 19%) -->
            <div class="scroll-hero-caption is-active" data-min="0" data-max="0.19">
                <span class="inline-flex items-center gap-3 text-[11px] font-semibold tracking-[0.28em] uppercase text-[#B49A72] mb-6">
                    <span class="w-8 h-px bg-[#B49A72]"></span>
                    <span>NJ Interiors · Est. 2016 · Bhubaneswar</span>
                    <span class="w-8 h-px bg-[#B49A72]"></span>
                </span>

                <h1 class="font-editorial text-4xl sm:text-6xl lg:text-7xl font-semibold tracking-tight text-[#FFFFFF] leading-[1.06]">
                    Spaces Designed to Inspire.
                </h1>

                <p class="mt-6 text-base sm:text-lg text-[#F5F1E8]/85 max-w-2xl mx-auto font-light leading-relaxed">
                    Thoughtfully designed interiors that bring together timeless elegance, modern functionality and generations of craftsmanship.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="<?= Url::to(['/portfolio/index']) ?>" class="nj-btn-primary">
                        <span>Explore Our Projects</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <button type="button"
                            @click="$dispatch('open-inquiry-modal', { source: 'Hero Consultation CTA', message: 'Hello, I would like to book a design consultation with NJ Interiors.' })"
                            class="nj-btn-outline-light">
                        <span>Book a Consultation</span>
                    </button>
                </div>
            </div>

            <!-- Philosophy Scroll Captions (20% - 100%) -->
            <?php foreach ($philosophy as $idx => $item): ?>
                <?php
                $min = 0.20 + ($idx * 0.20);
                $max = ($idx === count($philosophy) - 1) ? 1.01 : ($min + 0.19);
                ?>
                <div class="scroll-hero-caption"
                     data-min="<?= number_format($min, 2, '.', '') ?>"
                     data-max="<?= number_format($max, 2, '.', '') ?>">
                    <span class="inline-flex items-center gap-3 text-[11px] font-semibold tracking-[0.28em] uppercase text-[#B49A72] mb-5">
                        <span class="w-8 h-px bg-[#B49A72]"></span>
                        <span><?= Html::encode($item['num']) ?> · NJ Interiors Philosophy</span>
                        <span class="w-8 h-px bg-[#B49A72]"></span>
                    </span>
                    <h2 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-[1.08] max-w-3xl">
                        <?= Html::encode($item['title']) ?>
                    </h2>
                    <p class="mt-5 text-base sm:text-lg text-[#F5F1E8]/85 max-w-xl mx-auto font-light leading-relaxed">
                        <?= Html::encode($item['text']) ?>
                    </p>
                    <?php if ($idx === count($philosophy) - 1): ?>
                        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                            <button type="button"
                                    @click="$dispatch('open-inquiry-modal', { source: 'Scroll Walkthrough CTA', message: 'Hello, I would like to schedule a design consultation with NJ Interiors.' })"
                                    class="nj-btn-primary">
                                <span>Book a Consultation</span>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Bottom HUD -->
        <div class="scroll-hero-hud">
            <div class="scroll-hero-progress-track">
                <div id="scroll-hero-bar" class="scroll-hero-progress-bar"></div>
            </div>
            <button type="button" id="scroll-hero-skip-btn" class="scroll-hero-skip">
                <span>Scroll to Transform</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>
    </div>
</section>

<!-- =========================================================================
     2. BRAND INTRODUCTION
     ========================================================================= -->
<section id="brand-introduction" class="py-20 md:py-32 bg-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <div class="lg:col-span-6 reveal">
                <span class="nj-kicker mb-4">Crafting Luxury with Care</span>
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#191919] leading-[1.12]">
                    A Legacy of Craftsmanship. A Vision for Modern Living.
                </h2>
                <p class="mt-6 text-base text-[#191919]/80 leading-relaxed font-normal">
                    Established in 2016, NJ Interiors brings together generations of craftsmanship, engineering expertise and contemporary design thinking. We create thoughtfully designed spaces that reflect individuality, enhance everyday living and stand the test of time.
                </p>
                <p class="mt-4 text-sm text-[#918478] leading-relaxed">
                    Designing Dreams. Creating Beautiful Spaces — across residential and commercial commissions in Bhubaneswar, Odisha and beyond.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="<?= Url::to(['/site/about']) ?>" class="nj-btn-dark">
                        <span>Explore About Us &amp; Heritage</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <a href="<?= Url::to(['/site/about', '#' => 'heritage']) ?>" class="nj-btn-outline">
                        <span>Four Generations of Craft</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 reveal">
                <div class="grid grid-cols-12 gap-4 items-stretch">
                    <div class="col-span-7 rounded-2xl overflow-hidden img-zoom border border-[#918478]/20 bg-[#FFFFFF]">
                        <img src="<?= Media::url('uploads/hero/20261101_9ddce80ba815f2e3a131.png') ?>"
                             alt="Contemporary residential interior living room by NJ Interiors Bhubaneswar"
                             loading="lazy"
                             class="w-full h-80 sm:h-[420px] object-cover">
                    </div>
                    <div class="col-span-5 flex flex-col gap-4">
                        <div class="rounded-2xl overflow-hidden img-zoom border border-[#918478]/20 bg-[#FFFFFF] flex-1">
                            <img src="<?= Media::url('uploads/seed/custom_furniture.jpg') ?>"
                                 alt="Custom furniture joinery and metalwork detail by NJ Interiors"
                                 loading="lazy"
                                 class="w-full h-full min-h-[160px] object-cover">
                        </div>
                        <div class="rounded-2xl bg-[#191919] text-[#F5F1E8] p-6 border border-[#B49A72]/30">
                            <span class="block text-[10px] uppercase tracking-[0.24em] text-[#B49A72] font-semibold">
                                Established
                            </span>
                            <span class="block font-editorial text-4xl font-semibold text-[#FFFFFF] mt-1">
                                2016
                            </span>
                            <span class="block text-xs text-[#F5F1E8]/70 mt-1">
                                Four-generation craft &amp; engineering lineage
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     INTERACTIVE STYLE CUSTOMIZER (LIVE MOOD, BEFORE/AFTER & SPECS)
     ========================================================================= -->
<?php if (!empty($heroPresetsJson)): ?>
<section id="style-customizer"
         class="py-20 md:py-28 bg-[#191919] text-[#F5F1E8] border-y border-[#B49A72]/20"
         x-data="heroCustomizer(<?= Html::encode(Json::encode($heroPresetsJson)) ?>)">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-10 reveal">
            <span class="nj-kicker nj-kicker-light mb-3">Interactive Style Studio</span>
            <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#FFFFFF] leading-tight">
                Explore Signature Aesthetics in Real Time
            </h2>
            <p class="mt-3 text-sm sm:text-base text-[#F5F1E8]/75 font-light leading-relaxed">
                Switch rooms, preview material palettes, simulate lighting moods, and compare raw site shells against finished architectural concepts.
            </p>
        </div>

        <!-- Room Category Switcher Tabs -->
        <div class="flex items-center justify-center mb-7 reveal">
            <div class="segmented">
                <template x-for="room in availableRooms" :key="room">
                    <button type="button"
                            @click="setRoom(room)"
                            :class="selectedRoom === room ? 'is-active' : ''"
                            x-text="room">
                    </button>
                </template>
            </div>
        </div>

        <!-- Main Showcase Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start reveal">

            <!-- Left / Center Stage (8 cols) -->
            <div class="lg:col-span-8 flex flex-col gap-4">
                <div class="stage aspect-[16/9] w-full border border-[#B49A72]/35 shadow-2xl relative select-none"
                     :data-light="lightingMode"
                     :class="[isSwapping ? 'is-swapping' : '', showBeforeAfter ? 'is-comparing' : '']"
                     :style="showBeforeAfter ? '--pos: ' + comparePos + '%' : ''"
                     @pointerdown="startCompareDrag($event)">

                    <!-- Before Layer -->
                    <img :src="currentPreset.before"
                         alt="Unfinished Room Shell"
                         class="stage-img before-layer z-0">

                    <!-- After Layer -->
                    <img :src="currentPreset.after"
                         :alt="currentPreset.style + ' — NJ Interiors'"
                         class="stage-img after-layer z-10"
                         :class="showBeforeAfter ? 'compare-after' : ''"
                         :style="showBeforeAfter ? '--pos: ' + comparePos + '%' : ''">

                    <!-- Split Handle -->
                    <div x-show="showBeforeAfter" class="compare-handle" :style="'--pos: ' + comparePos + '%'">
                        <span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l-3 3 3 3m8-6l3 3-3 3"/>
                            </svg>
                        </span>
                    </div>

                    <input x-show="showBeforeAfter"
                           type="range" min="0" max="100"
                           x-model.number="comparePos"
                           @input="comparePos = Number($event.target.value)"
                           class="compare-range"
                           aria-label="Before and after split slider">

                    <!-- Comparison Badges -->
                    <div x-show="showBeforeAfter" class="compare-label left-4">Raw Shell</div>
                    <div x-show="showBeforeAfter" class="compare-label right-4 text-[#B49A72] border-[#B49A72]/45">NJ Interiors</div>

                    <!-- Lighting & Vignette -->
                    <div class="light-overlay z-20"></div>
                    <div class="vignette z-20"></div>

                    <!-- Bottom Overlay Bar -->
                    <div class="absolute bottom-0 inset-x-0 p-4 sm:p-6 bg-gradient-to-t from-[#191919]/95 via-[#191919]/55 to-transparent z-30 pointer-events-none flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4">
                        <div class="pointer-events-auto">
                            <span class="text-[10px] sm:text-xs font-semibold tracking-[0.22em] text-[#B49A72] uppercase" x-text="currentPreset.room"></span>
                            <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-[#FFFFFF] tracking-wide" x-text="currentPreset.style"></h3>
                            <p class="text-xs text-[#F5F1E8]/80 max-w-md hidden sm:block mt-1 font-light" x-text="currentPreset.tagline"></p>
                        </div>

                        <div class="flex items-center gap-3 shrink-0 pointer-events-auto">
                            <button type="button"
                                    @click="toggleBeforeAfter()"
                                    class="nj-btn-outline-light btn-sm"
                                    :class="showBeforeAfter ? 'border-[#B49A72] text-[#B49A72]' : ''">
                                <svg class="w-4 h-4 text-[#B49A72]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                </svg>
                                <span x-text="showBeforeAfter ? 'Exit Split View' : 'Before / After'"></span>
                            </button>

                            <button type="button"
                                    @click="openBookModal()"
                                    class="nj-btn-primary btn-sm">
                                <span>Book This Look</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Lighting Mood Controller -->
                <div class="rounded-2xl bg-[#222222] border border-[#F5F1E8]/10 p-4 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#F5F1E8]/80">
                        <svg class="w-4 h-4 text-[#B49A72]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Simulate Lighting Mood:</span>
                    </div>
                    <div class="segmented">
                        <button type="button" @click="setLighting('warm')" :class="lightingMode === 'warm' ? 'is-active' : ''">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            <span>Warm Evening 2700K</span>
                        </button>
                        <button type="button" @click="setLighting('daylight')" :class="lightingMode === 'daylight' ? 'is-active' : ''">
                            <span class="w-2.5 h-2.5 rounded-full bg-sky-200"></span>
                            <span>Natural Daylight</span>
                        </button>
                        <button type="button" @click="setLighting('noir')" :class="lightingMode === 'noir' ? 'is-active' : ''">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#B49A72]"></span>
                            <span>Noir Lounge Mood</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Controls: Style Presets & Architectural Specs (4 cols) -->
            <div class="lg:col-span-4 flex flex-col gap-5">

                <!-- Signature Style Presets -->
                <div class="rounded-2xl bg-[#222222] border border-[#F5F1E8]/10 p-6 flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-semibold tracking-[0.22em] uppercase text-[#FFFFFF]">
                            Signature Style Presets
                        </h3>
                        <span class="text-[10px] text-[#918478] uppercase tracking-widest font-mono">
                            <span x-text="presetsForRoom.length"></span> Looks
                        </span>
                    </div>

                    <div class="flex flex-col gap-2.5">
                        <template x-for="p in presetsForRoom" :key="p.id">
                            <button type="button"
                                    @click="selectPreset(p.id)"
                                    class="preset flex items-center justify-between gap-3"
                                    :class="activePresetId === p.id ? 'is-active' : ''">
                                <div class="flex flex-col text-left">
                                    <span class="text-sm font-semibold text-[#FFFFFF] tracking-wide" x-text="p.style"></span>
                                    <span class="text-[11px] text-[#F5F1E8]/65 line-clamp-1" x-text="p.tagline"></span>
                                </div>
                                <div class="flex items-center -space-x-1 shrink-0">
                                    <template x-for="hex in (p.palette || []).slice(0, 3)" :key="hex">
                                        <span class="swatch" :style="'background-color: ' + hex"></span>
                                    </template>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Architectural Specs -->
                <div class="rounded-2xl bg-[#222222] border border-[#F5F1E8]/10 p-6 flex flex-col gap-4">
                    <h3 class="text-xs font-semibold tracking-[0.22em] uppercase text-[#FFFFFF] flex items-center gap-2">
                        <span class="text-[#B49A72]">✦</span>
                        <span>Architectural Specs</span>
                    </h3>

                    <div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#918478] block mb-2">
                            Curated Palette Swatches
                        </span>
                        <div class="flex items-center gap-2 flex-wrap">
                            <template x-for="hex in (currentPreset.palette || [])" :key="hex">
                                <div class="group/sw relative">
                                    <div class="swatch-lg cursor-pointer" :style="'background-color: ' + hex"></div>
                                    <span class="absolute -top-7 left-1/2 -translate-x-1/2 px-1.5 py-0.5 rounded bg-[#191919] border border-white/20 text-[9px] font-mono text-[#FFFFFF] opacity-0 group-hover/sw:opacity-100 transition-opacity whitespace-nowrap pointer-events-none" x-text="hex"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#F5F1E8]/10 flex flex-col gap-2.5 text-xs">
                        <template x-for="(spec, key) in (currentPreset.materials || {})" :key="key">
                            <div class="flex items-start justify-between gap-3">
                                <span class="text-[#B49A72] shrink-0 font-medium"
                                      x-text="(/^\d+$/.test(String(key))) ? '◆' : (key + ':')"></span>
                                <span class="text-[#F5F1E8]/90 font-light"
                                      :class="(/^\d+$/.test(String(key))) ? 'text-left flex-1' : 'text-right'"
                                      x-text="spec"></span>
                            </div>
                        </template>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- =========================================================================
     3. OUR EXPERTISE (7 ARCHITECTURAL IMAGE CARDS)
     ========================================================================= -->
<section class="py-20 md:py-28 bg-[#FFFFFF] border-y border-[#918478]/15">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14 reveal">
            <div class="max-w-2xl">
                <span class="nj-kicker mb-3">Our Expertise</span>
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#191919] leading-tight">
                    Architectural Disciplines Under One Studio
                </h2>
            </div>
            <a href="<?= Url::to(['/service/index']) ?>" class="nj-btn-outline btn-sm self-start md:self-auto">
                <span>View All Services</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach (array_slice($services, 0, 6) as $idx => $svc): ?>
                <?php
                $isTurnkey = ($svc->slug === 'turnkey-interior-solutions' && count($services) === 7 && $idx === 6);
                $cardSpan = $isTurnkey ? 'md:col-span-2 lg:col-span-3' : '';
                $aspectClass = $isTurnkey ? 'aspect-[16/9] lg:aspect-[21/7]' : 'aspect-[4/3]';
                ?>
                <a href="<?= Url::to(['/service/view', 'slug' => $svc->slug]) ?>"
                   class="group relative block rounded-2xl overflow-hidden border border-[#918478]/20 bg-[#191919] reveal <?= $cardSpan ?>">
                    <div class="<?= $aspectClass ?> w-full img-zoom relative">
                        <img src="<?= Html::encode($svc->getImageUrl()) ?>"
                             alt="<?= Html::encode($svc->title) ?> by NJ Interiors Bhubaneswar"
                             loading="lazy"
                             class="w-full h-full object-cover opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#191919]/90 via-[#191919]/25 to-transparent"></div>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-7 flex items-end justify-between gap-4">
                        <div class="max-w-xl">
                            <span class="block text-[10px] font-semibold uppercase tracking-[0.24em] text-[#B49A72] mb-1.5">
                                0<?= $idx + 1 ?> · Expertise
                            </span>
                            <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-[#FFFFFF] group-hover:text-[#B49A72] transition-colors">
                                <?= Html::encode($svc->title) ?>
                            </h3>
                            <p class="mt-1.5 text-xs sm:text-sm text-[#F5F1E8]/80 line-clamp-2 font-light">
                                <?= Html::encode($svc->short_description) ?>
                            </p>
                        </div>
                        <span class="shrink-0 w-10 h-10 rounded-full border border-[#F5F1E8]/30 group-hover:border-[#B49A72] group-hover:bg-[#B49A72] text-[#FFFFFF] group-hover:text-[#191919] flex items-center justify-center transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================================
     4. FEATURED PROJECTS (EDITORIAL GALLERY WITH CATEGORY FILTERS)
     ========================================================================= -->
<section class="py-20 md:py-28 bg-[#F5F1E8]" x-data="{ activeCat: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 reveal">
            <div class="max-w-2xl">
                <span class="nj-kicker mb-3">Featured Projects</span>
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#191919] leading-tight">
                    Curated Architectural Showcase
                </h2>
                <p class="mt-3 text-sm text-[#918478] max-w-xl">
                    Selected spatial concepts and portfolio showcases. Placeholder entries remain clearly marked until verified NJ Interiors project documentation is uploaded via the Studio CMS.
                </p>
            </div>
            <a href="<?= Url::to(['/portfolio/index']) ?>" class="nj-btn-outline btn-sm self-start md:self-auto">
                <span>View All Projects</span>
            </a>
        </div>

        <!-- Project Films: cinematic walkthrough reels (lazy-loaded, muted loop in view, click for full player) -->
        <?php
        $projectFilms = [
            ['file' => 'Sequence 08.MP4',  'type' => 'video/mp4',  'title' => 'Residence Walkthrough',      'tag' => 'Film 01 · Residential'],
            ['file' => 'Sequence 09.webm', 'type' => 'video/webm', 'title' => 'Material & Craft Study',      'tag' => 'Film 02 · Craftsmanship'],
            ['file' => 'Sequence 10.webm', 'type' => 'video/webm', 'title' => 'Light, Space & Proportion',   'tag' => 'Film 03 · Architecture'],
        ];
        $projectFilms = array_values(array_filter($projectFilms, static fn($f) => is_file(Yii::getAlias('@app/web/images/' . $f['file']))));
        ?>
        <?php if (!empty($projectFilms)): ?>
        <div class="mb-14 reveal"
             x-data="{ open: false, src: '', type: '', title: '',
                       play(s, t, ti) { this.src = s; this.type = t; this.title = ti; this.open = true; document.body.style.overflow = 'hidden'; this.$nextTick(() => { const v = this.$refs.modalVideo; v.load(); v.play().catch(() => {}); }); },
                       close() { this.open = false; document.body.style.overflow = ''; const v = this.$refs.modalVideo; v.pause(); v.removeAttribute('src'); v.load(); } }"
             @keydown.escape.window="open && close()">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <span class="nj-kicker">Project Films</span>
                <div class="flex items-center gap-5">
                    <span class="text-[11px] uppercase tracking-[0.2em] text-[#918478]">Tap a film to play</span>
                    <?php if (!empty(Yii::$app->params['brand']['youtubeUrl'])): ?>
                        <a href="<?= Html::encode(Yii::$app->params['brand']['youtubeUrl']) ?>"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#967D56] hover:text-[#191919] transition-colors">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                            <span>Watch on YouTube</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                <?php foreach ($projectFilms as $fi => $film): ?>
                    <?php
                    $filmUrl = Yii::getAlias('@web/images/' . rawurlencode($film['file']));
                    $isLead = ($fi === 0);
                    ?>
                    <button type="button"
                            @click="play('<?= Html::encode($filmUrl) ?>', '<?= Html::encode($film['type']) ?>', '<?= Html::encode($film['title']) ?>')"
                            class="film-card group relative block text-left rounded-2xl overflow-hidden bg-[#191919] border border-[#918478]/25 <?= $isLead ? 'md:col-span-8 aspect-[16/9]' : 'md:col-span-4 aspect-[16/9] md:aspect-auto' ?>"
                            aria-label="Play film: <?= Html::encode($film['title']) ?>">
                        <video class="film-video absolute inset-0 w-full h-full object-cover"
                               muted loop playsinline preload="none"
                               data-src="<?= Html::encode($filmUrl) ?>"
                               aria-hidden="true"></video>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#191919]/85 via-transparent to-transparent pointer-events-none"></div>

                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-semibold uppercase tracking-[0.18em] bg-[#191919]/80 text-[#F5F1E8] border border-[#B49A72]/40 backdrop-blur">
                            <?= Html::encode($film['tag']) ?>
                        </span>

                        <span class="film-play absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 rounded-full border border-[#F5F1E8]/60 bg-[#191919]/45 backdrop-blur flex items-center justify-center text-[#FFFFFF] transition-all duration-500 group-hover:bg-[#B49A72] group-hover:border-[#B49A72] group-hover:text-[#191919] group-hover:scale-110">
                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                        </span>

                        <span class="absolute bottom-0 inset-x-0 p-5 sm:p-6">
                            <span class="block font-editorial text-xl sm:text-2xl font-semibold text-[#FFFFFF]"><?= Html::encode($film['title']) ?></span>
                            <span class="block mt-1 text-[11px] uppercase tracking-[0.2em] text-[#B49A72]">NJ Interiors · Film Reel</span>
                        </span>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Full Player Modal -->
            <div x-show="open" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-[130] flex items-center justify-center p-4 sm:p-8 bg-[#191919]/95 backdrop-blur-sm"
                 role="dialog" aria-modal="true" :aria-label="title">
                <button type="button" @click="close()"
                        class="absolute top-5 right-5 p-3 rounded-full bg-white/10 text-[#FFFFFF] hover:bg-[#B49A72] hover:text-[#191919] transition-colors"
                        aria-label="Close film">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <div class="w-full max-w-5xl" @click.away="close()">
                    <div class="rounded-2xl overflow-hidden border border-[#B49A72]/40 bg-black">
                        <video x-ref="modalVideo" class="w-full max-h-[78vh]" controls playsinline preload="metadata">
                            <source :src="src" :type="type">
                        </video>
                    </div>
                    <p class="mt-4 font-editorial text-2xl font-semibold text-[#FFFFFF]" x-text="title"></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($projectCategories)): ?>
            <div class="flex flex-wrap items-center gap-2.5 mb-10 reveal">
                <button type="button"
                        @click="activeCat = 'all'"
                        class="chip"
                        :class="activeCat === 'all' ? 'is-active' : ''">
                    All
                </button>
                <?php foreach ($projectCategories as $cat): ?>
                    <button type="button"
                            @click="activeCat = '<?= Html::encode($cat) ?>'"
                            class="chip"
                            :class="activeCat === '<?= Html::encode($cat) ?>' ? 'is-active' : ''">
                        <?= Html::encode($cat) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Editorial Project Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($projects as $proj): ?>
                <article class="nj-card group overflow-hidden flex flex-col justify-between reveal"
                         x-show="activeCat === 'all' || activeCat === '<?= Html::encode($proj->category) ?>'"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                    <a href="<?= Url::to(['/portfolio/view', 'slug' => $proj->slug]) ?>" class="block">
                        <div class="aspect-[16/11] img-zoom relative bg-[#191919]">
                            <img src="<?= Html::encode($proj->getCoverUrl()) ?>"
                                 alt="<?= Html::encode($proj->displayTitle()) ?> — NJ Interiors"
                                 loading="lazy"
                                 class="w-full h-full object-cover">
                            <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-semibold uppercase tracking-[0.18em] bg-[#191919]/85 text-[#F5F1E8] border border-[#B49A72]/40">
                                <?= Html::encode($proj->category) ?>
                            </span>
                            <?php if ($proj->isPlaceholder()): ?>
                                <span class="absolute top-4 right-4 px-2.5 py-1 rounded-full text-[9px] font-semibold uppercase tracking-[0.15em] bg-[#F5F1E8]/90 text-[#191919]">
                                    Placeholder
                                </span>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="p-6 flex flex-col justify-between flex-1">
                        <div>
                            <span class="text-[11px] uppercase tracking-[0.16em] text-[#918478] block mb-1.5">
                                <?= Html::encode($proj->displayLocation()) ?>
                            </span>
                            <h3 class="font-editorial text-2xl font-semibold text-[#191919] group-hover:text-[#967D56] transition-colors">
                                <a href="<?= Url::to(['/portfolio/view', 'slug' => $proj->slug]) ?>">
                                    <?= Html::encode($proj->displayTitle()) ?>
                                </a>
                            </h3>
                            <p class="mt-2.5 text-sm text-[#191919]/75 line-clamp-2 leading-relaxed">
                                <?= Html::encode($proj->summary) ?>
                            </p>
                        </div>

                        <div class="pt-4 mt-5 border-t border-[#918478]/15 flex items-center justify-between text-xs">
                            <span class="font-semibold text-[#967D56] uppercase tracking-[0.14em]">
                                <?= Html::encode($proj->budget_tier ?: 'Architectural Concept') ?>
                            </span>
                            <a href="<?= Url::to(['/portfolio/view', 'slug' => $proj->slug]) ?>"
                               class="text-[#191919] hover:text-[#967D56] font-semibold inline-flex items-center gap-1 transition-colors">
                                <span>View Project</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================================
     5. MEET OUR CREATIVE DIRECTOR
     ========================================================================= -->
<section class="py-20 md:py-28 bg-[#191919] text-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <!-- Portrait Side -->
            <div class="lg:col-span-5 reveal">
                <div class="relative rounded-2xl overflow-hidden border border-[#B49A72]/35 bg-[#222222] aspect-[4/5]">
                    <?php if ($directorPortraitPath): ?>
                        <img src="<?= Media::url($directorPortraitPath) ?>"
                             alt="Nitesh Jangda, Creative Director at NJ Interiors"
                             loading="lazy"
                             class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex flex-col items-center justify-center p-10 text-center heritage-grid-bg">
                            <div class="w-28 h-28 rounded-full border border-[#B49A72]/50 overflow-hidden mb-6 bg-[#191919] p-1">
                                <img src="<?= Yii::getAlias('@web/images/logo.jpeg') ?>"
                                     alt="NJ Interiors Monogram — Nitesh Jangda"
                                     loading="lazy"
                                     class="w-full h-full object-cover rounded-full">
                            </div>
                            <span class="font-editorial text-3xl text-[#FFFFFF] font-semibold tracking-wide">
                                Nitesh Jangda
                            </span>
                            <span class="mt-1 text-xs uppercase tracking-[0.24em] text-[#B49A72]">
                                Creative Director · NJ Interiors
                            </span>
                            <span class="mt-5 px-3.5 py-1.5 rounded-full border border-[#F5F1E8]/15 text-[10px] uppercase tracking-[0.18em] text-[#F5F1E8]/60">
                                Portrait Photograph Pending Upload
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Introduction Side -->
            <div class="lg:col-span-7 reveal">
                <span class="nj-kicker nj-kicker-light mb-4">Meet Our Creative Director</span>
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#FFFFFF] leading-tight">
                    The Vision Behind NJ Interiors
                </h2>

                <div class="mt-6 pb-6 border-b border-[#F5F1E8]/12 flex flex-wrap items-baseline gap-x-4 gap-y-1">
                    <span class="font-editorial text-2xl sm:text-3xl font-semibold text-[#B49A72]">
                        Nitesh Jangda
                    </span>
                    <span class="text-xs uppercase tracking-[0.22em] text-[#F5F1E8]/70 font-medium">
                        Creative Director
                    </span>
                </div>

                <p class="mt-6 text-base sm:text-lg text-[#F5F1E8]/85 leading-relaxed font-light max-w-2xl">
                    Rooted in a four-generation legacy of craftsmanship, engineering and construction, Nitesh Jangda combines technical expertise with creative vision to deliver interiors that are elegant, functional and timeless.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <a href="<?= Url::to(['/site/about', '#' => 'creative-director']) ?>" class="nj-btn-primary">
                        <span>Discover His Story</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <a href="<?= Url::to(['/site/about', '#' => 'heritage']) ?>" class="nj-btn-outline-light">
                        <span>Four Generations of Craftsmanship</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     6. OUR DESIGN PHILOSOPHY (4 CORE PRINCIPLES)
     ========================================================================= -->
<section class="py-20 md:py-28 bg-[#FFFFFF] border-b border-[#918478]/15">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-14 reveal">
            <span class="nj-kicker mb-3">Our Design Philosophy</span>
            <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#191919] leading-tight">
                Guided by Four Enduring Principles
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($philosophy as $item): ?>
                <div class="nj-card p-8 flex flex-col justify-between reveal">
                    <div>
                        <span class="font-editorial text-4xl font-semibold text-[#B49A72] block mb-6">
                            <?= Html::encode($item['num']) ?>
                        </span>
                        <h3 class="font-editorial text-2xl font-semibold text-[#191919] mb-3">
                            <?= Html::encode($item['title']) ?>
                        </h3>
                        <p class="text-sm text-[#191919]/75 leading-relaxed">
                            <?= Html::encode($item['text']) ?>
                        </p>
                    </div>
                    <div class="mt-8 pt-4 border-t border-[#918478]/15">
                        <span class="text-[10px] uppercase tracking-[0.22em] text-[#918478] font-semibold">
                            NJ Interiors Standard
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================================
     7. OUR PROCESS (01 TO 05)
     ========================================================================= -->
<section class="py-20 md:py-28 bg-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <span class="nj-kicker mb-3">Our Process</span>
            <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#191919] leading-tight">
                From First Conversation to Considered Handover
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-5 relative">
            <?php foreach ($processSteps as $step): ?>
                <div class="nj-card p-6 sm:p-7 flex flex-col justify-between reveal">
                    <div>
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-[#918478]/20">
                            <span class="font-editorial text-3xl font-semibold text-[#B49A72]">
                                <?= Html::encode($step['step']) ?>
                            </span>
                            <span class="w-2 h-2 rounded-full bg-[#B49A72]"></span>
                        </div>
                        <h3 class="font-editorial text-2xl font-semibold text-[#191919] mb-3">
                            <?= Html::encode($step['step']) ?> — <?= Html::encode($step['title']) ?>
                        </h3>
                        <p class="text-xs sm:text-sm text-[#191919]/75 leading-relaxed">
                            <?= Html::encode($step['text']) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================================
     8. CONSULTATION SECTION
     ========================================================================= -->
<section class="py-20 md:py-28 bg-[#191919] text-[#F5F1E8] border-t border-[#B49A72]/20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
        <span class="nj-kicker nj-kicker-light mb-4">Private Consultation</span>
        <h2 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-tight">
            Let's Create Something Extraordinary.
        </h2>
        <p class="mt-6 text-base sm:text-lg text-[#F5F1E8]/80 max-w-2xl mx-auto font-light leading-relaxed">
            Every remarkable space begins with a conversation. Let us bring your vision to life with thoughtful design and exceptional craftsmanship.
        </p>

        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            <button type="button"
                    @click="$dispatch('open-inquiry-modal', { source: 'Homepage Consultation CTA', message: 'Hello, I would like to schedule a consultation with NJ Interiors.' })"
                    class="nj-btn-primary">
                <span>Schedule Your Consultation</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
            <a href="<?= Url::to(['/estimator/index']) ?>" class="nj-btn-outline-light">
                <span>Interior Cost Estimator</span>
            </a>
        </div>
    </div>
</section>
