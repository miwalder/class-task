<?php

use yii\db\Migration;

class m260329_160000_submission_updates extends Migration
{
    /**
     * Diese Funktion wird ausgeführt, wenn das Modul installiert oder geupdatet wird (Upgrade)
     */
    public function safeUp()
    {
        // Status: 1 = Gesperrt/Abgegeben, 0 = Wieder freigegeben
        $this->addColumn('ct_submission', 'status', $this->tinyInteger()->defaultValue(1)->after('message'));
        
        // Kommentar der Lehrperson: Reiner Text, darf am Anfang leer (null) sein
        $this->addColumn('ct_submission', 'teacher_comment', $this->text()->null()->after('status'));
    }

    /**
     * Diese Funktion wird ausgeführt, wenn das Modul deinstalliert wird (Downgrade)
     */
    public function safeDown()
    {
        $this->dropColumn('ct_submission', 'teacher_comment');
        $this->dropColumn('ct_submission', 'status');
    }
}