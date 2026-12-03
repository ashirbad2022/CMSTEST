<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbacksSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="ff-feedbacks-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'feedback_id') ?>

    <?= $form->field($model, 'ff_emp_master_id') ?>

    <?= $form->field($model, 'class_date') ?>

    <?= $form->field($model, 'class_start_time') ?>

    <?= $form->field($model, 'class_end_time') ?>

    <?php // echo $form->field($model, 'topic_name') ?>

    <?php // echo $form->field($model, 'lecture_no') ?>

    <?php // echo $form->field($model, 'ff_semestar') ?>

    <?php // echo $form->field($model, 'ff_batch_id') ?>

    <?php // echo $form->field($model, 'ff_section_id') ?>

    <?php // echo $form->field($model, 'ff_house_id') ?>

    <?php // echo $form->field($model, 'class_strength') ?>

    <?php // echo $form->field($model, 'is_lecture_plan') ?>

    <?php // echo $form->field($model, 'no_of_interuption') ?>

    <?php // echo $form->field($model, 'is_first_row_occupied') ?>

    <?php // echo $form->field($model, 'full_score') ?>

    <?php // echo $form->field($model, 'obtained_score') ?>

    <?php // echo $form->field($model, 'any_suggestion') ?>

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
