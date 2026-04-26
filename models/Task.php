<?php

namespace humhub\modules\classtask\models;

use humhub\modules\content\components\ContentActiveRecord;

/**
 * Das Model für die Tabelle 'ct_post'
 */
class Task extends ContentActiveRecord
{
    public $wallEntryClass = 'humhub\modules\classtask\widgets\WallEntry';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ct_post';
    }

    /**
     * Regeln, welche Daten wie gespeichert werden dürfen
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['message'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['deadline'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     * Diese drei Methoden verlangt HumHub für Stream-Beiträge
     */
    public function getContentName()
    {
        return 'Klassen-Auftrag';
    }

    public function getContentDescription()
    {
        return $this->title;
    }

    public function getIcon()
    {
        return 'fa-tasks'; // Ein schönes Icon für den Stream
    }

    /**
     * Verknüpfung: Ein Auftrag hat viele Abgaben (1 zu n)
     */
    public function getSubmissions()
    {
        return $this->hasMany(Submission::className(), ['post_id' => 'id']);
    }

    /**
     * Prüft, ob ein bestimmter Benutzer eine SPERRENDE Abgabe hat (Status 1)
     */
    public function hasUserSubmitted($userId)
    {
        $submission = $this->getUserSubmission($userId);
        // Gilt nur als "abgegeben", wenn der Eintrag existiert UND der Status 1 ist
        return $submission !== null && $submission->status == 1;
    }

    /**
     * Holt die Abgabe (egal welcher Status)
     */
    public function getUserSubmission($userId)
    {
        return $this->getSubmissions()->where(['user_id' => $userId])->one();
    }

    /**
     * @inheritdoc
     * Automatically cascade deletes all submissions belonging to this Task
     */
    public function beforeDelete()
    {
        if (parent::beforeDelete()) {
            foreach ($this->submissions as $submission) {
                $submission->delete(); 
            }
            return true;
        }
        return false;
    }
}