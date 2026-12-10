<?php

/** @var yii\web\View $this */
/** @var yii\widgets\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Studio Sign In';
$this->params['meta_description'] = 'Sign in to NJ Interiors Studio CMS.';
?>
<section class="py-16 md:py-24 bg-[#F5F1E8]">
    <div class="max-w-md mx-auto px-4">
        <div class="nj-card p-8 sm:p-10">
            <div class="text-center mb-8">
                <img src="<?= Yii::getAlias('@web/images/logo.jpeg') ?>"
                     alt="NJ Interiors Logo"
                     class="w-16 h-16 rounded-full mx-auto mb-4 border border-[#B49A72]/50 object-cover">
                <h1 class="font-editorial text-3xl font-semibold text-[#191919]"><?= Html::encode($this->title) ?></h1>
                <p class="text-xs text-[#918478] mt-1">NJ Interiors Studio Access</p>
            </div>

            <?php $form = ActiveForm::begin(['id' => 'login-form', 'options' => ['class' => 'lux-form space-y-4']]); ?>
            <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'class' => 'field-input'])->label('Username') ?>
            <?= $form->field($model, 'password')->passwordInput(['class' => 'field-input'])->label('Password') ?>
            <?= $form->field($model, 'rememberMe')->checkbox() ?>

            <div class="pt-2">
                <?= Html::submitButton('Sign In', ['class' => 'nj-btn-primary w-full py-3.5 text-center', 'name' => 'login-button']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</section>
