<?php
use humhub\modules\ui\form\widgets\ActiveForm;
use humhub\libs\Html;
use humhub\modules\content\widgets\richtext\RichTextField;
use humhub\modules\ui\form\widgets\DatePicker;
use Yii;

/* @var $model \humhub\modules\classtask\models\Task */

$editUrl = $model->content->container->createUrl('/class-task/task/edit', ['id' => $model->id]);
?>

<div class="content_edit" id="task_edit_<?= $model->id; ?>">

    <!-- Wir nutzen ActiveForm zum Generieren der Eingabefelder -->
    <?php $form = ActiveForm::begin([
        'id' => 'task-edit-form_' . $model->id,
        'action' => $editUrl
    ]); ?>

    <?= $form->field($model, 'title')->textInput([
        'placeholder' => Yii::t('ClassTaskModule.base', 'e.g. "Math Homework"')
    ])->label(Yii::t('ClassTaskModule.base', 'Task title')) ?>

    <?= $form->field($model, 'message')->widget(RichTextField::class, [
        'placeholder' => Yii::t('ClassTaskModule.base', 'Describe what the students should do here...')
    ])->label(Yii::t('ClassTaskModule.base', 'Task description')) ?>

    <?= $form->field($model, 'deadline')->widget(DatePicker::class)->label(Yii::t('ClassTaskModule.base', 'Deadline (optional)')) ?>

    <div style="margin-top: 15px;">
        <!-- Die data-action-click Attribute sagen dem HumHub-Stream, wie er mit den Buttons umgehen soll! -->
        <?= Html::submitButton(Yii::t('ClassTaskModule.base', 'Save'), [
            'class' => 'btn btn-primary btn-sm', 
            'data-action-click' => 'editSubmit', 
            'data-action-url' => $editUrl,
            'data-ui-loader' => ''
        ]) ?>
        
        <?= Html::button(Yii::t('ClassTaskModule.base', 'Cancel'), [
            'class' => 'btn btn-danger btn-sm', 
            'data-action-click' => 'editCancel', 
            'data-ui-loader' => ''
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
