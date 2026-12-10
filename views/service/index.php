<?php

/** @var yii\web\View $this */
/** @var app\models\CmsPage|null $page */
/** @var app\models\SiteSettings $settings */
/** @var app\models\Service[] $services */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Interior Design Services in Bhubaneswar | NJ Interiors';
$this->params['meta_description'] = 'Explore Residential Interior Design, Commercial Interior Design, Modular Kitchens, Custom Furniture, Space Planning, Architectural Metalwork and Turnkey Interior Solutions by NJ Interiors.';
$this->params['canonical_url'] = Url::to(['/service/index'], true);
?>

<!-- Header -->
<section class="py-16 md:py-24 bg-[#191919] text-[#F5F1E8] border-b border-[#B49A72]/20 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="nj-kicker nj-kicker-light mb-3">Our Expertise</span>
        <h1 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-tight">
            Comprehensive Interior Design &amp; Craftsmanship
        </h1>
        <p class="mt-4 text-sm sm:text-base text-[#F5F1E8]/80 max-w-2xl mx-auto font-light leading-relaxed">
            From spatial planning and custom woodworking to architectural metalwork and turnkey execution — every discipline delivered with care.
        </p>
    </div>
</section>

<!-- Services Grid -->
<section class="py-20 md:py-28 bg-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($services as $idx => $svc): ?>
                <article class="nj-card group overflow-hidden flex flex-col justify-between reveal">
                    <a href="<?= Url::to(['/service/view', 'slug' => $svc->slug]) ?>" class="block">
                        <div class="aspect-[16/10] img-zoom relative bg-[#191919]">
                            <img src="<?= Html::encode($svc->getImageUrl()) ?>"
                                 alt="<?= Html::encode($svc->title) ?> — NJ Interiors Bhubaneswar"
                                 loading="lazy"
                                 class="w-full h-full object-cover">
                            <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-semibold uppercase tracking-[0.2em] bg-[#191919]/85 text-[#B49A72] border border-[#B49A72]/35">
                                0<?= $idx + 1 ?>
                            </span>
                        </div>
                    </a>

                    <div class="p-7 flex flex-col justify-between flex-1">
                        <div>
                            <h2 class="font-editorial text-2xl sm:text-3xl font-semibold text-[#191919] group-hover:text-[#967D56] transition-colors mb-2.5">
                                <a href="<?= Url::to(['/service/view', 'slug' => $svc->slug]) ?>">
                                    <?= Html::encode($svc->title) ?>
                                </a>
                            </h2>

                            <p class="text-sm text-[#191919]/75 leading-relaxed mb-5">
                                <?= Html::encode($svc->short_description) ?>
                            </p>

                            <?php $deliv = array_slice($svc->getDeliverables(), 0, 3); ?>
                            <?php if (!empty($deliv)): ?>
                                <ul class="space-y-1.5 mb-6 text-xs text-[#918478]">
                                    <?php foreach ($deliv as $del): ?>
                                        <li class="flex items-start gap-2">
                                            <span class="text-[#B49A72] mt-0.5">◆</span>
                                            <span><?= Html::encode($del) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>

                        <div class="pt-5 border-t border-[#918478]/15 flex items-center justify-between gap-4">
                            <a href="<?= Url::to(['/service/view', 'slug' => $svc->slug]) ?>"
                               class="text-xs font-semibold uppercase tracking-[0.16em] text-[#191919] hover:text-[#967D56] inline-flex items-center gap-1.5 transition-colors">
                                <span>Explore Discipline</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>

                            <button type="button"
                                    @click="$dispatch('open-inquiry-modal', { source: 'Service Directory', service: '<?= Html::encode($svc->title) ?>', message: 'Hello, I would like to enquire about <?= Html::encode($svc->title) ?> with NJ Interiors.' })"
                                    class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#967D56] hover:text-[#191919] transition-colors">
                                Enquire →
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
