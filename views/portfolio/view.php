<?php

/** @var yii\web\View $this */
/** @var app\models\Project $project */
/** @var app\models\SiteSettings $settings */
/** @var app\models\Project[] $moreProjects */

use app\components\Media;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $project->displayTitle() . ' | NJ Interiors';
$this->params['meta_description'] = $project->summary;
$this->params['canonical_url'] = Url::to(['/portfolio/view', 'slug' => $project->slug], true);
$gallery = $project->getGallery();
$isPlaceholder = $project->isPlaceholder();
?>

<!-- Header -->
<section class="py-16 md:py-24 bg-[#191919] text-[#F5F1E8] border-b border-[#B49A72]/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="<?= Url::to(['/portfolio/index']) ?>" class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.2em] text-[#F5F1E8]/70 hover:text-[#B49A72] transition-colors mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Back to Projects</span>
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-8">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="px-3 py-1 rounded-full text-[10px] uppercase font-semibold tracking-[0.18em] bg-[#B49A72]/20 text-[#B49A72] border border-[#B49A72]/40">
                        <?= Html::encode($project->category) ?>
                    </span>
                    <?php if ($isPlaceholder): ?>
                        <span class="px-3 py-1 rounded-full text-[10px] uppercase font-semibold tracking-[0.18em] bg-[#F5F1E8] text-[#191919]">
                            Temporary Placeholder
                        </span>
                    <?php elseif ($project->completion_year): ?>
                        <span class="text-xs text-[#F5F1E8]/70 font-mono"><?= Html::encode($project->completion_year) ?></span>
                    <?php endif; ?>
                </div>
                <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-[#FFFFFF] leading-tight">
                    <?= Html::encode($project->displayTitle()) ?>
                </h1>
                <p class="mt-4 text-base text-[#F5F1E8]/80 max-w-2xl font-light leading-relaxed">
                    <?= Html::encode($project->summary) ?>
                </p>
            </div>

            <!-- Metrics Strip -->
            <div class="lg:col-span-4 rounded-2xl p-6 bg-[#222222] border border-[#B49A72]/25 grid grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-[#F5F1E8]/55 uppercase tracking-wider block text-[10px]">Location</span>
                    <span class="font-semibold text-[#FFFFFF] mt-0.5 block"><?= Html::encode($project->displayLocation()) ?></span>
                </div>
                <div>
                    <span class="text-[#F5F1E8]/55 uppercase tracking-wider block text-[10px]">Area</span>
                    <span class="font-semibold text-[#FFFFFF] mt-0.5 block"><?= (!$isPlaceholder && $project->carpet_area) ? number_format($project->carpet_area) . ' sq.ft.' : 'Concept Scale' ?></span>
                </div>
                <div>
                    <span class="text-[#F5F1E8]/55 uppercase tracking-wider block text-[10px]">Scope</span>
                    <span class="font-semibold text-[#B49A72] mt-0.5 block"><?= Html::encode($project->budget_tier ?: 'Bespoke') ?></span>
                </div>
                <div>
                    <span class="text-[#F5F1E8]/55 uppercase tracking-wider block text-[10px]">Status</span>
                    <span class="font-semibold text-[#FFFFFF] mt-0.5 block"><?= Html::encode($isPlaceholder ? 'Placeholder' : ($project->completion_time ?: 'Delivered')) ?></span>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Before / After Comparison Slider -->
<?php if ($project->before_image): ?>
<section class="py-14 md:py-20 bg-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <span class="nj-kicker mb-2">Spatial Transformation</span>
                <h2 class="font-editorial text-3xl font-semibold text-[#191919]">Shell to Handover Comparison</h2>
            </div>
            <span class="text-xs text-[#918478]">Drag the slider to compare raw shell and finished concept</span>
        </div>

        <div class="stage aspect-[16/9] w-full border border-[#918478]/25 shadow-xl relative select-none"
             x-data="beforeAfterSlider(50)"
             :style="'--pos: ' + pos + '%'"
             @pointerdown="startDrag($event)">
            <img src="<?= Media::url($project->before_image) ?>"
                 alt="Raw architectural shell prior to interior execution"
                 class="stage-img z-0"
                 loading="lazy">

            <img src="<?= Html::encode($project->getCoverUrl()) ?>"
                 alt="<?= Html::encode($project->displayTitle()) ?>"
                 class="stage-img z-10 compare-after"
                 :style="'--pos: ' + pos + '%'">

            <div class="compare-handle" :style="'--pos: ' + pos + '%'">
                <span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l-3 3 3 3m8-6l3 3-3 3"/>
                    </svg>
                </span>
            </div>

            <input type="range" min="0" max="100" x-model.number="pos" @input="pos = Number($event.target.value)" class="compare-range" aria-label="Before and after comparison slider">

            <div class="compare-label left-4">Raw Shell</div>
            <div class="compare-label right-4 text-[#B49A72]">NJ Interiors</div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Case Study Narrative -->
<section class="py-16 md:py-24 bg-[#FFFFFF] border-y border-[#918478]/15">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="nj-card p-8 bg-[#FAF8F3]">
                <span class="nj-kicker mb-2">The Brief</span>
                <h3 class="font-editorial text-3xl font-semibold text-[#191919] mb-4">Project Brief</h3>
                <p class="text-sm text-[#191919]/80 leading-relaxed">
                    <?= nl2br(Html::encode($project->client_requirements ?: $project->summary)) ?>
                </p>
                <div class="pt-5 mt-6 border-t border-[#918478]/20 text-xs text-[#918478]">
                    Attribution: <strong class="text-[#191919]"><?= Html::encode($project->displayClient()) ?></strong>
                </div>
            </div>

            <div class="nj-card p-8 bg-[#FAF8F3]">
                <span class="nj-kicker mb-2">Execution</span>
                <h3 class="font-editorial text-3xl font-semibold text-[#191919] mb-4">Craft &amp; Architectural Approach</h3>
                <p class="text-sm text-[#191919]/80 leading-relaxed">
                    <?= nl2br(Html::encode($project->challenge_and_solution ?: 'Executed with disciplined space planning, bespoke carpentry, architectural metalwork and supervised finishing.')) ?>
                </p>
                <div class="pt-5 mt-6 border-t border-[#918478]/20 flex items-center justify-between text-xs">
                    <span class="text-[#918478]">Creative Direction:</span>
                    <span class="text-[#967D56] font-semibold"><?= Html::encode($settings->owner_name ?: 'Nitesh Jangda') ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Showcase -->
<?php if (!empty($gallery)): ?>
<section class="py-16 bg-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <span class="nj-kicker mb-2">Visual Archive</span>
            <h2 class="font-editorial text-3xl font-semibold text-[#191919]">Project Gallery</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($gallery as $img): ?>
                <div class="rounded-2xl overflow-hidden aspect-[16/10] img-zoom border border-[#918478]/20 bg-[#FFFFFF]">
                    <img src="<?= Media::url($img) ?>"
                         alt="<?= Html::encode($project->displayTitle()) ?> — NJ Interiors"
                         loading="lazy"
                         class="w-full h-full object-cover">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Bottom CTA -->
<section class="py-20 bg-[#191919] text-[#F5F1E8] text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h3 class="font-editorial text-3xl sm:text-4xl font-semibold text-[#FFFFFF] mb-4">
            Let's Create Something Extraordinary.
        </h3>
        <p class="text-sm sm:text-base text-[#F5F1E8]/75 mb-8 font-light leading-relaxed">
            Every remarkable space begins with a conversation. Schedule a consultation with Nitesh Jangda and NJ Interiors.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <button type="button"
                    @click="$dispatch('open-inquiry-modal', { source: 'Project Case Study', service: '<?= Html::encode($project->service?->title ?: 'Residential Interior Design') ?>', message: 'Hello, I would like to discuss a project inspired by <?= Html::encode($project->displayTitle()) ?>.' })"
                    class="nj-btn-primary">
                <span>Schedule Your Consultation</span>
            </button>
            <a href="<?= Url::to(['/site/contact']) ?>" class="nj-btn-outline-light">
                <span>Contact Us</span>
            </a>
        </div>
    </div>
</section>
