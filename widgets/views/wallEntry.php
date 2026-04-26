<?php
use humhub\libs\Html;
use humhub\modules\content\widgets\richtext\RichText;
use humhub\modules\content\widgets\richtext\RichTextField;
use humhub\modules\ui\icon\widgets\Icon;

/* @var $task \humhub\modules\classtask\models\Task */

$hasSubmitted = $task->hasUserSubmitted(Yii::$app->user->id);
// IMMER laden, damit wir den alten Text ins Feld packen können
$submission = $task->getUserSubmission(Yii::$app->user->id);

// Die Standard-Farbe für Icons in HumHub
$color = 'var(--text-color-secondary)';
?>

<div class="mt-3">
    
    <?php if (!empty($task->message)) : ?>
        <div class="event-info-section clearfix mb-2">
            <?= Icon::get('file-text')->color($color)->left()->size(Icon::SIZE_LG)->style('margin-top:2px;')->fixedWith() ?>
            <div class="event-info-section-content" data-ui-markdown data-ui-show-more>
                <?= RichText::output($task->message) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($task->deadline): ?>
        <div class="event-info-section clearfix mb-2">
            <?= Icon::get('clock-o')->color($color)->left()->size(Icon::SIZE_LG)->style('margin-top:2px;')->fixedWith() ?>
            <div class="event-info-section-content">
                <h1><?= Yii::t('ClassTaskModule.base', 'Deadline') ?>: <strong><?= Yii::$app->formatter->asDatetime($task->deadline, 'short') ?></strong></h1>
            </div>
        </div>
    <?php endif; ?>

    <div class="event-info-section clearfix mt-3">
        <?php if ($hasSubmitted): ?>
            
            <?= Icon::get('check')->color('var(--success)')->left()->size(Icon::SIZE_LG)->style('margin-top:2px;')->fixedWith() ?>
            <div class="event-info-section-content">
                <h1 style="color: var(--success);"><?= Yii::t('ClassTaskModule.base', 'You have already submitted this task') ?></h1>
                
                <?php if (!empty($submission->teacher_comment)): ?>
                    <div style="background-color: #fff3cd; border-radius: 4px; padding: 12px; margin-top: 15px; margin-bottom: 15px; border-left: 4px solid #ffeeba;">
                        <span style="font-size: 13px; font-weight: bold; color: #856404;">
                            <i class="fa fa-commenting"></i> <?= Yii::t('ClassTaskModule.base', 'Teacher feedback:') ?>
                        </span><br>
                        <div style="color: #856404; margin-top: 5px;">
                            <?= RichText::output($submission->teacher_comment) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="background-color: var(--background-color-secondary, #f8f9fa); border-radius: 4px; padding: 12px; margin-top: 10px;">
                    <span style="font-size: 12px; font-weight: bold; color: var(--text-color-secondary);"><?= Yii::t('ClassTaskModule.base', 'Your solution:') ?></span><br>
                    <?= RichText::output($submission->message) ?>
                </div>
            </div>

        <?php else: ?>
            
            <?= Icon::get('pencil')->color($color)->left()->size(Icon::SIZE_LG)->style('margin-top:2px;')->fixedWith() ?>
            <div class="event-info-section-content">
                <h1><?= Yii::t('ClassTaskModule.base', 'Your solution') ?></h1>
                
                <?php if ($submission !== null && !empty($submission->teacher_comment)): ?>
                    <div style="background-color: #fff3cd; border-radius: 4px; padding: 12px; margin-top: 10px; margin-bottom: 20px; border-left: 4px solid #ffeeba;">
                        <span style="font-size: 13px; font-weight: bold; color: #856404;">
                            <i class="fa fa-commenting"></i> <?= Yii::t('ClassTaskModule.base', 'Feedback for revision:') ?>
                        </span><br>
                        <div style="color: #856404; margin-top: 5px;">
                            <?= RichText::output($submission->teacher_comment) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?= Html::beginForm($task->content->container->createUrl('/class-task/submission/submit', ['taskId' => $task->id]), 'POST') ?>
                    
                    <?= RichTextField::widget([
                        'name' => 'message',
                        'value' => $submission ? $submission->message : '',
                        'placeholder' => Yii::t('ClassTaskModule.base', 'Type your answer here or upload a file...'),
                        'id' => 'submission_message_' . $task->id 
                    ]) ?>
                    
                    <div class="mt-2">
                        <?= Html::submitButton(Icon::get('paper-plane') . ' ' . Yii::t('ClassTaskModule.base', 'Submit'), ['class' => 'btn btn-primary', 'data-ui-loader' => '']) ?>
                    </div>
                    
                <?= Html::endForm() ?>
            </div>
            
            <script <?= \humhub\libs\Html::nonce() ?>>
                (function() {
                    var taskId = <?= $task->id ?>;
                    var lsKey = 'class_task_draft_' + taskId;
                    var inputId = 'submission_message_' + taskId + '_input';
                    
                    // 1. Beim Laden: Draft aus localStorage in sessionStorage kopieren
                    try {
                        var savedDraft = window.localStorage.getItem(lsKey);
                        if (savedDraft) {
                            console.log('[Auto-Save] Gefundener Entwurf für Task ' + taskId + ':', savedDraft);
                            var sessionBackup = window.sessionStorage.getItem('RichTextEditor.backup');
                            var backupObj = sessionBackup ? JSON.parse(sessionBackup) : {};
                            
                            // Immer aus localStorage wiederherstellen, wenn die Seite neu lädt
                            // und noch nichts oder nichts Neueres im sessionStorage ist
                            if (!backupObj[inputId] || backupObj[inputId].trim() === '') {
                                backupObj[inputId] = savedDraft;
                                window.sessionStorage.setItem('RichTextEditor.backup', JSON.stringify(backupObj));
                                console.log('[Auto-Save] Entwurf in sessionStorage geschrieben für HumHub.');
                            }
                        }
                    } catch(e) {
                        console.error('[Auto-Save] LocalStorage Restore Error:', e);
                    }

                    // 2. Alle 3 Sekunden: Aktuellen Entwurf in den localStorage spiegeln
                    setInterval(function() {
                        try {
                            var sessionBackup = window.sessionStorage.getItem('RichTextEditor.backup');
                            if (sessionBackup) {
                                var backupObj = JSON.parse(sessionBackup);
                                if (backupObj[inputId] && backupObj[inputId].trim() !== '') {
                                    window.localStorage.setItem(lsKey, backupObj[inputId]);
                                } else if (backupObj[inputId] === '') {
                                    // Falls es im Editor absichtlich gelöscht wurde
                                    window.localStorage.removeItem(lsKey);
                                }
                            }
                        } catch(e) {}
                    }, 3000);

                    // 3. Beim Verlassen der Seite ein letztes Mal speichern
                    window.addEventListener('beforeunload', function() {
                        try {
                            var sessionBackup = window.sessionStorage.getItem('RichTextEditor.backup');
                            if (sessionBackup) {
                                var backupObj = JSON.parse(sessionBackup);
                                if (backupObj[inputId] && backupObj[inputId].trim() !== '') {
                                    window.localStorage.setItem(lsKey, backupObj[inputId]);
                                }
                            }
                        } catch(e) {}
                    });

                    // 4. Beim erfolgreichen Abschicken des Formulars den persistenten Entwurf löschen
                    $(document).on('humhub:content:afterSubmit', function(e, response) {
                        // HumHub Event für Form-Submissions
                        window.localStorage.removeItem(lsKey);
                        console.log('[Auto-Save] Entwurf nach Submit gelöscht.');
                    });
                    
                    // Fallback für normalen Button-Klick (falls Event nicht triggert)
                    $(document).ready(function() {
                        $('#submission_message_' + taskId).closest('form').find('button[type="submit"]').on('click', function() {
                            setTimeout(function() { window.localStorage.removeItem(lsKey); }, 1000);
                        });
                    });
                })();
            </script>

        <?php endif; ?>
    </div>

</div>