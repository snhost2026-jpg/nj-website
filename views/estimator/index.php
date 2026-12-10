<?php

/** @var yii\web\View $this */
/** @var app\models\CmsPage|null $page */
/** @var app\models\SiteSettings $settings */
/** @var array $types */
/** @var array $rates */
/** @var array $breakdown */
/** @var app\models\UserQuery $model */

use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Interior Cost Estimator | NJ Interiors Bhubaneswar';
$this->params['meta_description'] = 'Estimate the interior design investment for your apartment, villa or commercial space in Bhubaneswar with NJ Interiors.';
$this->params['canonical_url'] = Url::to(['/estimator/index'], true);

$configJson = [
    'types' => $types,
    'rates' => $rates,
    'breakdown' => $breakdown,
    'whatsappNumber' => $settings->getWhatsappDigits(),
];
?>

<!-- Header -->
<section class="py-16 md:py-24 bg-[#191919] text-[#F5F1E8] border-b border-[#B49A72]/20 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="nj-kicker nj-kicker-light mb-3">Investment Planning</span>
        <h1 class="font-editorial text-4xl sm:text-6xl font-semibold text-[#FFFFFF] leading-tight">
            Interior Cost Estimator
        </h1>
        <p class="mt-4 text-sm sm:text-base text-[#F5F1E8]/80 max-w-2xl mx-auto font-light leading-relaxed">
            Calculate an indicative investment range and category allocation for your residential or commercial space.
        </p>
    </div>
</section>

<!-- Calculator Section -->
<section class="py-16 md:py-24 bg-[#F5F1E8]"
         x-data="costEstimator(<?= Html::encode(Json::encode($configJson)) ?>)">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Left Controls & Save Form -->
            <div class="lg:col-span-7 flex flex-col gap-7">
                <!-- Step 1 -->
                <div class="nj-card p-7">
                    <span class="nj-kicker mb-2">Step 01</span>
                    <h2 class="font-editorial text-2xl font-semibold text-[#191919] mb-4">Property Type</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <template x-for="(cfg, key) in types" :key="key">
                            <button type="button"
                                    @click="propertyType = key; updateDefaultArea();"
                                    class="opt-card flex flex-col items-start text-left"
                                    :class="propertyType === key ? 'is-active' : ''">
                                <span class="text-sm font-bold text-[#191919]" x-text="key"></span>
                                <span class="text-[11px] text-[#918478]" x-text="cfg.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="nj-card p-7">
                    <div class="flex items-center justify-between mb-2">
                        <span class="nj-kicker">Step 02</span>
                        <span class="font-mono text-lg font-bold text-[#967D56]">
                            <span x-text="area"></span> sq.ft.
                        </span>
                    </div>
                    <h2 class="font-editorial text-2xl font-semibold text-[#191919] mb-5">Carpet Area</h2>
                    <input type="range" min="200" max="8000" step="50"
                           x-model.number="area"
                           class="lux-range w-full cursor-pointer"
                           aria-label="Carpet area slider">
                    <div class="flex items-center justify-between text-xs text-[#918478] mt-3 font-mono">
                        <span>200 sq.ft.</span>
                        <span>2,500 sq.ft.</span>
                        <span>5,000 sq.ft.</span>
                        <span>8,000+ sq.ft.</span>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="nj-card p-7">
                    <span class="nj-kicker mb-2">Step 03</span>
                    <h2 class="font-editorial text-2xl font-semibold text-[#191919] mb-4">Specification Tier</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <template x-for="t in ['Essential', 'Luxury Gold', 'Bespoke Signature']" :key="t">
                            <button type="button"
                                    @click="tier = t"
                                    class="opt-card flex flex-col justify-between text-left"
                                    :class="tier === t ? 'is-active' : ''">
                                <div>
                                    <span class="text-sm font-bold text-[#191919] block mb-1" x-text="t"></span>
                                    <span class="text-xs text-[#967D56] font-mono block mb-2" x-text="'₹' + rates[t] + '/sq.ft.'"></span>
                                    <p class="text-[11px] text-[#918478] leading-relaxed"
                                       x-text="t === 'Essential' ? 'BWP ply, matte laminates, certified hardware and clean contemporary lines.' : (t === 'Luxury Gold' ? 'Natural veneers, acrylic/PU finishes, quartz counters and Blum/Hettich fittings.' : 'Imported stones, custom architectural metalwork, bespoke furniture and curated lighting.')"></p>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Step 4: Save Form -->
                <div class="nj-card p-8 border-[#B49A72]/40">
                    <div class="mb-6">
                        <span class="nj-kicker mb-1">Save Calculation</span>
                        <h3 class="font-editorial text-3xl font-semibold text-[#191919]">Save Estimate &amp; Book Consultation</h3>
                        <p class="text-xs sm:text-sm text-[#918478] mt-1">
                            Submit your estimate to arrange an on-site measurement and itemised quotation with NJ Interiors.
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'estimator-inquiry-form',
                        'options' => ['class' => 'lux-form flex flex-col gap-4'],
                        'enableClientValidation' => true,
                    ]); ?>

                    <?= $form->field($model, 'website', ['template' => '{input}'])->textInput(['class' => 'hp-field', 'tabindex' => -1, 'autocomplete' => 'off', 'aria-hidden' => 'true']) ?>
                    <input type="hidden" name="UserQuery[property_type]" :value="propertyType">
                    <input type="hidden" name="UserQuery[carpet_area_sqft]" :value="area">
                    <input type="hidden" name="UserQuery[finish_tier]" :value="tier">
                    <input type="hidden" name="UserQuery[estimated_budget]" :value="formattedRange">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?= $form->field($model, 'full_name')->textInput(['placeholder' => 'Your full name', 'class' => 'field-input', 'x-model' => 'fullName'])->label('Full Name *') ?>
                        <?= $form->field($model, 'phone')->textInput(['placeholder' => '+91 98XXX XXXXX', 'class' => 'field-input', 'x-model' => 'phone'])->label('Mobile Number *') ?>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?= $form->field($model, 'email')->textInput(['placeholder' => 'you@example.com', 'class' => 'field-input', 'x-model' => 'email'])->label('Email Address') ?>
                        <?= $form->field($model, 'preferred_location')->textInput(['placeholder' => 'e.g. Bhubaneswar, Odisha', 'class' => 'field-input', 'x-model' => 'location'])->label('Project Location') ?>
                    </div>

                    <?= $form->field($model, 'message')->textarea(['rows' => 3, 'placeholder' => 'Share room priorities, modular kitchen scope or timeline...', 'class' => 'field-input'])->label('Project Description') ?>

                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="nj-btn-primary flex-1 py-4 text-center">
                            <span>Save Estimate &amp; Schedule Consultation</span>
                        </button>
                        <template x-if="hasWhatsapp">
                            <a :href="whatsappForwardUrl"
                               target="_blank" rel="noopener noreferrer"
                               class="nj-btn-dark flex-1 py-4 text-center">
                                <span>Share on WhatsApp</span>
                            </a>
                        </template>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

            <!-- Right Live Summary -->
            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="rounded-2xl bg-[#191919] text-[#F5F1E8] p-8 border border-[#B49A72]/40 shadow-xl">
                    <span class="nj-kicker nj-kicker-light mb-2">Live Estimate</span>
                    <span class="text-xs uppercase tracking-wider text-[#F5F1E8]/60 block">Indicative Budget Range</span>

                    <div class="my-4">
                        <span class="font-editorial text-4xl sm:text-5xl font-semibold text-[#B49A72] block" x-text="formattedRange"></span>
                        <span class="text-xs text-[#F5F1E8]/65 font-mono mt-1 block" x-text="'(' + formattedDetailedRange + ')'"></span>
                    </div>

                    <div class="pt-4 border-t border-[#F5F1E8]/10 flex items-center justify-between text-xs">
                        <span class="text-[#F5F1E8]/65">Selected Scope:</span>
                        <span class="font-semibold text-[#FFFFFF]" x-text="propertyType + ' · ' + area + ' sq.ft.'"></span>
                    </div>
                    <div class="mt-1.5 flex items-center justify-between text-xs">
                        <span class="text-[#F5F1E8]/65">Specification Tier:</span>
                        <span class="font-semibold text-[#B49A72]" x-text="tier"></span>
                    </div>

                    <div class="mt-7 pt-6 border-t border-[#F5F1E8]/10">
                        <h3 class="text-xs font-semibold tracking-[0.2em] uppercase text-[#FFFFFF] mb-4">
                            Indicative Category Allocation
                        </h3>
                        <div class="space-y-3.5">
                            <template x-for="item in itemizedBreakdown" :key="item.label">
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="text-[#F5F1E8]/80" x-text="item.label"></span>
                                        <span class="font-mono text-[#FFFFFF]" x-text="item.formatted"></span>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-white/10 overflow-hidden">
                                        <div class="h-full rounded-full bg-[#B49A72]" :style="'width: ' + item.pct + '%'"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <p class="text-[11px] text-[#F5F1E8]/55 mt-6 leading-relaxed">
                        * Indicative estimate only. Final itemised BOQ is prepared after site measurement and material selection.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
