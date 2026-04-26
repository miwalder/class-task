<?php
use humhub\libs\Html;
use humhub\modules\ui\form\widgets\ActiveForm;
use humhub\modules\user\models\Group;
use yii\helpers\ArrayHelper;

// Alle globalen HumHub-Gruppen aus der Datenbank laden
$groups = ArrayHelper::map(Group::find()->all(), 'id', 'name');
?>

<div class="panel panel-default">
    <div class="panel-heading">
        <?= Yii::t('ClassTaskModule.base', 'Configure <strong>Class Tasks</strong>') ?>
    </div>
    <div class="panel-body">
        
        <div class="alert alert-info">
            <i class="fa fa-info-circle"></i> <?= Yii::t('ClassTaskModule.base', 'Define which groups in this space receive which permissions for tasks.') ?>
        </div>

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'teacherGroupId')->dropDownList($groups, ['prompt' => Yii::t('ClassTaskModule.base', '- Please choose -')]) ?>

        <?= $form->field($model, 'studentGroupId')->dropDownList($groups, ['prompt' => Yii::t('ClassTaskModule.base', '- Please choose -')]) ?>

        <hr>

        <?= Html::submitButton(Yii::t('ClassTaskModule.base', 'Save'), ['class' => 'btn btn-primary', 'data-ui-loader' => '']) ?>

        <?php ActiveForm::end(); ?>

    </div>
</div>