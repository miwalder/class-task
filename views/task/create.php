<?php
use humhub\modules\ui\form\widgets\ActiveForm;
use humhub\libs\Html;
use humhub\modules\content\widgets\richtext\RichTextField;
use humhub\modules\ui\form\widgets\DatePicker;
use Yii;
?>

<div class="panel panel-default">
    <div class="panel-heading">
        <?= Yii::t('ClassTaskModule.base', 'Create <strong>new task</strong>') ?>
    </div>
    <div class="panel-body">
        
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'title')->textInput([
            'placeholder' => Yii::t('ClassTaskModule.base', 'e.g. "Math Homework p. 12"')
        ])->label(Yii::t('ClassTaskModule.base', 'Task title')) ?>

        <?= $form->field($model, 'message')->widget(RichTextField::class, [
            'placeholder' => Yii::t('ClassTaskModule.base', 'Describe what the students should do here...')
        ])->label(Yii::t('ClassTaskModule.base', 'Task description')) ?>

        <?= $form->field($model, 'deadline')->input('datetime-local')->label(Yii::t('ClassTaskModule.base', 'Deadline (optional)')) ?>

        <hr>

        <div class="form-group">
            <?= Html::submitButton(Yii::t('ClassTaskModule.base', 'Save task'), ['class' => 'btn btn-primary', 'data-ui-loader' => '']) ?>
            <?= Html::a(Yii::t('ClassTaskModule.base', 'Cancel'), $this->context->contentContainer->createUrl('/class-task/dashboard/index'), ['class' => 'btn btn-default']) ?>
        </div>

        <?php ActiveForm::end(); ?>
        
    </div>
</div>