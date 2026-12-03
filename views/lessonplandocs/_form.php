<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\LessonplanDocs */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="lessonplan-docs-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'lessonplan_docs_details')->textInput(['maxlength' => 100]) ?>

    <?= $form->field($model, 'lessonplan_docs_lessonplan_detail_id')->textInput() ?>

    <?= $form->field($model, 'lessonplan_docs_path')->textInput(['maxlength' => 150]) ?>

    <?= $form->field($model, 'lessonplan_docs_submited_at')->textInput() ?>

    <?= $form->field($model, 'lessonplan_docs_status')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Create') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
