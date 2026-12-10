<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $name;
?>
<section class="min-h-[70vh] flex items-center justify-center py-20 px-4 text-center bg-[#F5F1E8]">
    <div class="max-w-xl mx-auto nj-card p-10 sm:p-14">
        <span class="font-editorial text-6xl sm:text-7xl font-semibold text-[#B49A72] block mb-4">
            <?= $exception->statusCode ?? 404 ?>
        </span>

        <h1 class="font-editorial text-3xl sm:text-4xl font-semibold text-[#191919] mb-4">
            <?= Html::encode($name) ?>
        </h1>

        <p class="text-sm text-[#918478] leading-relaxed mb-8">
            <?= nl2br(Html::encode($message)) ?>
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="<?= Url::to(['/site/index']) ?>" class="nj-btn-primary btn-sm">
                <span>Return to Home</span>
            </a>
            <a href="<?= Url::to(['/site/contact']) ?>" class="nj-btn-outline btn-sm">
                <span>Contact NJ Interiors</span>
            </a>
        </div>
    </div>
</section>
