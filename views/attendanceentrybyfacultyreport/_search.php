<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\StudentAttendanceSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="student-attendance-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'student_attendance_id') ?>

    <?= $form->field($model, 'student_attendance_date') ?>

    <?= $form->field($model, 'student_attendance_classstarttime') ?>

    <?= $form->field($model, 'student_attendance_classendtime') ?>

    <?= $form->field($model, 'student_attendance_lessonplan_id') ?>

    <?php // echo $form->field($model, 'student_attendance_student_id') ?>

    <?php // echo $form->field($model, 'student_attendance_present_absent') ?>

    <?php // echo $form->field($model, 'student_attendance_master_id') ?>

    <?php // echo $form->field($model, 'student_attendance_user_id') ?>

    <?php // echo $form->field($model, 'shst_course_id') ?>

    <?php // echo $form->field($model, 'shst_batch_id') ?>

    <?php // echo $form->field($model, 'shst_semester') ?>

    <?php // echo $form->field($model, 'shst_section_house_type') ?>

    <?php // echo $form->field($model, 'shst_section_house_id') ?>

    <?php // echo $form->field($model, 'shst_subject_id') ?>

    <?php // echo $form->field($model, 'shst_subject_type') ?>

    <?php // echo $form->field($model, 'shst_teacher_emp_info_id') ?>

    <?php // echo $form->field($model, 'shst_teacher_emp_master_id') ?>

    <?php // echo $form->field($model, 'shst_teacher_user_id') ?>

    <?php // echo $form->field($model, 'student_group') ?>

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
