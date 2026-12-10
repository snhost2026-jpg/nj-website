<?php

/**
 * @var yii\web\View $this view component instance
 * @var yii\mail\BaseMessage $message the message being composed
 * @var string $content main view render result
 */

$this->beginPage();
$this->beginBody();
echo "NJ Interiors — Crafting Luxury with Care.\n";
echo "==========================================\n\n";
echo $content;
echo "\n\n--\nNJ Interiors | Bhubaneswar, Odisha, India\nCreative Director: Nitesh Jangda\n";
$this->endBody();
$this->endPage();
