<?php

namespace humhub\modules\classtask\models;

use humhub\modules\calendar\interfaces\event\CalendarEventIF;
use humhub\modules\calendar\models\CalendarEntryType;

/**
 * Repräsentiert einen Auftrag (Task) im HumHub Kalender
 */
class TaskCalendarItem extends \yii\base\BaseObject implements CalendarEventIF
{
    public $id;
    public $title;
    public $start;
    public $end;
    public $color;
    public $url;
    public $allDay = false;

    // --- Die Pflicht-Funktionen (Getter) für den HumHub-Kalender ---

    public function getId() {
        return $this->id;
    }

    public function getUid() {
        return 'class_task_' . $this->id; 
    }

    public function getTitle() {
        return $this->title;
    }

    public function getStartDateTime() {
        return $this->start;
    }

    public function getEndDateTime() {
        return $this->end;
    }

    public function getTimezone() {
        return date_default_timezone_get();
    }

    public function isAllDay() {
        return $this->allDay; 
    }

    public function getColor() {
        return $this->color;
    }

    public function getUrl() {
        return $this->url;
    }
    
    public function getDescription() {
        return '';
    }

    public function getEventType() {
        return new CalendarEntryType([
            'id' => 'class-task', 
            'name' => 'Klassen-Auftrag', 
            'color' => $this->color
        ]);
    }

    public function getEndTimezone() {
        return $this->getTimezone();
    }

    public function getLocation() {
        return null;
    }

    public function getBadge() {
        return null;
    }

    public function getCalendarOptions() {
        return [
            'classNames' => ['cs-hide-time'],
            'className' => 'cs-hide-time',
            'displayEventTime' => false
        ];
    }

    public function getLastModified() {
        return null;
    }

    public function getSequence() {
        return 0;
    }
}
