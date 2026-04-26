<?php

namespace humhub\modules\classtask\widgets;

// Wir nutzen jetzt das gleiche moderne Widget wie der Kalender!
use humhub\modules\content\widgets\stream\WallStreamModuleEntryWidget;

class WallEntry extends WallStreamModuleEntryWidget
{
    /**
     * @var \humhub\modules\classtask\models\Task
     */
    public $model;

    public $editRoute = '/class-task/task/edit';

    /**
     * Rendert den Inhalt in den Stream-Rahmen
     */
    protected function renderContent()
    {
        return $this->render('wallEntry', [
            'task' => $this->model
        ]);
    }

    /**
     * (Optional) Gibt den Titel für den Stream-Header zurück
     */
    protected function getTitle()
    {
        return $this->model->title;
    }
}