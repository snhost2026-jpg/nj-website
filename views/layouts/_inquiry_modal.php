<?php

use app\models\Service;
use yii\helpers\Html;
use yii\helpers\Url;

$serviceList = Service::titleList();
$propertyTypes = Yii::$app->params['propertyTypes'] ?? [];
$budgetRanges = Yii::$app->params['budgetRanges'] ?? [];
?>

<div x-data="inquiryModal()"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="nj-modal-title">

    <!-- Backdrop -->
    <div x-show="open"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="close()"
         class="fixed inset-0 bg-[#191919]/80 backdrop-blur-sm"></div>

    <!-- Modal Card -->
    <div x-show="open"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-4"
         class="relative w-full max-w-2xl bg-[#191919] text-[#F5F1E8] border border-[#B49A72]/35 rounded-2xl shadow-2xl p-6 sm:p-8 z-10 max-h-[90vh] overflow-y-auto">

        <!-- Close Button -->
        <button type="button"
                @click="close()"
                class="absolute top-5 right-5 p-2 rounded-full text-[#F5F1E8]/60 hover:text-[#FFFFFF] hover:bg-white/10 transition-colors"
                aria-label="Close consultation dialog">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Header -->
        <div class="mb-6 pr-8">
            <span class="nj-kicker nj-kicker-light text-[10px] mb-2">NJ INTERIORS · CONSULTATION</span>
            <h3 id="nj-modal-title" class="text-2xl sm:text-3xl font-editorial font-semibold text-[#FFFFFF] tracking-wide">
                Let's Create Something Extraordinary.
            </h3>
            <p class="text-xs sm:text-sm text-[#F5F1E8]/70 mt-1.5">
                Share your requirements with Nitesh Jangda and the NJ Interiors studio team in Bhubaneswar.
            </p>
        </div>

        <!-- Form -->
        <form action="<?= Url::to(['/inquiry/submit']) ?>" method="post" class="lux-form lux-form-dark flex flex-col gap-4">
            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
            <input type="hidden" name="UserQuery[query_source]" :value="source">
            <input type="hidden" name="UserQuery[selected_hero_style]" :value="heroStyle">
            <input type="hidden" name="UserQuery[carpet_area_sqft]" :value="carpetArea">
            <input type="hidden" name="UserQuery[finish_tier]" :value="finishTier">

            <!-- Honeypot -->
            <input type="text" name="UserQuery[website]" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

            <!-- Context Badge -->
            <div x-show="service" class="px-3.5 py-2.5 rounded-xl bg-[#B49A72]/15 border border-[#B49A72]/35 text-xs text-[#F5F1E8] flex items-center gap-2">
                <span class="text-[#B49A72]">✦</span>
                <span x-text="'Selected Service: ' + service"></span>
            </div>

            <!-- Full Name & Mobile Number -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="lux-label">Full Name *</label>
                    <input type="text" name="UserQuery[full_name]" required minlength="2" placeholder="Your full name" class="field-input">
                </div>
                <div>
                    <label class="lux-label">Mobile Number *</label>
                    <input type="tel" name="UserQuery[phone]" required pattern="^\+?[0-9][0-9\s\-]{8,18}$" placeholder="+91 98XXX XXXXX" class="field-input">
                </div>
            </div>

            <!-- Email Address & Project Location -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="lux-label">Email Address</label>
                    <input type="email" name="UserQuery[email]" placeholder="you@domain.com" class="field-input">
                </div>
                <div>
                    <label class="lux-label">Project Location</label>
                    <input type="text" name="UserQuery[preferred_location]" :value="preferredLocation" placeholder="e.g. Bhubaneswar, Odisha" class="field-input">
                </div>
            </div>

            <!-- Property Type & Required Services -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="lux-label">Property Type</label>
                    <select name="UserQuery[property_type]" x-model="propertyType" class="field-input">
                        <option value="">Select Property Type</option>
                        <?php foreach ($propertyTypes as $key => $cfg): ?>
                            <option value="<?= Html::encode($key) ?>"><?= Html::encode($cfg['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="lux-label">Required Services</label>
                    <select name="UserQuery[selected_service]" x-model="service" class="field-input">
                        <option value="">Select Required Service</option>
                        <?php foreach ($serviceList as $title): ?>
                            <option value="<?= Html::encode($title) ?>"><?= Html::encode($title) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Estimated Budget -->
            <div>
                <label class="lux-label">Estimated Budget</label>
                <select name="UserQuery[estimated_budget]" x-model="estimatedBudget" class="field-input">
                    <option value="">Select Estimated Budget</option>
                    <?php foreach ($budgetRanges as $val => $label): ?>
                        <option value="<?= Html::encode($val) ?>"><?= Html::encode($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Project Description -->
            <div>
                <label class="lux-label">Project Description</label>
                <textarea name="UserQuery[message]" x-model="message" rows="3" placeholder="Tell us about your property, rooms, timeline and design aspirations..." class="field-input"></textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="nj-btn-primary w-full py-3.5 text-center">
                    <span>Schedule Your Consultation</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
