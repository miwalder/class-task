<?php
use humhub\libs\Html;
use humhub\modules\content\widgets\richtext\RichText;

/* @var $task \humhub\modules\classtask\models\Task */
/* @var $students \humhub\modules\user\models\User[] */
?>

<div class="panel panel-default">
    <div class="panel-heading">
        <?= Yii::t('ClassTaskModule.base', '<strong>Task:</strong>') ?> <?= Html::encode($task->title) ?>
        
        <div class="pull-right">
            <?= Html::a('<i class="fa fa-arrow-left"></i> ' . Yii::t('ClassTaskModule.base', 'Back to overview'), $this->context->contentContainer->createUrl('/class-task/dashboard/index'), ['class' => 'btn btn-default btn-sm']) ?>
        </div>
    </div>
    <div class="panel-body">
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 25px; border-left: 4px solid #015887;">
            <?= Yii::t('ClassTaskModule.base', '<strong>Task description:</strong>') ?><br>
            <?= RichText::output($task->message) ?>
        </div>

        <h4 style="margin-bottom: 20px;"><?= Yii::t('ClassTaskModule.base', 'Student solutions') ?></h4>

        <?php if (empty($students)): ?>
            <div class="alert alert-warning">
                <i class="fa fa-exclamation-triangle"></i> <?= Yii::t('ClassTaskModule.base', 'You have not selected a student group in the space settings yet, or the group is empty.') ?>
            </div>
        <?php else: ?>
            
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 20%;"><?= Yii::t('ClassTaskModule.base', 'Student') ?></th>
                        <th style="width: 15%;"><?= Yii::t('ClassTaskModule.base', 'Status') ?></th>
                        <th><?= Yii::t('ClassTaskModule.base', 'Submitted solution') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <?php 
                        // Wir nutzen unsere Hilfsfunktionen aus dem Task-Model!
                        $hasSubmitted = $task->hasUserSubmitted($student->id);
                        $submission = $hasSubmitted ? $task->getUserSubmission($student->id) : null;
                        ?>
                        <tr>
                            <td style="vertical-align: top; padding-top: 15px;">
                                <strong><?= Html::encode($student->displayName) ?></strong>
                            </td>
                            <td style="vertical-align: top; padding-top: 15px;">
                                <?php if ($hasSubmitted): ?>
                                    <span style="color: #28a745; font-weight: bold;"><i class="fa fa-check"></i> <?= Yii::t('ClassTaskModule.base', 'Submitted') ?></span>
                                <?php elseif ($submission !== null): ?>
                                    <span style="color: #ffc107; font-weight: bold;"><i class="fa fa-undo"></i> <?= Yii::t('ClassTaskModule.base', 'In revision') ?></span>
                                <?php else: ?>
                                    <span style="color: #dc3545; font-weight: bold;"><i class="fa fa-times"></i> <?= Yii::t('ClassTaskModule.base', 'Pending') ?></span>
                                <?php endif; ?>
                            </td>
                            <td style="vertical-align: top; padding-top: 15px;">
                                <?php if ($submission !== null): ?>
                                    <div style="background-color: #fff; padding: 15px; border: 1px solid #ddd; border-radius: 4px; position: relative;">
                                        
                                        <?php if ($hasSubmitted): ?>
                                        <div style="position: absolute; top: 10px; right: 10px;">
                                            <?= Html::a('<i class="fa fa-undo"></i> ' . Yii::t('ClassTaskModule.base', 'Reject'), 
                                                $this->context->contentContainer->createUrl('/class-task/dashboard/reset', ['taskId' => $task->id, 'studentId' => $student->id]), 
                                                [
                                                    'class' => 'btn btn-danger btn-xs',
                                                    'data-method' => 'POST',
                                                    'data-confirm' => Yii::t('ClassTaskModule.base', 'Do you want to release this submission for revision?')
                                                ]) 
                                            ?>
                                        </div>
                                        <?php endif; ?>

                                        <div style="padding-right: <?= $hasSubmitted ? '90px' : '0' ?>; margin-bottom: 15px;">
                                            <?= RichText::output($submission->message) ?>
                                        </div>
                                        
                                        <div style="border-top: 1px dashed #ccc; padding-top: 15px; margin-top: 15px;">
                                            <label style="font-size: 13px; color: #555; margin-bottom: 10px; display: block;">
                                                <i class="fa fa-commenting-o"></i> <?= Yii::t('ClassTaskModule.base', 'Your feedback for ') . Html::encode($student->displayName) ?>:
                                            </label>
                                            
                                            <?= Html::beginForm($this->context->contentContainer->createUrl('/class-task/dashboard/save-comment', ['taskId' => $task->id, 'studentId' => $student->id]), 'POST') ?>
                                                
                                                <?= \humhub\modules\content\widgets\richtext\RichTextField::widget([
                                                    'name' => 'teacher_comment',
                                                    'value' => $submission->teacher_comment, // Alten Kommentar laden, falls vorhanden
                                                    'placeholder' => Yii::t('ClassTaskModule.base', 'Write your feedback here...'),
                                                    'id' => 'teacher_comment_' . $submission->id // Wichtig: Eindeutige ID für jedes Kind!
                                                ]) ?>
                                                
                                                <div style="margin-top: 10px; text-align: right;">
                                                    <button type="submit" class="btn btn-primary btn-sm" data-ui-loader>
                                                        <i class="fa fa-save"></i> <?= Yii::t('ClassTaskModule.base', 'Save feedback') ?>
                                                    </button>
                                                </div>
                                                
                                            <?= Html::endForm() ?>
                                        </div>

                                    </div>
                                <?php else: ?>
                                    <em style="color: #999;"><?= Yii::t('ClassTaskModule.base', 'This child has not submitted a solution yet.') ?></em>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
        <?php endif; ?>

    </div>
</div>