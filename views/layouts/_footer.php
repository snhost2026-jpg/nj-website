<?php

use app\models\Service;
use app\models\SiteSettings;
use yii\helpers\Html;
use yii\helpers\Url;

$settings = SiteSettings::get();
$services = Service::njExpertiseList();
$youtubeUrl = Yii::$app->params['brand']['youtubeUrl'] ?? null;
?>

<footer class="relative shrink-0 bg-[#191919] text-[#F5F1E8] border-t border-[#B49A72]/25 pt-16 md:pt-24 pb-24 sm:pb-12 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 xl:gap-12 mb-14">

            <!-- Brand Column -->
            <div class="lg:col-span-3 flex flex-col gap-5 min-w-0">
                <?= $this->render('_logo', ['size' => 'md', 'showTagline' => true, 'tone' => 'light']) ?>
                <p class="text-sm leading-relaxed text-[#F5F1E8]/75 max-w-sm">
                    <?= Html::encode($settings->footer_text) ?>
                </p>
                <div class="pt-3 border-t border-[#F5F1E8]/10 max-w-xs">
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] text-[#B49A72]">
                        Creative Direction · Est. 2016
                    </span>
                    <span class="block font-editorial text-xl font-semibold text-[#FFFFFF] mt-1">
                        <?= Html::encode($settings->owner_name ?: 'Nitesh Jangda') ?>
                    </span>
                    <span class="block text-xs text-[#F5F1E8]/65">
                        Creative Director, NJ Interiors
                    </span>
                </div>
            </div>

            <!-- Studio Navigation -->
            <div class="lg:col-span-2 min-w-0">
                <h4 class="text-[11px] font-semibold tracking-[0.24em] uppercase text-[#B49A72] mb-5">
                    Navigation
                </h4>
                <ul class="flex flex-col gap-2.5 text-sm text-[#F5F1E8]/80">
                    <li><a href="<?= Url::to(['/site/index']) ?>" class="hover:text-[#B49A72] transition-colors">Home</a></li>
                    <li><a href="<?= Url::to(['/site/about']) ?>" class="hover:text-[#B49A72] transition-colors">About Us</a></li>
                    <li><a href="<?= Url::to(['/service/index']) ?>" class="hover:text-[#B49A72] transition-colors">Services</a></li>
                    <li><a href="<?= Url::to(['/portfolio/index']) ?>" class="hover:text-[#B49A72] transition-colors">Projects</a></li>
                    <li><a href="<?= Url::to(['/site/gallery']) ?>" class="hover:text-[#B49A72] transition-colors">Gallery</a></li>
                    <li><a href="<?= Url::to(['/estimator/index']) ?>" class="hover:text-[#B49A72] transition-colors">Cost Estimator</a></li>
                    <li><a href="<?= Url::to(['/site/contact']) ?>" class="hover:text-[#B49A72] transition-colors">Contact Us</a></li>
                </ul>
            </div>

            <!-- Expertise Services (divided into 2 balanced columns) -->
            <?php
            $expertiseColumns = !empty($services)
                ? array_chunk($services, (int) ceil(count($services) / 2))
                : [];
            ?>
            <div class="lg:col-span-4 min-w-0">
                <h4 class="text-[11px] font-semibold tracking-[0.24em] uppercase text-[#B49A72] mb-5">
                    Our Expertise
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 text-sm text-[#F5F1E8]/80">
                    <?php foreach ($expertiseColumns as $colServices): ?>
                        <ul class="flex flex-col gap-2.5">
                            <?php foreach ($colServices as $svc): ?>
                                <li>
                                    <a href="<?= Url::to(['/service/view', 'slug' => $svc->slug]) ?>"
                                       class="hover:text-[#B49A72] transition-colors flex items-start gap-2 leading-snug">
                                        <span class="w-1.5 h-px bg-[#B49A72] shrink-0 mt-2.5"></span>
                                        <span><?= Html::encode($svc->title) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Studio & Contact -->
            <div class="lg:col-span-3 flex flex-col gap-4 min-w-0">
                <h4 class="text-[11px] font-semibold tracking-[0.24em] uppercase text-[#B49A72] mb-1">
                    Studio
                </h4>

                <div class="text-sm flex flex-col gap-3 text-[#F5F1E8]/80">
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#B49A72] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span><?= Html::encode($settings->address ?: 'Bhubaneswar, Odisha, India') ?></span>
                    </div>

                    <?php if ($settings->hasVerifiedPhone()): ?>
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#B49A72] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <div class="flex flex-col">
                                <a href="<?= SiteSettings::telHref($settings->phone_primary) ?>" class="text-[#FFFFFF] hover:text-[#B49A72] transition-colors">
                                    <?= Html::encode($settings->phone_primary) ?>
                                </a>
                                <?php if ($settings->phone_secondary): ?>
                                    <a href="<?= SiteSettings::telHref($settings->phone_secondary) ?>" class="text-xs text-[#F5F1E8]/70 hover:text-[#B49A72] transition-colors">
                                        <?= Html::encode($settings->phone_secondary) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($settings->hasVerifiedEmail()): ?>
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#B49A72] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <a href="mailto:<?= Html::encode($settings->email) ?>" class="hover:text-[#B49A72] transition-colors break-all text-xs">
                                <?= Html::encode($settings->email) ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if ($settings->working_hours): ?>
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#B49A72] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-xs text-[#F5F1E8]/70"><?= Html::encode($settings->working_hours) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="pt-2 flex flex-col gap-2.5">
                        <?php if ($settings->hasVerifiedWhatsapp()): ?>
                            <a href="<?= $settings->whatsappUrl('Hello Nitesh Jangda & NJ Interiors team, I would like to discuss an interior design project.') ?>"
                               target="_blank" rel="noopener noreferrer"
                               class="nj-btn-outline-light btn-sm w-full justify-center">
                                <span>WhatsApp Studio</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= Url::to(['/site/contact']) ?>"
                               class="nj-btn-outline-light btn-sm w-full justify-center">
                                <span>Schedule a Consultation</span>
                            </a>
                        <?php endif; ?>

                        <?php if ($youtubeUrl): ?>
                            <a href="<?= Html::encode($youtubeUrl) ?>"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#F5F1E8]/80 hover:text-[#B49A72] transition-colors py-2">
                                <svg class="w-4 h-4 fill-current text-[#B49A72]" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                                <span>YouTube · @njinterior</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-[#F5F1E8]/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#F5F1E8]/60">
            <div class="text-center sm:text-left">
                © <?= date('Y') ?> <strong class="text-[#FFFFFF] font-medium">NJ Interiors</strong>. All rights reserved.
                <span class="hidden sm:inline mx-2 text-[#B49A72]">|</span>
                <span class="text-[#B49A72] font-editorial italic text-sm">Designing Dreams. Creating Beautiful Spaces.</span>
            </div>
            <div class="flex items-center gap-5">
                <a href="<?= Url::to(['/sitemap.xml']) ?>" class="hover:text-[#B49A72] transition-colors">Sitemap</a>
                <a href="<?= Url::to(['/admin/default/index']) ?>" class="hover:text-[#B49A72] transition-colors">Studio CMS</a>
            </div>
        </div>
    </div>
</footer>
