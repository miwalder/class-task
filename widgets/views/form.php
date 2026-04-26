<?php
use yii\helpers\Html;
use humhub\modules\ui\form\widgets\DatePicker;
use Yii;
?>

<div style="margin-bottom: 15px;">
    <?= Html::textInput('Task[title]', '', [
        'class' => 'form-control', 
        'placeholder' => Yii::t('ClassTaskModule.base', 'Task title (e.g. "Math Homework")'),
        'required' => true
    ]) ?>
</div>

<div style="margin-bottom: 10px;">
    <label for="task-deadline" style="color: #888; font-weight: normal; margin-bottom: 5px;"><?= Yii::t('ClassTaskModule.base', 'Deadline (optional):') ?></label>
    <?= DatePicker::widget([
        'name' => 'Task[deadline]',
        'options' => ['class' => 'form-control', 'id' => 'task-deadline']
    ]) ?>
</div>