<?php
namespace humhub\modules\classtask\controllers;

use humhub\modules\content\components\ContentContainerController;
use humhub\modules\classtask\models\Task;
use humhub\modules\classtask\models\Submission;
use Yii;

class SubmissionController extends ContentContainerController
{
    /**
     * Nimmt die Abgabe des Kindes entgegen
     */
public function actionSubmit($taskId)
    {
        $task = Task::findOne(['id' => $taskId]);
        
        // Sicherheitsprüfung: Gibt es den Auftrag? Hat er schon final abgegeben?
        if (!$task || $task->hasUserSubmitted(Yii::$app->user->id)) {
            return $this->redirect($this->contentContainer->createUrl('/')); 
        }

        // 1. Prüfen, ob schon ein (zurückgewiesener) Eintrag existiert
        $submission = \humhub\modules\classtask\models\Submission::findOne(['post_id' => $task->id, 'user_id' => Yii::$app->user->id]);
        
        // 2. Wenn nicht, erstellen wir einen ganz neuen
        if (!$submission) {
            $submission = new \humhub\modules\classtask\models\Submission();
            $submission->post_id = $task->id;
            $submission->user_id = Yii::$app->user->id;
        }

        // 3. Text & Bilder aktualisieren und Status (wieder) auf 1 setzen
        $submission->message = Yii::$app->request->post('message'); 
        $submission->status = 1;

        if ($submission->save()) {
            \humhub\modules\content\widgets\richtext\RichText::postProcess($submission->message, $submission);
            $this->view->success(Yii::t('ClassTaskModule.base', 'Your solution has been successfully submitted!'));
        } else {
            $this->view->error('Fehler beim Speichern.');
        }

        return $this->redirect($this->contentContainer->createUrl('/'));
    }
}