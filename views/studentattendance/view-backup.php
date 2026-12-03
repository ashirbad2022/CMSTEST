<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\StudentAttendance */

$this->title = $model->student_attendance_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Student Attendance'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="student-attendance-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('academics', 'Update'), ['update', 'id' => $model->student_attendance_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('academics', 'Delete'), ['delete', 'id' => $model->student_attendance_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('academics', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'student_attendance_id',
            'student_attendance_date',
            'student_attendance_classstarttime',
            'student_attendance_classendtime',
            'student_attendance_lessonplan_id',
            'student_attendance_student_id',
            'student_attendance_present_absent',
            'student_attendance_master_id',
            'student_attendance_user_id',
            'shst_course_id',
            'shst_batch_id',
            'shst_semester',
            'shst_section_house_type',
            'shst_section_house_id',
            'shst_subject_id',
            'shst_subject_type',
            'shst_teacher_emp_info_id',
            'shst_teacher_emp_master_id',
            'shst_teacher_user_id',
            'student_group',
            'created_at',
            'created_by',
            'updated_at',
            'updated_by',
            'is_status',
        ],
    ]) ?>

</div>
