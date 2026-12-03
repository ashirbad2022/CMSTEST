<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\FloormanagerSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="floormanager-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'fm_id') ?>

    <?= $form->field($model, 'fm_date') ?>

    <?= $form->field($model, 'fm_classstarttime') ?>

    <?= $form->field($model, 'fm_classendtime') ?>

    <?= $form->field($model, 'fm_course_id') ?>

    <?php // echo $form->field($model, 'fm_batch_id') ?>

    <?php // echo $form->field($model, 'fm_semester') ?>

    <?php // echo $form->field($model, 'fm_section_house_type') ?>

    <?php // echo $form->field($model, 'fm_section_house_id') ?>

    <?php // echo $form->field($model, 'fm_subject_id') ?>

    <?php // echo $form->field($model, 'fm_actual_teacher_id') ?>

    <?php // echo $form->field($model, 'fm_is_actual_teacher_absent') ?>

    <?php // echo $form->field($model, 'fm_actual_teacher_absent_type') ?>

    <?php // echo $form->field($model, 'fm_substitute_teacher_id') ?>

    <?php // echo $form->field($model, 'fm_teacher_type') ?>

    <?php // echo $form->field($model, 'fm_student_group') ?>

    <?php // echo $form->field($model, 'abnormality_remarks') ?>

    <?php // echo $form->field($model, 'late_coming') ?>

    <?php // echo $form->field($model, 'over_time') ?>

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
