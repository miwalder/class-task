<?php

namespace humhub\modules\classtask\widgets;

use humhub\modules\content\widgets\WallCreateContentForm;

class WallCreateForm extends WallCreateContentForm
{
    // Die URL zu unserem Controller von eben
    public $submitUrl = '/class-task/task/create';
    
    // Beschriftung des Speichern-Buttons
    public $submitButtonText = 'Auftrag erstellen';

    /**
     * @inheritdoc
     */
    public function renderForm()
    {
        // Rendert unsere eigenen Eingabefelder (siehe Schritt 3)
        return $this->render('form');
    }
}