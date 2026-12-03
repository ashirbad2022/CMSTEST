<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\LessonplanDocsSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="lessonplan-docs-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'lessonplan_docs_id') ?>

    <?= $form->field($model, 'lessonplan_docs_details') ?>

    <?= $form->field($model, 'lessonplan_docs_lessonplan_detail_id') ?>

    <?= $form->field($model, 'lessonplan_docs_path') ?>

    <?= $form->field($model, 'lessonplan_docs_submited_at') ?>

    <?php // echo $form->field($model, 'lessonplan_docs_status') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('academics', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('academics', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
