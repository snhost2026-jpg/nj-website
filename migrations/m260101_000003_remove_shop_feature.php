<?php

use yii\db\Migration;

/**
 * Removes the legacy shop and cart tables.
 */
class m260101_000003_remove_shop_feature extends Migration
{
    public function safeUp()
    {
        if ($this->db->schema->getTableSchema('{{%cart_items}}', true) !== null) {
            if ($this->db->schema->getTableSchema('{{%cart_items}}', true)->foreignKeys) {
                $this->dropForeignKey('fk_cart_product', '{{%cart_items}}');
            }
            $this->dropTable('{{%cart_items}}');
        }

        if ($this->db->schema->getTableSchema('{{%products}}', true) !== null) {
            $this->dropTable('{{%products}}');
        }
    }

    public function safeDown()
    {
    }
}
