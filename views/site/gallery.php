<?php

/** @var yii\web\View $this */
/** @var app\models\SiteSettings $settings */
/** @var app\models\Project[] $projects */
/** @var array $galleryItems */

use app\components\Media;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Architectural Gallery | NJ Interiors Bhubaneswar';
$this->params['meta_description'] = 'Browse the NJ Interiors architectural gallery featuring residential living spaces, modular kitchens, commercial interiors, custom furniture and architectural metalwork.';
$this->params['canonical_url'] = Url::to(['/site/gallery'], true);

$categories = ['Residential', 'Commercial', 'Modular Kitchens', 'Custom Furniture', 'Architectural Metalwork'];
?>

<!-- Header -->
<section class="py-16 md:py-24 bg-[#191919] text-[#F5F1E8] border-b border-[#B49A72]/20 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="nj-kicker nj-kicker-light mb-3">Visual Archive</span>
        <h1 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-tight">
            The NJ Interiors Gallery
        </h1>
        <p class="mt-4 text-sm sm:text-base text-[#F5F1E8]/80 max-w-2xl mx-auto font-light leading-relaxed">
            A curated visual study of materials, natural light, bespoke joinery and architectural metalwork across residential and commercial spaces.
        </p>
    </div>
</section>

<!-- Filterable Gallery + Editorial Lightbox -->
<section class="py-16 md:py-24 bg-[#F5F1E8]"
         x-data="{
             activeCat: 'all',
             lightboxOpen: false,
             lightboxSrc: '',
             lightboxTitle: '',
             lightboxCat: '',
             openLightbox(src, title, cat) {
                 this.lightboxSrc = src;
                 this.lightboxTitle = title;
                 this.lightboxCat = cat;
                 this.lightboxOpen = true;
                 document.body.style.overflow = 'hidden';
             },
             closeLightbox() {
                 this.lightboxOpen = false;
                 document.body.style.overflow = '';
             }
         }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Category Filters -->
        <div class="flex items-center justify-center flex-wrap gap-2.5 mb-12">
            <button type="button"
                    @click="activeCat = 'all'"
                    class="chip"
                    :class="activeCat === 'all' ? 'is-active' : ''">
                All Spaces
            </button>
            <?php foreach ($categories as $cat): ?>
                <button type="button"
                        @click="activeCat = '<?= Html::encode($cat) ?>'"
                        class="chip"
                        :class="activeCat === '<?= Html::encode($cat) ?>' ? 'is-active' : ''">
                    <?= Html::encode($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Masonry-inspired Editorial Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php foreach ($galleryItems as $item): ?>
                <?php $imgUrl = Media::url($item['src']); ?>
                <figure class="nj-card group overflow-hidden cursor-pointer"
                        x-show="activeCat === 'all' || activeCat === '<?= Html::encode($item['category']) ?>'"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        @click="openLightbox('<?= Html::encode($imgUrl) ?>', '<?= Html::encode($item['title']) ?>', '<?= Html::encode($item['category']) ?>')">
                    <div class="aspect-[4/3] img-zoom relative bg-[#191919]">
                        <img src="<?= Html::encode($imgUrl) ?>"
                             alt="<?= Html::encode($item['alt']) ?>"
                             loading="lazy"
                             class="w-full h-full object-cover">
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-semibold uppercase tracking-[0.18em] bg-[#191919]/85 text-[#F5F1E8] border border-[#B49A72]/40">
                            <?= Html::encode($item['category']) ?>
                        </span>
                    </div>
                    <figcaption class="p-5 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-editorial text-xl font-semibold text-[#191919] group-hover:text-[#967D56] transition-colors">
                                <?= Html::encode($item['title']) ?>
                            </h2>
                            <span class="text-[11px] uppercase tracking-[0.16em] text-[#918478]">
                                Concept Reference · NJ Interiors
                            </span>
                        </div>
                        <span class="text-[#967D56] text-xs font-semibold uppercase tracking-wider shrink-0">View</span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>

        <!-- CTA -->
        <div class="mt-16 text-center">
            <button type="button"
                    @click="$dispatch('open-inquiry-modal', { source: 'Gallery CTA', message: 'Hello, I explored the NJ Interiors gallery and would like to discuss my project.' })"
                    class="nj-btn-primary">
                <span>Schedule Your Consultation</span>
            </button>
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div x-show="lightboxOpen"
         x-cloak
         @keydown.escape.window="closeLightbox()"
         class="fixed inset-0 z-[120] flex items-center justify-center p-4 sm:p-8 bg-[#191919]/92 backdrop-blur-sm"
         role="dialog"
         aria-modal="true">
        <button type="button"
                @click="closeLightbox()"
                class="absolute top-6 right-6 p-3 rounded-full bg-white/10 text-[#FFFFFF] hover:bg-[#B49A72] hover:text-[#191919] transition-colors"
                aria-label="Close image preview">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="max-w-5xl w-full" @click.away="closeLightbox()">
            <div class="rounded-2xl overflow-hidden border border-[#B49A72]/40 bg-[#191919]">
                <img :src="lightboxSrc" :alt="lightboxTitle" class="w-full max-h-[75vh] object-contain mx-auto">
            </div>
            <div class="mt-4 flex items-center justify-between text-[#F5F1E8]">
                <div>
                    <span class="text-[11px] uppercase tracking-[0.2em] text-[#B49A72] block" x-text="lightboxCat"></span>
                    <h3 class="font-editorial text-2xl font-semibold" x-text="lightboxTitle"></h3>
                </div>
                <button type="button"
                        @click="closeLightbox(); $dispatch('open-inquiry-modal', { source: 'Gallery Lightbox', message: 'Hello, I would like to discuss an interior style inspired by: ' + lightboxTitle })"
                        class="nj-btn-primary btn-sm">
                    <span>Enquire About This Look</span>
                </button>
            </div>
        </div>
    </div>
</section>
