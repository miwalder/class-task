<?php
use humhub\modules\classtask\Events;
use humhub\modules\space\widgets\Menu;
use humhub\modules\calendar\interfaces\CalendarService;

return [
    'id' => 'class-task',
    'class' => 'humhub\modules\classtask\Module',
    'namespace' => 'humhub\modules\classtask',
    'events' => [
        // Wir klinken uns in das linke Space-Menü ein
        [
            'class' => Menu::class,
            'event' => Menu::EVENT_INIT,
            'callback' => [Events::class, 'onSpaceMenuInit'],
        ],
        // HumHub Kalender Integration
        [
            'class' => CalendarService::class,
            'event' => 'findItems', 
            'callback' => [Events::class, 'onGetCalendarItems']
        ],
        [
            'class' => CalendarService::class,
            'event' => 'getItemTypes',
            'callback' => [Events::class, 'onGetCalendarItemTypes']
        ],
        [
            'class' => \humhub\widgets\LayoutAddons::class,
            'event' => 'init',
            'callback' => [Events::class, 'onLayoutAddonsInit']
        ],
    ],
];