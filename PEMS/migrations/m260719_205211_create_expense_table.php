<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%expense}}`.
 */
class m260719_205211_create_expense_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%expense}}', [
            'id' => $this->primaryKey(),

            'user_id' => $this->integer()->notNull(),

            'description' => $this->string(255)->notNull(),

            'category' => $this->string(50)->notNull(),

            'amount' => $this->decimal(10, 2)->notNull(),

            'expense_date' => $this->date()->notNull(),

            'created_at' => $this->integer()->notNull(),

            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-expense-user_id',
            '{{%expense}}',
            'user_id'
        );

        $this->createIndex(
            'idx-expense-category',
            '{{%expense}}',
            'category'
        );

        $this->createIndex(
            'idx-expense-date',
            '{{%expense}}',
            'expense_date'
        );

        $this->addForeignKey(
            'fk-expense-user',
            '{{%expense}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-expense-user', '{{%expense}}');

        $this->dropIndex('idx-expense-date', '{{%expense}}');
        $this->dropIndex('idx-expense-category', '{{%expense}}');
        $this->dropIndex('idx-expense-user_id', '{{%expense}}');

        $this->dropTable('{{%expense}}');
    }
}