<?php
/** @var string|null $class */
/** @var bool $showTagline */
/** @var string $size 'sm' | 'md' | 'lg' */
/** @var string $tone 'auto' | 'light' | 'dark' */

use yii\helpers\Html;
use yii\helpers\Url;

$class = $class ?? '';
$showTagline = $showTagline ?? true;
$size = $size ?? 'md';
$tone = $tone ?? 'auto';

$iconSizes = [
    'sm' => 'w-9 h-9',
    'md' => 'w-10 h-10 sm:w-11 sm:h-11',
    'lg' => 'w-12 h-12',
];
$titleSizes = [
    'sm' => 'text-base tracking-[0.14em]',
    'md' => 'text-lg sm:text-xl tracking-[0.16em]',
    'lg' => 'text-xl sm:text-2xl tracking-[0.18em]',
];
$taglineSizes = [
    'sm' => 'text-[9px] tracking-[0.18em]',
    'md' => 'text-[9px] sm:text-[10px] tracking-[0.20em]',
    'lg' => 'text-[10px] tracking-[0.22em]',
];

$titleToneClass = $tone === 'light'
    ? 'text-[#F5F1E8]'
    : ($tone === 'dark' ? 'text-[#191919]' : 'header-brand-title text-[#191919]');
$subToneClass = $tone === 'light'
    ? 'text-[#B49A72]'
    : ($tone === 'dark' ? 'text-[#918478]' : 'header-brand-sub text-[#918478]');
?>
<a href="<?= Url::to(['/site/index']) ?>"
   class="group inline-flex items-center gap-3 select-none max-w-full <?= Html::encode($class) ?>"
   title="NJ Interiors — Crafting Luxury with Care.">
    <div class="relative shrink-0 <?= $iconSizes[$size] ?? 'w-10 h-10' ?> rounded-full overflow-hidden border border-[#B49A72]/50 bg-[#191919] shadow-sm transition-transform duration-500 group-hover:scale-105">
        <img src="<?= Yii::getAlias('@web/images/logo.jpeg') ?>"
             alt="NJ Interiors Logo"
             class="w-full h-full object-cover object-center"
             loading="eager">
    </div>

    <div class="flex flex-col min-w-0">
        <span class="font-editorial font-semibold uppercase leading-none transition-colors duration-300 <?= $titleSizes[$size] ?? 'text-xl' ?> <?= $titleToneClass ?>">
            NJ <span class="font-normal text-[#B49A72]">Interiors</span>
        </span>
        <?php if ($showTagline): ?>
            <span class="font-sans uppercase font-medium mt-1 truncate transition-colors duration-300 <?= $taglineSizes[$size] ?? 'text-[10px]' ?> <?= $subToneClass ?>">
                Crafting Luxury with Care.
            </span>
        <?php endif; ?>
    </div>
</a>
