<?php

/** @var yii\web\View $this */
/** @var app\models\ChangePasswordForm $model */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Change Password';
?>

<div class="space-y-6 max-w-2xl">
    <div>
        <span class="text-[10px] uppercase font-bold tracking-[0.2em] text-[#D4AF37] block">ACCOUNT SECURITY</span>
        <h2 class="text-xl font-serif font-bold text-white mt-1">Change Admin Password</h2>
        <p class="text-xs text-gray-400 mt-0.5">
            Update the password for <strong class="text-white"><?= Html::encode(Yii::$app->user->identity->username ?? 'admin') ?></strong>.
        </p>
    </div>

    <div class="lux-card p-6 sm:p-8 border border-white/10">
        <?php $form = ActiveForm::begin([
            'id' => 'change-password-page-form',
            'options' => ['class' => 'space-y-5 text-xs'],
        ]); ?>

        <div>
            <label class="block uppercase font-bold tracking-wider text-gray-400 mb-2">Current Password *</label>
            <?= $form->field($model, 'current_password', ['template' => '{input}{error}'])->passwordInput([
                'placeholder' => 'Enter your current password',
                'autocomplete' => 'current-password',
                'autofocus' => true,
                'class' => 'w-full bg-[#181818] border border-white/10 rounded-xl px-4 py-3 text-white outline-none focus:border-[#D4AF37]',
            ]) ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block uppercase font-bold tracking-wider text-gray-400 mb-2">New Password (min 8 chars) *</label>
                <?= $form->field($model, 'new_password', ['template' => '{input}{error}'])->passwordInput([
                    'placeholder' => 'Enter new password',
                    'autocomplete' => 'new-password',
                    'class' => 'w-full bg-[#181818] border border-white/10 rounded-xl px-4 py-3 text-white outline-none focus:border-[#D4AF37]',
                ]) ?>
            </div>

            <div>
                <label class="block uppercase font-bold tracking-wider text-gray-400 mb-2">Confirm New Password *</label>
                <?= $form->field($model, 'confirm_password', ['template' => '{input}{error}'])->passwordInput([
                    'placeholder' => 'Re-enter new password',
                    'autocomplete' => 'new-password',
                    'class' => 'w-full bg-[#181818] border border-white/10 rounded-xl px-4 py-3 text-white outline-none focus:border-[#D4AF37]',
                ]) ?>
            </div>
        </div>

        <div class="pt-4 border-t border-white/10 flex items-center justify-between gap-3">
            <a href="<?= Url::to(['/admin/default/index']) ?>" class="btn-ghost btn-sm">Back to Dashboard</a>
            <button type="submit" class="btn-gold py-3 px-8 text-xs uppercase tracking-widest font-bold">
                Update Password
            </button>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
