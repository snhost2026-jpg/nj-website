<?php

/** @var yii\web\View $this */
/** @var app\models\CmsPage|null $page */
/** @var app\models\SiteSettings $settings */
/** @var array $extra */

use app\components\Media;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'About Us | Heritage & Creative Direction — NJ Interiors';
$this->params['meta_description'] = 'Discover NJ Interiors in Bhubaneswar, founded in 2016 by Creative Director Nitesh Jangda and rooted in a four-generation legacy of civil construction, carpentry and architectural metalwork.';
$this->params['canonical_url'] = Url::to(['/site/about'], true);

$directorPortraitPath = null;
foreach (['uploads/site/nitesh-jangda.webp', 'uploads/site/nitesh-jangda.jpg', 'uploads/site/director-portrait.webp', 'uploads/site/director-portrait.jpg', 'images/nitesh.png'] as $candidate) {
    if (is_file(Yii::getAlias('@app/web/' . $candidate))) {
        $directorPortraitPath = $candidate;
        break;
    }
}

$generations = [
    [
        'gen' => 'Generation 01',
        'title' => 'The Foundation',
        'subtitle' => 'Great-grandfather — Civil Contracting and Construction.',
        'detail' => 'Laid the earliest family bedrock in structural integrity, site discipline and built environments.',
    ],
    [
        'gen' => 'Generation 02',
        'title' => 'The Craft',
        'subtitle' => 'Grandfather — Carpentry and Skilled Woodworking.',
        'detail' => 'Refined hand-crafted joinery, timber selection and bespoke woodworking inside the family carpentry workshop.',
    ],
    [
        'gen' => 'Generation 03',
        'title' => 'The Innovation',
        'subtitle' => 'Father — Navadurga Engineering Works, Engineering and Architectural Metalwork.',
        'detail' => 'Expanded the family craft into industrial precision, engineering equipment, machinery, steel furniture and architectural metalwork.',
    ],
    [
        'gen' => 'Generation 04',
        'title' => 'The Vision',
        'subtitle' => 'Nitesh Jangda — Contemporary Interior Design and NJ Interiors, established in 2016.',
        'detail' => 'Unites multi-generational craft, engineering education and modern architectural aesthetics into bespoke residential and commercial spaces.',
    ],
];
?>

<!-- Editorial Page Header -->
<section class="relative py-20 md:py-28 bg-[#191919] text-[#F5F1E8] overflow-hidden">
    <div class="absolute inset-0 opacity-25">
        <img src="<?= Media::url('uploads/seed/neoclassical_bedroom.jpg') ?>"
             alt="Architectural interior craft at NJ Interiors"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-[#191919] via-[#191919]/80 to-[#191919]/70"></div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="nj-kicker nj-kicker-light mb-4">About NJ Interiors · Est. 2016</span>
        <h1 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-tight">
            A Legacy of Craftsmanship. A Vision for Modern Living.
        </h1>
        <p class="mt-5 text-base sm:text-lg text-[#F5F1E8]/80 max-w-2xl mx-auto font-light leading-relaxed">
            Designing Dreams. Creating Beautiful Spaces. From Bhubaneswar, Odisha, we craft refined residential and commercial interiors shaped by four generations of making.
        </p>
    </div>
</section>

<!-- Creative Director Profile -->
<section id="creative-director" class="py-20 md:py-28 bg-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <!-- Left Column: Portrait & Studio Facts -->
            <div class="lg:col-span-5 lg:sticky lg:top-28 reveal">
                <div class="rounded-2xl overflow-hidden border border-[#918478]/25 bg-[#191919] aspect-[4/5]">
                    <?php if ($directorPortraitPath): ?>
                        <img src="<?= Media::url($directorPortraitPath) ?>"
                             alt="Nitesh Jangda — Creative Director, NJ Interiors"
                             loading="lazy"
                             class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex flex-col items-center justify-center p-10 text-center heritage-grid-bg text-[#F5F1E8]">
                            <div class="w-28 h-28 rounded-full border border-[#B49A72]/50 overflow-hidden mb-6 bg-[#191919] p-1">
                                <img src="<?= Yii::getAlias('@web/images/logo.jpeg') ?>"
                                     alt="NJ Interiors Emblem"
                                     class="w-full h-full object-cover rounded-full">
                            </div>
                            <span class="font-editorial text-3xl text-[#FFFFFF] font-semibold">Nitesh Jangda</span>
                            <span class="mt-1 text-xs uppercase tracking-[0.22em] text-[#B49A72]">Creative Director | NJ Interiors</span>
                            <span class="mt-5 px-3.5 py-1.5 rounded-full border border-[#F5F1E8]/15 text-[10px] uppercase tracking-[0.18em] text-[#F5F1E8]/60">
                                Portrait Photograph Pending Upload
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-6 nj-card p-6 grid grid-cols-2 gap-4">
                    <div>
                        <span class="block text-[10px] uppercase tracking-[0.2em] text-[#918478] font-semibold">Established</span>
                        <span class="font-editorial text-2xl font-semibold text-[#191919]">2016</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-[0.2em] text-[#918478] font-semibold">Location</span>
                        <span class="font-editorial text-xl font-semibold text-[#191919]">Bhubaneswar, Odisha</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Creative Director Biography -->
            <div class="lg:col-span-7 reveal">
                <span class="nj-kicker mb-3">Creative Director Profile</span>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold text-[#191919] leading-tight">
                    Nitesh Jangda
                </h2>
                <p class="mt-2 text-xs font-semibold uppercase tracking-[0.22em] text-[#967D56]">
                    Creative Director | NJ Interiors
                </p>

                <h3 class="mt-8 font-editorial text-2xl sm:text-3xl font-semibold text-[#191919] border-l-2 border-[#B49A72] pl-5">
                    A Legacy of Craftsmanship. A Vision for Modern Living.
                </h3>

                <div class="mt-7 prose-nj">
                    <p>
                        For Nitesh Jangda, interior design is more than a profession — it is a passion deeply rooted in a four-generation legacy of craftsmanship, engineering and construction.
                    </p>
                    <p>
                        His family’s journey began with his great-grandfather, a respected civil contractor, followed by his grandfather’s carpentry workshop and his father’s entrepreneurial venture, Navadurga Engineering Works, specialising in engineering equipment, machinery, steel furniture and architectural metalwork.
                    </p>
                    <p>
                        Growing up surrounded by workshops, materials and skilled craftsmanship, Nitesh developed an early appreciation for design, construction and the art of transforming ideas into reality.
                    </p>
                    <p>
                        An Electronics Engineering graduate, he initially began his professional journey in technical support. However, his passion for creativity, architecture and interior spaces inspired him to pursue a different path.
                    </p>
                    <p>
                        In 2016, he founded NJ Interiors, bringing together his technical knowledge, creative vision and family’s rich heritage of craftsmanship.
                    </p>
                    <p>
                        Today, with over a decade of experience, he leads NJ Interiors with a design philosophy that seamlessly blends contemporary aesthetics, practical functionality and exceptional craftsmanship. His approach focuses on understanding each client’s personality, lifestyle and aspirations, translating them into thoughtfully designed spaces that are elegant, meaningful and timeless.
                    </p>
                    <p>
                        Under his creative direction, NJ Interiors continues to transform residential and commercial spaces through innovative concepts, meticulous execution and an unwavering commitment to quality.
                    </p>
                    <p>
                        His vision is simple: To create spaces that go beyond beauty — spaces that tell stories, inspire living and stand the test of time.
                    </p>
                </div>

                <div class="mt-8 p-6 rounded-2xl bg-[#FFFFFF] border border-[#B49A72]/40">
                    <p class="font-editorial text-2xl font-semibold text-[#191919] italic">
                        NJ Interiors — Crafting Luxury with Care.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- =========================================================================
     FOUR GENERATIONS OF CRAFTSMANSHIP HERITAGE TIMELINE
     ========================================================================= -->
<section id="heritage" class="py-20 md:py-32 bg-[#191919] text-[#F5F1E8] heritage-grid-bg border-y border-[#B49A72]/20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16 reveal">
            <span class="nj-kicker nj-kicker-light mb-3">Four Generations of Craftsmanship</span>
            <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#FFFFFF] leading-tight">
                A Lineage Built in Stone, Timber, Steel &amp; Architecture
            </h2>
            <p class="mt-4 text-sm sm:text-base text-[#F5F1E8]/75 font-light leading-relaxed">
                What sets NJ Interiors apart is not merely aesthetics—it is four continuous generations of building, woodworking and engineering mastery passed down through lived workshop craft.
            </p>
        </div>

        <!-- Archival Timeline -->
        <div class="relative">
            <!-- Vertical Connector Line -->
            <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-px -translate-x-1/2 bg-gradient-to-b from-[#B49A72]/10 via-[#B49A72]/60 to-[#B49A72]/10"></div>

            <div class="space-y-10 md:space-y-14">
                <?php foreach ($generations as $idx => $gen): ?>
                    <?php $isEven = ($idx % 2 === 0); ?>
                    <div class="relative grid grid-cols-1 md:grid-cols-12 gap-6 items-center reveal">
                        <!-- Connector Node -->
                        <div class="hidden md:flex absolute left-1/2 -translate-x-1/2 w-10 h-10 rounded-full bg-[#191919] border border-[#B49A72] items-center justify-center z-10 shadow-lg">
                            <span class="font-editorial text-sm font-semibold text-[#B49A72]">0<?= $idx + 1 ?></span>
                        </div>

                        <!-- Card -->
                        <div class="<?= $isEven ? 'md:col-span-5 md:col-start-1' : 'md:col-span-5 md:col-start-8' ?>">
                            <div class="nj-card-dark p-7 sm:p-8 relative">
                                <div class="flex items-center justify-between gap-3 mb-3">
                                    <span class="text-[11px] font-semibold uppercase tracking-[0.24em] text-[#B49A72]">
                                        <?= Html::encode($gen['gen']) ?>
                                    </span>
                                    <span class="w-8 h-px bg-[#B49A72]/50"></span>
                                </div>
                                <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-[#FFFFFF]">
                                    <?= Html::encode($gen['gen']) ?> — <?= Html::encode($gen['title']) ?>
                                </h3>
                                <p class="mt-2.5 text-sm font-medium text-[#F5F1E8]">
                                    <?= Html::encode($gen['subtitle']) ?>
                                </p>
                                <p class="mt-3 text-xs sm:text-sm text-[#F5F1E8]/70 leading-relaxed font-light">
                                    <?= Html::encode($gen['detail']) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Commitment & CTA -->
<section class="py-20 md:py-24 bg-[#F5F1E8]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
        <span class="nj-kicker mb-3">Begin Your Space</span>
        <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#191919] leading-tight">
            Let's Create Something Extraordinary.
        </h2>
        <p class="mt-4 text-base text-[#191919]/75 max-w-2xl mx-auto leading-relaxed">
            Every remarkable space begins with a conversation. Let us bring your vision to life with thoughtful design and exceptional craftsmanship.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
            <button type="button"
                    @click="$dispatch('open-inquiry-modal', { source: 'About Us CTA', message: 'Hello, I would like to schedule a consultation with Nitesh Jangda and NJ Interiors.' })"
                    class="nj-btn-primary">
                <span>Schedule Your Consultation</span>
            </button>
            <a href="<?= Url::to(['/portfolio/index']) ?>" class="nj-btn-outline">
                <span>Explore Projects</span>
            </a>
        </div>
    </div>
</section>
