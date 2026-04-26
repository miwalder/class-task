<?php
namespace humhub\modules\classtask\models;

use Yii;
use yii\base\Model;

class ConfigureForm extends Model
{
    public $teacherGroupId;
    public $studentGroupId;
    
    /**
     * @var \humhub\modules\space\models\Space
     */
    public $space;

    /**
     * Validierungsregeln: Beide Felder müssen Zahlen (die IDs der Gruppen) sein
     */
    public function rules()
    {
        return [
            [['teacherGroupId', 'studentGroupId'], 'integer'],
        ];
    }

    /**
     * Beschriftungen für das Formular
     */
    public function attributeLabels()
    {
        return [
            'teacherGroupId' => Yii::t('ClassTaskModule.base', 'Group for teachers'),
            'studentGroupId' => Yii::t('ClassTaskModule.base', 'Group for students'),
        ];
    }

    /**
     * Lädt die bisher gespeicherten Einstellungen dieses Spaces
     */
    public function loadSettings()
    {
        $settings = Yii::$app->getModule('class-task')->settings->contentContainer($this->space);
        $this->teacherGroupId = $settings->get('teacherGroupId');
        $this->studentGroupId = $settings->get('studentGroupId');
    }

    /**
     * Speichert die neuen Einstellungen für diesen Space
     */
    public function saveSettings()
    {
        $settings = Yii::$app->getModule('class-task')->settings->contentContainer($this->space);
        $settings->set('teacherGroupId', $this->teacherGroupId);
        $settings->set('studentGroupId', $this->studentGroupId);
        return true;
    }
}