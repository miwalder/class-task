<?php
namespace humhub\modules\classtask;

use humhub\modules\content\components\ContentContainerModule;
use humhub\modules\space\models\Space;

class Module extends ContentContainerModule
{
    /**
     * Teilt HumHub mit, wo dieses Modul aktiviert werden darf.
     * In unserem Fall: Nur in Spaces.
     */
    public function getContentContainerTypes()
    {
        return [
            Space::class,
        ];
    }

    /**
     * @inheritdoc
     */
    public function enable()
    {
        parent::enable();
    }

    /**
     * @inheritdoc
     */
    public function disable()
    {
        \Yii::$app->settings->delete('class-task');
        parent::disable();
    }

    /**
     * @inheritdoc
     */
    public function disableContentContainer(\humhub\modules\content\components\ContentContainerActiveRecord $container)
    {
        // SettingsManager::remove() Bug in älteren HumHub Versionen umgehen:
        $this->settings->contentContainer($container)->delete();
        
        // Manuelle Deaktivierung für den Container durchführen, ohne parent::disableContentContainer()
        $container->moduleManager->remove($this->id);
    }

    /**
     * @inheritdoc
     */
    public function enableContentContainer(\humhub\modules\content\components\ContentContainerActiveRecord $container)
    {
        if ($container instanceof \humhub\modules\space\models\Space) {
            if (!$container->moduleManager->isEnabled('calendar')) {
                $container->moduleManager->enable('calendar');
            }
        }
        parent::enableContentContainer($container);
    }
    
    /**
     * Teilt HumHub mit, wo die Einstellungsseite für Spaces liegt
     */
    public function getContentContainerConfigUrl(\humhub\modules\content\components\ContentContainerActiveRecord $container)
    {
        return $container->createUrl('/class-task/config/index');
    }

  /**
     * Prüft, ob ein bestimmter Benutzer eine Lehrperson in diesem Space ist.
     * Wenn keine ID übergeben wird, wird der aktuell eingeloggte Benutzer geprüft.
     */
    public function isTeacher(\humhub\modules\space\models\Space $space, $userId = null)
    {
        // Wenn keine ID übergeben wurde, nehmen wir den aktuell eingeloggten User
        if ($userId === null) {
            $userId = \Yii::$app->user->id;
        }

        // Gäste (ohne ID) dürfen sowieso nichts
        if (!$userId) {
            return false;
        }

        // Sicherheits-Netz: Der Administrator des Spaces darf immer alles
        if ($space->isAdmin($userId)) {
            return true;
        }

        // Die eingestellte Lehrer-Gruppe auslesen
        $teacherGroupId = $this->settings->contentContainer($space)->get('teacherGroupId');

        if ($teacherGroupId) {
            // Prüfen, ob der gefragte Benutzer in dieser Gruppe ist
            return \humhub\modules\user\models\GroupUser::find()
                ->where(['user_id' => $userId, 'group_id' => $teacherGroupId])
                ->exists();
        }

        return false;
    }
}