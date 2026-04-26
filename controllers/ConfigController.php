<?php
namespace humhub\modules\classtask\controllers;

use Yii;
use humhub\modules\content\components\ContentContainerController;
use humhub\modules\classtask\models\ConfigureForm;

class ConfigController extends ContentContainerController
{
    /**
     * Zeigt das Einstellungs-Formular für den Space an
     */
    public function actionIndex()
    {
        // Neues Modell mit dem aktuellen Space initialisieren
        $model = new ConfigureForm(['space' => $this->contentContainer]);
        $model->loadSettings();

        // Wenn das Formular abgeschickt wurde...
        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->saveSettings()) {
            $this->view->success(Yii::t('ClassTaskModule.base', 'The role distribution has been successfully saved!'));
            return $this->redirect($this->contentContainer->createUrl('/class-task/config/index'));
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }
}