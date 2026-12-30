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

        <div x-data="{ show: false }">
            <label class="block uppercase font-bold tracking-wider text-gray-400 mb-2">Current Password *</label>
            <div class="relative">
                <?= $form->field($model, 'current_password', ['template' => '{input}{error}'])->passwordInput([
                    'placeholder' => 'Enter your current password',
                    'autocomplete' => 'current-password',
                    'autofocus' => true,
                    ':type' => "show ? 'text' : 'password'",
                    'class' => 'w-full bg-[#181818] border border-white/10 rounded-xl pl-4 pr-11 py-3 text-white outline-none focus:border-[#D4AF37]',
                ]) ?>
                <button type="button"
                        @click="show = !show"
                        class="absolute right-3 top-3 text-gray-400 hover:text-[#D4AF37] transition-colors cursor-pointer"
                        :aria-label="show ? 'Hide current password' : 'Show current password'"
                        :title="show ? 'Hide password' : 'Show password'">
                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div x-data="{ show: false }">
                <label class="block uppercase font-bold tracking-wider text-gray-400 mb-2">New Password (min 8 chars) *</label>
                <div class="relative">
                    <?= $form->field($model, 'new_password', ['template' => '{input}{error}'])->passwordInput([
                        'placeholder' => 'Enter new password',
                        'autocomplete' => 'new-password',
                        ':type' => "show ? 'text' : 'password'",
                        'class' => 'w-full bg-[#181818] border border-white/10 rounded-xl pl-4 pr-11 py-3 text-white outline-none focus:border-[#D4AF37]',
                    ]) ?>
                    <button type="button"
                            @click="show = !show"
                            class="absolute right-3 top-3 text-gray-400 hover:text-[#D4AF37] transition-colors cursor-pointer"
                            :aria-label="show ? 'Hide new password' : 'Show new password'"
                            :title="show ? 'Hide password' : 'Show password'">
                        <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div x-data="{ show: false }">
                <label class="block uppercase font-bold tracking-wider text-gray-400 mb-2">Confirm New Password *</label>
                <div class="relative">
                    <?= $form->field($model, 'confirm_password', ['template' => '{input}{error}'])->passwordInput([
                        'placeholder' => 'Re-enter new password',
                        'autocomplete' => 'new-password',
                        ':type' => "show ? 'text' : 'password'",
                        'class' => 'w-full bg-[#181818] border border-white/10 rounded-xl pl-4 pr-11 py-3 text-white outline-none focus:border-[#D4AF37]',
                    ]) ?>
                    <button type="button"
                            @click="show = !show"
                            class="absolute right-3 top-3 text-gray-400 hover:text-[#D4AF37] transition-colors cursor-pointer"
                            :aria-label="show ? 'Hide confirm password' : 'Show confirm password'"
                            :title="show ? 'Hide password' : 'Show password'">
                        <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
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
