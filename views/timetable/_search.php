<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\SectionhousesubjectteacherSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="sectionhousesubjectteacher-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'shst_id') ?>

    <?= $form->field($model, 'shst_course_id') ?>

    <?= $form->field($model, 'shst_batch_id') ?>

    <?= $form->field($model, 'shst_semester') ?>

    <?= $form->field($model, 'shst_section_house_type') ?>

    <?php // echo $form->field($model, 'shst_section_house_id') ?>

    <?php // echo $form->field($model, 'shst_semester_master_id') ?>

    <?php // echo $form->field($model, 'shst_subject_id') ?>

    <?php // echo $form->field($model, 'shst_teacher_id') ?>

    <?php // echo $form->field($model, 'teacher_type') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'is_status') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('academics', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('academics', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
