<?php
use humhub\libs\Html;

/* @var $tasks \humhub\modules\classtask\models\Task[] */

// Hole die Schüler-Gruppe, um "Fehlende" berechnen zu können
$settings = Yii::$app->getModule('class-task')->settings->contentContainer($this->context->contentContainer);
$studentGroupId = $settings->get('studentGroupId');
$students = [];
if ($studentGroupId) {
    $group = \humhub\modules\user\models\Group::findOne($studentGroupId);
    if ($group) {
        foreach ($group->getUsers()->all() as $user) {
            if (!Yii::$app->getModule('class-task')->isTeacher($this->context->contentContainer, $user->id)) {
                $students[] = $user;
            }
        }
    }
}
?>

<div class="panel panel-default">
    <div class="panel-heading">
        <i class="fa fa-tasks"></i> <?= Yii::t('ClassTaskModule.base', '<strong>Class Tasks</strong> Overview') ?>
        
        <div class="pull-right">
            <?= Html::a('<i class="fa fa-plus"></i> ' . Yii::t('ClassTaskModule.base', 'New task'), $this->context->contentContainer->createUrl('/class-task/task/create'), ['class' => 'btn btn-success btn-sm']) ?>
        </div>
    </div>
    <div class="panel-body">
        
        <?php if (empty($tasks)): ?>
            <div class="alert alert-info">
                <?= Yii::t('ClassTaskModule.base', 'You have not created any tasks in this space yet.') ?>
            </div>
        <?php else: ?>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><?= Yii::t('ClassTaskModule.base', 'Task title') ?></th>
                        <th><?= Yii::t('ClassTaskModule.base', 'Deadline') ?></th>
                        <th style="width: 20%;"><?= Yii::t('ClassTaskModule.base', 'Submitted solutions') ?></th>
                        <th style="width: 30%;" class="text-right"><?= Yii::t('ClassTaskModule.base', 'Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <?php
                        $missingNames = [];
                        $submittedCount = 0;
                        foreach ($students as $student) {
                            if ($task->hasUserSubmitted($student->id)) {
                                $submittedCount++;
                            } else {
                                $missingNames[] = $student->displayName;
                            }
                        }
                        
                        $tooltipText = empty($missingNames) ? Yii::t('ClassTaskModule.base', 'Everyone has submitted!') : Yii::t('ClassTaskModule.base', 'Missing: ') . implode(', ', $missingNames);
                        ?>
                        <tr>
                            <td style="vertical-align: middle;">
                                <strong><?= Html::encode($task->title) ?></strong>
                            </td>
                            <td style="vertical-align: middle;">
                                <?= $task->deadline ? Yii::$app->formatter->asDatetime($task->deadline, 'short') : '<span style="color: #ccc;">' . Yii::t('ClassTaskModule.base', 'No deadline') . '</span>' ?>
                            </td>
                            <td style="vertical-align: middle;">
                                <span class="badge" style="background-color: #015887; cursor: help;" data-toggle="tooltip" data-placement="top" title="<?= Html::encode($tooltipText) ?>">
                                    <?= $submittedCount ?> / <?= count($students) ?> <?= Yii::t('ClassTaskModule.base', 'SUBMISSIONS') ?>
                                </span>
                            </td>
                            <td style="vertical-align: middle;" class="text-right">
                                <?= Html::a('<i class="fa fa-eye"></i> ' . Yii::t('ClassTaskModule.base', 'View solutions'), $this->context->contentContainer->createUrl('/class-task/dashboard/view', ['id' => $task->id]), ['class' => 'btn btn-primary btn-sm']) ?>
                                <?= Html::a('<i class="fa fa-pencil"></i>', $this->context->contentContainer->createUrl('/class-task/task/update', ['id' => $task->id]), ['class' => 'btn btn-default btn-sm', 'data-toggle' => 'tooltip', 'title' => Yii::t('ClassTaskModule.base', 'Edit')]) ?>
                                <?php if ($task->content->created_by == Yii::$app->user->id): ?>
                                <?= \humhub\widgets\Button::danger()->icon('trash')->sm()->tooltip(Yii::t('ClassTaskModule.base', 'Delete'))
                                    ->action('client.post', $this->context->contentContainer->createUrl('/class-task/task/delete', ['id' => $task->id]))
                                    ->confirm(Yii::t('ClassTaskModule.base', 'Delete'), Yii::t('ClassTaskModule.base', 'Are you sure you want to delete this task? All student submissions will be lost!')) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <script>
                // Tooltips initialisieren (falls nicht automatisch durch HumHub Core)
                $(function () {
                  $('[data-toggle="tooltip"]').tooltip()
                });
            </script>
        <?php endif; ?>

    </div>
</div>