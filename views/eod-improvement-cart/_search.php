<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\EodImprovementCartSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="eod-improvement-cart-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'student_id') ?>

    <?= $form->field($model, 'stu_regno') ?>

    <?= $form->field($model, 'stu_semester') ?>

    <?= $form->field($model, 'paper_code') ?>

    <?php // echo $form->field($model, 'paper_name') ?>

    <?php // echo $form->field($model, 'grade') ?>

    <?php // echo $form->field($model, 'component') ?>

    <?php // echo $form->field($model, 'fee_amount') ?>

    <?php // echo $form->field($model, 'payment_status') ?>

    <?php // echo $form->field($model, 'application_status') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'is_status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
