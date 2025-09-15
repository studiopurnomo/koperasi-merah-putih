<?php

use yii\db\Migration;

class m250915_070203_add_status_to_jenis_simpanan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('jenis_simpanan', 'status', $this->string(20)->notNull()->defaultValue('aktif'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('jenis_simpanan', 'status');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250915_070203_add_status_to_jenis_simpanan cannot be reverted.\n";

        return false;
    }
    */
}
