<?php

/** @var yii\web\View $this */
/** @var app\models\CmsPage|null $page */
/** @var app\models\SiteSettings $settings */
/** @var app\models\UserQuery $model */

use app\models\Service;
use app\models\SiteSettings;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Contact Us | Book a Consultation — NJ Interiors Bhubaneswar';
$this->params['meta_description'] = 'Book an interior design consultation with Nitesh Jangda and NJ Interiors in Bhubaneswar, Odisha. Residential, commercial, modular kitchens, custom furniture and turnkey solutions.';
$this->params['canonical_url'] = Url::to(['/site/contact'], true);

$serviceList = Service::titleList();
$propertyTypes = Yii::$app->params['propertyTypes'] ?? [];
$budgetRanges = Yii::$app->params['budgetRanges'] ?? [];
?>

<!-- Header -->
<section class="py-16 md:py-24 bg-[#191919] text-[#F5F1E8] border-b border-[#B49A72]/20 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="nj-kicker nj-kicker-light mb-3">Contact Us</span>
        <h1 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-tight">
            Let's Create Something Extraordinary.
        </h1>
        <p class="mt-4 text-sm sm:text-base text-[#F5F1E8]/80 max-w-2xl mx-auto font-light leading-relaxed">
            Every remarkable space begins with a conversation. Let us bring your vision to life with thoughtful design and exceptional craftsmanship.
        </p>
    </div>
</section>

<!-- Main Contact Section -->
<section class="py-16 md:py-24 bg-[#F5F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <!-- Left Column: Studio Coordinates -->
            <div class="lg:col-span-5 flex flex-col gap-6 reveal">
                <div class="nj-card p-8 flex flex-col gap-6">
                    <div>
                        <span class="nj-kicker mb-2">Studio Coordinates</span>
                        <h2 class="font-editorial text-3xl font-semibold text-[#191919]">
                            NJ Interiors Studio
                        </h2>
                    </div>

                    <div class="p-4 rounded-xl bg-[#191919] text-[#F5F1E8] border border-[#B49A72]/35">
                        <span class="block text-[10px] uppercase tracking-[0.22em] text-[#B49A72] font-semibold">
                            Creative Direction
                        </span>
                        <span class="block font-editorial text-2xl font-semibold text-[#FFFFFF] mt-1">
                            <?= Html::encode($settings->owner_name ?: 'Nitesh Jangda') ?>
                        </span>
                        <span class="block text-xs text-[#F5F1E8]/70">
                            Creative Director · Established 2016
                        </span>
                    </div>

                    <div class="flex flex-col gap-5 text-sm">
                        <!-- Location -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-[#F5F1E8] border border-[#918478]/25 flex items-center justify-center text-[#967D56] shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[11px] uppercase tracking-[0.16em] text-[#918478] font-semibold">Studio Location</span>
                                <span class="text-[#191919] font-medium"><?= Html::encode($settings->address ?: 'Bhubaneswar, Odisha, India') ?></span>
                                <?php if ($settings->working_hours): ?>
                                    <span class="block text-xs text-[#918478] mt-0.5"><?= Html::encode($settings->working_hours) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-[#F5F1E8] border border-[#918478]/25 flex items-center justify-center text-[#967D56] shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[11px] uppercase tracking-[0.16em] text-[#918478] font-semibold">Telephone</span>
                                <?php if ($settings->hasVerifiedPhone()): ?>
                                    <a href="<?= SiteSettings::telHref($settings->phone_primary) ?>" class="text-[#191919] hover:text-[#967D56] font-semibold block">
                                        <?= Html::encode($settings->phone_primary) ?>
                                    </a>
                                    <?php if ($settings->phone_secondary): ?>
                                        <a href="<?= SiteSettings::telHref($settings->phone_secondary) ?>" class="text-xs text-[#918478] hover:text-[#967D56] block">
                                            <?= Html::encode($settings->phone_secondary) ?>
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-xs text-[#918478]">Contact number pending configuration in Studio CMS. Please submit the consultation form.</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-[#F5F1E8] border border-[#918478]/25 flex items-center justify-center text-[#967D56] shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[11px] uppercase tracking-[0.16em] text-[#918478] font-semibold">Email</span>
                                <?php if ($settings->hasVerifiedEmail()): ?>
                                    <a href="mailto:<?= Html::encode($settings->email) ?>" class="text-[#191919] hover:text-[#967D56] break-all font-medium">
                                        <?= Html::encode($settings->email) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-xs text-[#918478]">Official email pending configuration in Studio CMS.</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- YouTube Channel -->
                        <?php if (!empty(Yii::$app->params['brand']['youtubeUrl'])): ?>
                            <div class="flex items-start gap-3.5">
                                <div class="w-9 h-9 rounded-xl bg-[#F5F1E8] border border-[#918478]/25 flex items-center justify-center text-[#967D56] shrink-0">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-[11px] uppercase tracking-[0.16em] text-[#918478] font-semibold">YouTube</span>
                                    <a href="<?= Html::encode(Yii::$app->params['brand']['youtubeUrl']) ?>"
                                       target="_blank" rel="noopener noreferrer"
                                       class="text-[#191919] hover:text-[#967D56] font-medium transition-colors">
                                        @njinterior — Studio Films &amp; Walkthroughs
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- WhatsApp -->
                        <?php if ($settings->hasVerifiedWhatsapp()): ?>
                            <div class="pt-2">
                                <a href="<?= $settings->whatsappUrl('Hello Nitesh Jangda & NJ Interiors team, I am contacting you from your website.') ?>"
                                   target="_blank" rel="noopener noreferrer"
                                   class="nj-btn-dark w-full text-center">
                                    <span>Chat on WhatsApp (+<?= Html::encode($settings->getWhatsappDigits()) ?>)</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Map -->
                <?php if ($settings->map_embed_url): ?>
                    <div class="rounded-2xl overflow-hidden border border-[#918478]/25 h-64 bg-[#FFFFFF]">
                        <iframe src="<?= Html::encode($settings->map_embed_url) ?>"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="NJ Interiors Studio Location — Bhubaneswar, Odisha"></iframe>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Consultation Form -->
            <div class="lg:col-span-7 reveal">
                <div class="nj-card p-8 sm:p-11 border-[#B49A72]/40">
                    <div class="mb-8">
                        <span class="nj-kicker mb-2">Project Enquiry</span>
                        <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-[#191919]">
                            Schedule Your Consultation
                        </h2>
                        <p class="mt-1.5 text-sm text-[#918478]">
                            Share your spatial requirements below. We respond to every enquiry promptly.
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'contact-inquiry-form',
                        'options' => ['class' => 'lux-form flex flex-col gap-4'],
                        'enableClientValidation' => true,
                    ]); ?>

                    <!-- Honeypot Spam Prevention -->
                    <?= $form->field($model, 'website', ['template' => '{input}'])->textInput(['class' => 'hp-field', 'tabindex' => -1, 'autocomplete' => 'off', 'aria-hidden' => 'true']) ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?= $form->field($model, 'full_name')->textInput(['placeholder' => 'Your full name', 'class' => 'field-input'])->label('Full Name *') ?>
                        <?= $form->field($model, 'phone')->textInput(['placeholder' => '+91 98XXX XXXXX', 'class' => 'field-input'])->label('Mobile Number *') ?>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?= $form->field($model, 'email')->textInput(['placeholder' => 'you@example.com', 'class' => 'field-input'])->label('Email Address') ?>
                        <?= $form->field($model, 'preferred_location')->textInput(['placeholder' => 'e.g. Bhubaneswar, Odisha', 'class' => 'field-input'])->label('Project Location') ?>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?= $form->field($model, 'property_type')->dropDownList(
                            ['' => 'Select Property Type'] + array_map(fn($t) => $t['label'], $propertyTypes),
                            ['class' => 'field-input']
                        )->label('Property Type') ?>

                        <?= $form->field($model, 'selected_service')->dropDownList(
                            ['' => 'Select Required Service'] + $serviceList,
                            ['class' => 'field-input']
                        )->label('Required Services') ?>
                    </div>

                    <?= $form->field($model, 'estimated_budget')->dropDownList(
                        ['' => 'Select Estimated Budget'] + $budgetRanges,
                        ['class' => 'field-input']
                    )->label('Estimated Budget') ?>

                    <?= $form->field($model, 'message')->textarea(['rows' => 4, 'placeholder' => 'Describe your property, area, rooms, preferred timeline and design vision...', 'class' => 'field-input'])->label('Project Description') ?>

                    <div class="pt-3">
                        <button type="submit" class="nj-btn-primary w-full py-4 text-center">
                            <span>Schedule Your Consultation</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

        </div>
    </div>
</section>
