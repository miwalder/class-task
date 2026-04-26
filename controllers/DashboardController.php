<?php
namespace humhub\modules\classtask\controllers;

use humhub\modules\content\components\ContentContainerController;
use humhub\modules\classtask\models\Task;
use Yii;
use yii\web\HttpException;

class DashboardController extends ContentContainerController
{
    /**
     * Zeigt die Übersichtstabelle aller Aufträge an
     */
    public function actionIndex()
    {
        // TÜRSTEHER: Nur für Lehrpersonen!
        if (!Yii::$app->getModule('class-task')->isTeacher($this->contentContainer)) {
            throw new HttpException(403, 'Zugriff verweigert! Dieser Bereich ist nur für Lehrpersonen zugänglich.');
        }

        // Hole alle Aufträge dieses Spaces, sortiert nach Erstelldatum (neueste zuerst)
        $tasks = Task::find()->contentContainer($this->contentContainer)->orderBy(['content.created_at' => SORT_DESC])->all();

        return $this->render('index', [
            'tasks' => $tasks,
        ]);
    }
    /**
     * Zeigt die Detailansicht (die abgegebenen Lösungen) eines spezifischen Auftrags
     */
    /**
     * Zeigt die Detailansicht (die abgegebenen Lösungen) eines spezifischen Auftrags
     */
    public function actionView($id)
    {
        // TÜRSTEHER: Darf der aktuell eingeloggte User diese Seite sehen?
        if (!Yii::$app->getModule('class-task')->isTeacher($this->contentContainer)) {
            throw new HttpException(403, 'Zugriff verweigert!');
        }

        $task = Task::find()->contentContainer($this->contentContainer)->where(['ct_post.id' => $id])->one();
        if (!$task) {
            throw new HttpException(404, 'Auftrag nicht gefunden!');
        }

        $settings = Yii::$app->getModule('class-task')->settings->contentContainer($this->contentContainer);
        $studentGroupId = $settings->get('studentGroupId');

        // Die Liste der Schüler zusammenstellen
        $students = [];
        if ($studentGroupId) {
            $group = \humhub\modules\user\models\Group::findOne($studentGroupId);
            if ($group) {
                // Alle User der Gruppe durchgehen
                foreach ($group->getUsers()->all() as $user) {
                    
                    // TÜRSTEHER-FILTER: Ist dieser User eine Lehrperson? 
                    // Wenn NEIN, fügen wir ihn der Liste der Schüler hinzu!
                    if (!Yii::$app->getModule('class-task')->isTeacher($this->contentContainer, $user->id)) {
                        $students[] = $user;
                    }
                    
                }
            }
        }

        return $this->render('view', [
            'task' => $task,
            'students' => $students,
        ]);
    }

    public function actionReset($taskId, $studentId)
    {
        if (!Yii::$app->getModule('class-task')->isTeacher($this->contentContainer)) {
            throw new HttpException(403, 'Zugriff verweigert!');
        }

        $submission = \humhub\modules\classtask\models\Submission::findOne([
            'post_id' => $taskId,
            'user_id' => $studentId
        ]);

        // ÄNDERUNG: Statt delete() setzen wir den Status auf 0
        if ($submission) {
            $submission->status = 0;
            $submission->save();
            $this->view->success('Die Abgabe wurde zur erneuten Bearbeitung freigegeben.');
        } else {
            $this->view->error('Keine Abgabe gefunden.');
        }

        return $this->redirect($this->contentContainer->createUrl('/class-task/dashboard/view', ['id' => $taskId]));
    }

    /**
     * Speichert den Kommentar der Lehrperson zu einer Abgabe
     */
    public function actionSaveComment($taskId, $studentId)
    {
        // TÜRSTEHER: Nur für Lehrpersonen!
        if (!Yii::$app->getModule('class-task')->isTeacher($this->contentContainer)) {
            throw new \yii\web\HttpException(403, 'Zugriff verweigert!');
        }

        $submission = \humhub\modules\classtask\models\Submission::findOne([
            'post_id' => $taskId,
            'user_id' => $studentId
        ]);

        if ($submission) {
            $submission->teacher_comment = Yii::$app->request->post('teacher_comment');
            if ($submission->save()) {
                $this->view->success('Dein Feedback wurde gespeichert!');
            } else {
                $this->view->error('Fehler beim Speichern des Feedbacks.');
            }
        }

        // Seite neu laden (zurück zur Detailansicht)
        return $this->redirect($this->contentContainer->createUrl('/class-task/dashboard/view', ['id' => $taskId]));
    }
}