<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbackAnswersSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="ff-feedback-answers-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'answer_id') ?>

    <?= $form->field($model, 'ref_feedback_id') ?>

    <?= $form->field($model, 'question_id') ?>

    <?= $form->field($model, 'score') ?>

    <?= $form->field($model, 'assessor_comment') ?>

    <?php // echo $form->field($model, 'is_status') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
