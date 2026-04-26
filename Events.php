<?php
namespace humhub\modules\classtask;

use Yii;
use humhub\modules\classtask\models\Task;
use humhub\modules\classtask\models\TaskCalendarItem;

class Events
{
    public static function onSpaceMenuInit($event)
    {
        $space = $event->sender->space;

        $module = Yii::$app->getModule('class-task');

        // Den Menüpunkt nur anzeigen, wenn:
        // 1. Das Modul aktiviert ist
        // 2. Der aktuelle Benutzer ein Lehrer (oder Space-Admin) ist
        if ($space->isModuleEnabled('class-task') && $module->isTeacher($space)) {
            $event->sender->addItem([
                'label' => Yii::t('ClassTaskModule.base', 'Tasks'),
                'group' => 'modules',
                'url' => $space->createUrl('/class-task/dashboard/index'),
                'icon' => '<i class="fa fa-tasks"></i>',
                'isActive' => (Yii::$app->controller->module && Yii::$app->controller->module->id == 'class-task'),
                'sortOrder' => 300,
            ]);
        }
    }

    /**
     * Wird vom HumHub-Kalender aufgerufen, wenn er Termine braucht.
     */
    public static function onGetCalendarItems($event)
    {
        $start = clone $event->start;
        $end = clone $event->end;
        $container = $event->contentContainer;

        // 1. Wenn der Container ein Benutzerprofil ist, haben wir hier nichts zu suchen!
        if ($container instanceof \humhub\modules\user\models\User) {
            return;
        }

        // 2. Wenn es ein Space ist, prüfen wir sauber, ob das Modul aktiviert ist
        if ($container instanceof \humhub\modules\space\models\Space && !$container->isModuleEnabled('class-task')) {
            return;
        }

        if ($container === null || !$container->isModuleEnabled('class-task')) {
            return; 
        }

        // Alle Aufträge mit einer Deadline im aktuellen Container (Space)
        $query = Task::find()->contentContainer($container);
        $query->andWhere(['IS NOT', 'deadline', null]);

        $tasks = $query->all();

        $calendarItems = [];
        foreach ($tasks as $task) {
            if (empty($task->deadline)) {
                continue;
            }

            $deadline = new \DateTime($task->deadline);

            // Prüfen ob die Deadline in den vom Kalender angefragten Zeitraum fällt
            if ($deadline >= $start && $deadline <= $end) {
                $item = new TaskCalendarItem();
                $item->id = 'task_' . $task->id;
                $item->title = '🎯 ' . $task->title; // Emoji zur Hervorhebung
                $item->color = '#e67e22'; // Einheitliches Orange für Aufträge
                
                // Der Termin endet zur Deadline
                $item->end = clone $deadline;
                
                // Und startet 1 Stunde vorher
                $item->start = clone $deadline;
                $item->start->modify('-1 hour');
                
                // Es ist ein Zeitblock, kein ganztägiges Event
                $item->allDay = false; 
                
                $item->url = $task->content->getUrl(); // Klick auf Kalendereintrag führt in den Stream zum Auftrag
                
                $calendarItems[] = $item;
            }
        }

        $event->addItems('class-task', $calendarItems);
    }

    public static function onGetCalendarItemTypes($event)
    {
        $event->addType('class-task', [
            'title' => Yii::t('ClassTaskModule.base', 'Class Tasks'),
            'color' => '#e67e22',
        ]);
    }

    public static function onLayoutAddonsInit($event)
    {
        // Globally mutes the HumHub native time text for task events if not trapped gracefully
        \Yii::$app->view->registerCss('.cs-hide-time .fc-time { display: none !important; }');
    }
}