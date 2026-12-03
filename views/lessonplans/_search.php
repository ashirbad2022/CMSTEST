<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\LessonplansSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="lessonplans-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'lessonplan_id') ?>

    <?= $form->field($model, 'item_name') ?>

    <?= $form->field($model, 'lesson_co') ?>

    <?= $form->field($model, 'lesson_book') ?>

    <?php // echo $form->field($model, 'book_page') ?>

    <?php // echo $form->field($model, 'ppt_url') ?>

    <?php // echo $form->field($model, 'video_url') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('academics', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('academics', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
