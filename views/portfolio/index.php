<?php

/** @var yii\web\View $this */
/** @var app\models\CmsPage|null $page */
/** @var app\models\SiteSettings $settings */
/** @var string[] $categories */
/** @var app\models\Project[] $projects */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Interior Design Projects | NJ Interiors Bhubaneswar';
$this->params['meta_description'] = 'Explore residential and commercial interior design showcases curated by NJ Interiors in Bhubaneswar, Odisha.';
$this->params['canonical_url'] = Url::to(['/portfolio/index'], true);
?>

<!-- Header -->
<section class="py-16 md:py-24 bg-[#191919] text-[#F5F1E8] border-b border-[#B49A72]/20 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="nj-kicker nj-kicker-light mb-3">Projects &amp; Showcases</span>
        <h1 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-tight">
            Architectural Spaces &amp; Concept Studies
        </h1>
        <p class="mt-4 text-sm sm:text-base text-[#F5F1E8]/80 max-w-2xl mx-auto font-light leading-relaxed">
            An editorial gallery of residential, commercial, modular kitchen, custom furniture and architectural metalwork concepts. Placeholder records are clearly identified pending verified project uploads.
        </p>
    </div>
</section>

<!-- Filterable Projects Grid -->
<section class="py-16 md:py-24 bg-[#F5F1E8]" x-data="{ currentFilter: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Category Filters -->
        <div class="flex items-center justify-center flex-wrap gap-2.5 mb-12">
            <button type="button"
                    @click="currentFilter = 'all'"
                    class="chip"
                    :class="currentFilter === 'all' ? 'is-active' : ''">
                All Projects
            </button>
            <?php foreach ($categories as $cat): ?>
                <button type="button"
                        @click="currentFilter = '<?= Html::encode($cat) ?>'"
                        class="chip"
                        :class="currentFilter === '<?= Html::encode($cat) ?>' ? 'is-active' : ''">
                    <?= Html::encode($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($projects as $proj): ?>
                <article class="nj-card group overflow-hidden flex flex-col justify-between"
                         x-show="currentFilter === 'all' || currentFilter === '<?= Html::encode($proj->category) ?>'"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                    <a href="<?= Url::to(['/portfolio/view', 'slug' => $proj->slug]) ?>" class="block">
                        <div class="aspect-[16/11] img-zoom relative bg-[#191919]">
                            <img src="<?= Html::encode($proj->getCoverUrl()) ?>"
                                 alt="<?= Html::encode($proj->displayTitle()) ?> — NJ Interiors"
                                 loading="lazy"
                                 class="w-full h-full object-cover">

                            <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] uppercase font-semibold tracking-[0.18em] bg-[#191919]/85 text-[#F5F1E8] border border-[#B49A72]/40">
                                <?= Html::encode($proj->category) ?>
                            </span>

                            <?php if ($proj->isPlaceholder()): ?>
                                <span class="absolute top-4 right-4 px-2.5 py-1 rounded-full text-[9px] uppercase font-semibold tracking-[0.15em] bg-[#F5F1E8]/90 text-[#191919]">
                                    Placeholder
                                </span>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="p-6 flex flex-col justify-between flex-1">
                        <div>
                            <span class="text-[11px] uppercase tracking-[0.16em] text-[#918478] block mb-1.5">
                                <?= Html::encode($proj->displayLocation()) ?>
                                <?php if (!$proj->isPlaceholder() && $proj->carpet_area): ?>
                                    · <?= number_format($proj->carpet_area) ?> sq.ft.
                                <?php endif; ?>
                            </span>
                            <h2 class="font-editorial text-2xl font-semibold text-[#191919] group-hover:text-[#967D56] transition-colors mb-2">
                                <a href="<?= Url::to(['/portfolio/view', 'slug' => $proj->slug]) ?>">
                                    <?= Html::encode($proj->displayTitle()) ?>
                                </a>
                            </h2>
                            <p class="text-sm text-[#191919]/75 line-clamp-2 leading-relaxed">
                                <?= Html::encode($proj->summary) ?>
                            </p>
                        </div>

                        <div class="pt-4 mt-5 border-t border-[#918478]/15 flex items-center justify-between text-xs">
                            <span class="text-[#967D56] font-semibold uppercase tracking-[0.14em]">
                                <?= Html::encode($proj->budget_tier ?: 'Concept Study') ?>
                            </span>
                            <a href="<?= Url::to(['/portfolio/view', 'slug' => $proj->slug]) ?>"
                               class="text-[#191919] hover:text-[#967D56] font-semibold inline-flex items-center gap-1 transition-colors">
                                <span>Explore Study</span>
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
