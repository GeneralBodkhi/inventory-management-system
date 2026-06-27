<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%dashboard_users}}`.
 */
class m260611_115614_create_dashboard_users_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->db = Yii::$app->db_dashboard; 
    
    $this->createTable('{{%dashboard_users}}', [
        'id' => $this->primaryKey(),
        'name' => $this->string()->notNull(),
        'role' => $this->string()->notNull(),
        'branch_id' => $this->integer()->notNull(),
    ]);
}

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%dashboard_users}}');
    }
}
