<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%dashboard_branches}}`.
 */
class m260611_135210_create_branches_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%dashboard_branches}}', [
            'id' => $this->primaryKey(),
            'address' => $this->string()->notNull(),
            'city' => $this->string()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->execute('DROP TABLE {{%dashboard_branches}} CASCADE');
    }
}
