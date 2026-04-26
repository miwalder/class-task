<?php

use yii\db\Migration;

class m240327_110000_create_ct_tables extends Migration
{
    public function safeUp()
    {
        // Tabelle 1: Der Auftrag (ct_post)
        $this->createTable('ct_post', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'message' => $this->text(),
            'deadline' => $this->dateTime(),
        ]);

        // Tabelle 2: Die Abgaben der Kinder (ct_submission)
        $this->createTable('ct_submission', [
            'id' => $this->primaryKey(),
            'post_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'message' => $this->text(),
            'created_at' => $this->dateTime(),
            'updated_at' => $this->dateTime(),
        ]);

        // Fremdschlüssel: Verbindet die Abgabe mit dem Auftrag
        $this->addForeignKey(
            'fk-ct-submission-post',
            'ct_submission', 'post_id',
            'ct_post', 'id',
            'CASCADE', 'CASCADE'
        );

        // Fremdschlüssel: Verbindet die Abgabe mit dem Kind
        $this->addForeignKey(
            'fk-ct-submission-user',
            'ct_submission', 'user_id',
            'user', 'id',
            'CASCADE', 'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-ct-submission-user', 'ct_submission');
        $this->dropForeignKey('fk-ct-submission-post', 'ct_submission');
        
        $this->dropTable('ct_submission');
        $this->dropTable('ct_post');
    }
}