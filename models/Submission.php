<?php

namespace humhub\modules\classtask\models;

use humhub\components\ActiveRecord;
use humhub\modules\user\models\User;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * Das Model für die Tabelle 'ct_submission'
 */
class Submission extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ct_submission';
    }

    /**
     * Füllt created_at und updated_at automatisch aus
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::className(),
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['post_id', 'user_id'], 'required'],
            [['post_id', 'user_id'], 'integer'],
            [['message'], 'string'],
        ];
    }

    /**
     * Verknüpfung: Die Abgabe gehört zu genau einem Auftrag
     */
    public function getTask()
    {
        return $this->hasOne(Task::className(), ['id' => 'post_id']);
    }

    /**
     * Verknüpfung: Die Abgabe gehört zu genau einem Kind (User)
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
    /**
     * HumHub fragt diese Funktion, wenn jemand ein Bild oder eine Datei 
     * dieser Abgabe ansehen oder herunterladen möchte.
     */
    public function canRead($user = null)
    {
        if ($user === null) {
            $user = \Yii::$app->user->getIdentity();
        }

        // 1. Das Kind selbst darf seine eigenen Bilder immer sehen
        if ($this->user_id === $user->id) {
            return true;
        }

        // 2. Die Lehrperson darf die Bilder sehen
        $task = Task::findOne($this->post_id);
        if ($task && \Yii::$app->getModule('class-task')->isTeacher($task->content->container)) {
            return true;
        }

        // Alle anderen (z. B. Mitschüler) dürfen die Bilder NICHT sehen
        return false;
    }
}