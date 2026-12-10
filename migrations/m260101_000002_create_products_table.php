<?php

use yii\db\Migration;

/**
 * Legacy shop migration.
 *
 * The shop feature is no longer created. m260101_000003_remove_shop_feature
 * removes shop tables from installations where this migration was previously applied.
 */
class m260101_000002_create_products_table extends Migration
{
    public function safeUp()
    {
    }

    public function safeDown()
    {
    }
}
