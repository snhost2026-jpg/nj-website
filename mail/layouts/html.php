<?php

use yii\helpers\Html;

/** @var \yii\web\View $this view component instance */
/** @var \yii\mail\MessageInterface $message the message being composed */
/** @var string $content main view render result */
?>
<?php $this->beginPage() ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?= Yii::$app->charset ?>" />
    <title><?= Html::encode($this->title ?: 'NJ Interiors') ?></title>
    <?php $this->head() ?>
</head>
<body style="margin:0;padding:24px;background-color:#F5F1E8;color:#191919;font-family:Arial,Helvetica,sans-serif;">
    <?php $this->beginBody() ?>
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #B49A72;border-radius:12px;overflow:hidden;">
        <div style="background:#191919;padding:20px 24px;color:#F5F1E8;">
            <strong style="font-size:18px;letter-spacing:2px;color:#FFFFFF;">NJ INTERIORS</strong>
            <div style="font-size:11px;letter-spacing:1.5px;color:#B49A72;margin-top:4px;">CRAFTING LUXURY WITH CARE.</div>
        </div>
        <div style="padding:24px;font-size:14px;line-height:1.6;color:#191919;">
            <?= $content ?>
        </div>
        <div style="background:#F5F1E8;padding:16px 24px;font-size:12px;color:#918478;border-top:1px solid rgba(145,132,120,0.25);">
            NJ Interiors · Bhubaneswar, Odisha, India · Creative Director: Nitesh Jangda
        </div>
    </div>
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
