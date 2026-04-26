<?php

namespace humhub\modules\classtask\controllers;

use humhub\modules\content\components\ContentContainerController;
use humhub\modules\classtask\models\Task;
use Yii;

class TaskController extends ContentContainerController
{
    /**
     * Zeigt das Formular an und speichert den neuen Auftrag
     */
    public function actionCreate()
    {
        $model = new Task();
        
        // WICHTIG: HumHub sagen, in welchem Space der Auftrag erstellt wird
        $model->content->container = $this->contentContainer;

        // Wenn das Formular abgeschickt wurde und die Daten gültig sind...
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // ...leiten wir zurück zum Dashboard!
            return $this->redirect($this->contentContainer->createUrl('/class-task/dashboard/index'));
        }

        // Ansonsten zeigen wir einfach das leere Formular an
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Erlaubt das Bearbeiten des Auftrags direkt im Stream
     */
    public function actionEdit($id)
    {
        $model = Task::find()->contentContainer($this->contentContainer)->where(['ct_post.id' => $id])->one();

        if (!$model) {
            throw new \yii\web\HttpException(404, 'Auftrag nicht gefunden!');
        }

        // TÜRSTEHER: Darf der User den Beitrag bearbeiten?
        if (!$model->content->canEdit()) {
            throw new \yii\web\HttpException(403, 'Zugriff verweigert!');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Nach erfolgreichem Speichern laden wir das Widget im Stream neu
            return $this->renderAjaxContent(
                \humhub\modules\content\widgets\stream\StreamEntryWidget::renderStreamEntry(
                    $model, 
                    \humhub\modules\content\widgets\stream\WallStreamEntryOptions::getInstanceFromRequest()
                )
            );
        }

        return $this->renderAjax('edit', [
            'model' => $model,
        ]);
    }

    /**
     * Erlaubt das Bearbeiten des Auftrags aus dem Dashboard heraus
     */
    public function actionUpdate($id)
    {
        $model = Task::find()->contentContainer($this->contentContainer)->where(['ct_post.id' => $id])->one();

        if (!$model) {
            throw new \yii\web\HttpException(404, 'Auftrag nicht gefunden!');
        }

        if (!$model->content->canEdit()) {
            throw new \yii\web\HttpException(403, 'Zugriff verweigert!');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect($this->contentContainer->createUrl('/class-task/dashboard/index'));
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Löscht einen Auftrag vollständig, inkl. aller zugehörigen Abgaben
     */
    public function actionDelete($id)
    {
        $this->forcePostRequest();
        
        $model = Task::find()->contentContainer($this->contentContainer)->where(['ct_post.id' => $id])->one();

        if (!$model) {
            throw new \yii\web\HttpException(404, 'Auftrag nicht gefunden!');
        }

        if (!$model->content->canEdit() || $model->content->created_by != Yii::$app->user->id) {
            throw new \yii\web\HttpException(403, 'Zugriff verweigert! Nur der Ersteller darf diesen Auftrag löschen.');
        }

        $model->delete();
        
        $this->view->success(Yii::t('ClassTaskModule.base', 'Task successfully deleted!'));

        return $this->redirect($this->contentContainer->createUrl('/class-task/dashboard/index'));
    }
}