<?php

/** @var yii\web\View $this */
/** @var app\models\Service $service */
/** @var app\models\SiteSettings $settings */
/** @var app\models\Project[] $relatedProjects */
/** @var app\models\UserQuery $inquiryModel */

use app\components\Media;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = $service->meta_title ?: ($service->title . ' | NJ Interiors Bhubaneswar');
$this->params['meta_description'] = $service->meta_description ?: $service->short_description;
$this->params['canonical_url'] = Url::to(['/service/view', 'slug' => $service->slug], true);

$deliverables = $service->getDeliverables();
$tiers = $service->getMaterialTiers();
$gallery = $service->getGallery();
$propertyTypes = Yii::$app->params['propertyTypes'] ?? [];
$budgetRanges = Yii::$app->params['budgetRanges'] ?? [];
?>

<!-- Hero Banner -->
<section class="relative py-20 md:py-28 bg-[#191919] text-[#F5F1E8] overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="<?= Html::encode($service->getImageUrl()) ?>"
             alt="<?= Html::encode($service->title) ?> — NJ Interiors"
             class="w-full h-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-t from-[#191919] via-[#191919]/80 to-[#191919]/70"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <a href="<?= Url::to(['/service/index']) ?>" class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.2em] text-[#F5F1E8]/70 hover:text-[#B49A72] transition-colors mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>All Services</span>
        </a>

        <div class="max-w-3xl">
            <span class="nj-kicker nj-kicker-light mb-3">NJ Interiors Expertise</span>
            <h1 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-tight">
                <?= Html::encode($service->title) ?>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-[#F5F1E8]/80 font-light leading-relaxed">
                <?= Html::encode($service->short_description) ?>
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <button type="button"
                        onclick="document.getElementById('service-inquiry-box').scrollIntoView({ behavior: 'smooth' })"
                        class="nj-btn-primary">
                    <span>Book This Service</span>
                </button>
                <a href="<?= Url::to(['/estimator/index']) ?>" class="nj-btn-outline-light">
                    <span>Estimate Investment</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Content Body & Enquiry Form -->
<section class="py-16 md:py-24 bg-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <!-- Left Column -->
            <div class="lg:col-span-7 flex flex-col gap-12">
                <?php if ($service->full_description): ?>
                    <div class="prose-nj">
                        <h2>Scope &amp; Craftsmanship Approach</h2>
                        <?= $service->full_description ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($deliverables)): ?>
                    <div class="nj-card p-8">
                        <span class="nj-kicker mb-2">Deliverables</span>
                        <h3 class="font-editorial text-3xl font-semibold text-[#191919] mb-6">What We Deliver</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <?php foreach ($deliverables as $del): ?>
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#F5F1E8]/70 border border-[#918478]/20">
                                    <span class="w-5 h-5 rounded-full bg-[#B49A72]/25 text-[#191919] flex items-center justify-center text-[11px] shrink-0 mt-0.5 font-bold">✓</span>
                                    <span class="text-xs sm:text-sm text-[#191919] font-medium"><?= Html::encode($del) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($tiers)): ?>
                    <div>
                        <span class="nj-kicker mb-2">Material Specifications</span>
                        <h3 class="font-editorial text-3xl font-semibold text-[#191919] mb-6">Finishes &amp; Material Choices</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <?php foreach ($tiers as $tier): ?>
                                <div class="nj-card p-6">
                                    <span class="text-xs font-semibold text-[#967D56] uppercase tracking-[0.18em] block mb-2">
                                        <?= Html::encode($tier['name']) ?>
                                    </span>
                                    <p class="text-xs sm:text-sm text-[#191919]/75 leading-relaxed">
                                        <?= Html::encode($tier['text']) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($gallery)): ?>
                    <div>
                        <span class="nj-kicker mb-2">Visual Reference</span>
                        <h3 class="font-editorial text-3xl font-semibold text-[#191919] mb-6">Architectural Gallery</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <?php foreach ($gallery as $gImg): ?>
                                <div class="rounded-2xl overflow-hidden aspect-[16/10] img-zoom border border-[#918478]/20 bg-[#FFFFFF]">
                                    <img src="<?= Media::url($gImg) ?>"
                                         alt="<?= Html::encode($service->title) ?> reference by NJ Interiors"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Sticky Consultation Form -->
            <div class="lg:col-span-5 lg:sticky lg:top-28" id="service-inquiry-box">
                <div class="nj-card p-7 sm:p-8 border-[#B49A72]/40 shadow-lg">
                    <div class="mb-6">
                        <span class="nj-kicker mb-2">Service Enquiry</span>
                        <h3 class="font-editorial text-3xl font-semibold text-[#191919]">
                            Consult on <?= Html::encode($service->title) ?>
                        </h3>
                        <p class="text-xs sm:text-sm text-[#918478] mt-1">
                            Share your project details. Nitesh Jangda and the NJ Interiors team will respond promptly.
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'service-view-inquiry-form',
                        'options' => ['class' => 'lux-form flex flex-col gap-3'],
                        'enableClientValidation' => true,
                    ]); ?>

                    <?= $form->field($inquiryModel, 'website', ['template' => '{input}'])->textInput(['class' => 'hp-field', 'tabindex' => -1, 'autocomplete' => 'off']) ?>
                    <?= $form->field($inquiryModel, 'selected_service', ['template' => '{input}'])->hiddenInput(['value' => $service->title]) ?>

                    <?= $form->field($inquiryModel, 'full_name')->textInput(['placeholder' => 'Your full name', 'class' => 'field-input'])->label('Full Name *') ?>
                    <?= $form->field($inquiryModel, 'phone')->textInput(['placeholder' => '+91 98XXX XXXXX', 'class' => 'field-input'])->label('Mobile Number *') ?>
                    <?= $form->field($inquiryModel, 'email')->textInput(['placeholder' => 'you@example.com', 'class' => 'field-input'])->label('Email Address') ?>
                    <?= $form->field($inquiryModel, 'preferred_location')->textInput(['placeholder' => 'e.g. Bhubaneswar, Odisha', 'class' => 'field-input'])->label('Project Location') ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <?= $form->field($inquiryModel, 'property_type')->dropDownList(
                            ['' => 'Select Type'] + array_map(fn($t) => $t['label'], $propertyTypes),
                            ['class' => 'field-input']
                        )->label('Property Type') ?>

                        <?= $form->field($inquiryModel, 'estimated_budget')->dropDownList(
                            ['' => 'Select Budget'] + $budgetRanges,
                            ['class' => 'field-input']
                        )->label('Estimated Budget') ?>
                    </div>

                    <?= $form->field($inquiryModel, 'message')->textarea(['rows' => 3, 'placeholder' => "Share your requirements for {$service->title}...", 'class' => 'field-input'])->label('Project Description') ?>

                    <div class="pt-2">
                        <button type="submit" class="nj-btn-primary w-full py-3.5 text-center">
                            <span>Request Consultation</span>
                        </button>
                    </div>

                    <?php if ($settings->hasVerifiedWhatsapp()): ?>
                        <div class="pt-2 text-center">
                            <a href="<?= $settings->whatsappUrl("Hello Nitesh Jangda, I would like to enquire about {$service->title} at NJ Interiors.") ?>"
                               target="_blank" rel="noopener noreferrer"
                               class="text-xs text-[#967D56] hover:text-[#191919] font-semibold inline-flex items-center gap-1.5">
                                <span>Or connect directly on WhatsApp →</span>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

        </div>
    </div>
</section>
