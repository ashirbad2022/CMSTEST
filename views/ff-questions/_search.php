<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfQuestionsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="ff-questions-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'question_id') ?>

    <?= $form->field($model, 'primary_heading') ?>

    <?= $form->field($model, 'secondary_heading') ?>

    <?= $form->field($model, 'comment_one') ?>

    <?= $form->field($model, 'comment_two') ?>

    <?php // echo $form->field($model, 'comment_three') ?>

    <?php // echo $form->field($model, 'comment_four') ?>

    <?php // echo $form->field($model, 'comment_five') ?>

    <?php // echo $form->field($model, 'render_at') ?>

    <?php // echo $form->field($model, 'is_status') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
