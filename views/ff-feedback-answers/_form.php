<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbackAnswers $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="ff-feedback-answers-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'ref_feedback_id')->textInput() ?>

    <?= $form->field($model, 'question_id')->textInput() ?>

    <?= $form->field($model, 'score')->textInput() ?>

    <?= $form->field($model, 'assessor_comment')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'is_status')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <?= $form->field($model, 'updated_by')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
