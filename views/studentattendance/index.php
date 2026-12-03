<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\academics\models\StudentAttendanceSummarySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Student Attendance Summary');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Student Attendance'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<style>
.truncate {
   max-width: 200px !important;
   overflow: hidden;
   white-space: nowrap;
   text-overflow: ellipsis;
}
.truncate:hover {
   overflow: visible;
   white-space: normal;
   width: auto;
}
</style>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss">
    <h3 class="box-title"><i class="fa fa-th-list"></i> <?= Html::encode($this->title) ?></h3>
  </div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-6 left-padding">
      <?php if (Yii::$app->user->can("/academics/studentattendance/create")): ?>
        <?= Html::a(Yii::t('academics', 'Take Attendance'), ['create'], ['class' => 'btn btn-block btn-success']) ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= Yii::$app->session->getFlash('msg') ?>

<div class="col-xs-12" style="padding-top: 10px;">
  <div class="box">
    <div class="box-body table-responsive">
      <div class="student-attendance-summary-index">

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'summary' => '',
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'label' => Yii::t('mentor', 'Date'),
                    'attribute' => 'student_attendance_date',
                    'value' => function ($model) {
                        return date("d-m-Y", strtotime($model->student_attendance_date));
                    },
                    'filter' => \yii\jui\DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'student_attendance_date',
                        'clientOptions' => [
                            'dateFormat' => 'dd-mm-yy',
                            'changeMonth' => true,
                            'changeYear' => true,
                            'yearRange' => '1900:' . (date('Y') + 1),
                        ],
                        'options' => [
                            'class' => 'form-control',
                            'autocomplete' => 'off',
                        ],
                    ]),
                ],

                'student_attendance_classstarttime',
                'student_attendance_classendtime',

                [
                    'label' => Yii::t('academics', 'Course'),
                    'attribute' => 'shst_course_id',
                    'value' => 'courseBy.course_name',
                    'filter' => ArrayHelper::map(\app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(), 'course_id', 'course_name'),
                ],

                [
                    'label' => Yii::t('academics', 'Batch'),
                    'attribute' => 'shst_batch_id',
                    'value' => 'batchBy.batch_name',
                    'filter' => ArrayHelper::map(\app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(), 'batch_id', 'batch_name', 'batchCourse.course_name'),
                ],

                [
                    'label' => Yii::t('academics', 'Section/House'),
                    'attribute' => 'shst_section_house_id',
                    'value' => function ($model) {
                        if ($model->shst_section_house_type == 'S') {
                            return $model->sectionhouseBy->section_name ?? '-';
                        }
                        return $model->sectionhouseBy->section_name ?? '-';
                    },
                    'filter' => ArrayHelper::map(\app\modules\academics\models\SectionHouseSubjectTeacher::find()->all(), function ($m) {
                        return $m->shst_section_house_id;
                    }, function ($m) {
                        return $m->shst_section_house_type == 'S' ? ($m->onlyifsectionBy->section_name ?? '-') : ($m->onlyifhouseBy->section_name ?? '-');
                    }, function ($m) {
                        return $m->shst_section_house_type == 'S' ? 'Section' : 'House';
                    }),
                ],

                [
                    'label' => Yii::t('academics', 'Semester'),
                    'attribute' => 'shst_semester',
                    'value' => function ($model) {
                        $map = [
                            '1' => '1st',
                            '2' => '2nd',
                            '3' => '3rd',
                            '4' => '4th',
                            '5' => '5th',
                            '6' => '6th',
                            '7' => '7th',
                            '8' => '8th',
                        ];
                        return $map[$model->shst_semester] ?? $model->shst_semester;
                    },
                    'filter' => ArrayHelper::map(\app\modules\academics\models\SemesterDefined::find()->distinct('semester')->all(), 'semester', 'semester'),
                ],

                [
                    'label' => Yii::t('academics', 'Topic Covered'),
                    'attribute' => 'student_attendance_lessonplan_id',
                    'value' => 'topiccoveredBy.item_name',
                    'contentOptions' => ['class' => 'truncate'],
                    'filter' => '',
                ],

                [
                    'label' => Yii::t('academics', 'Subject'),
                    'attribute' => 'shst_subject_id',
                    'value' => 'subjectBy.subject_name',
                    'filter' => ArrayHelper::map(\app\modules\course\models\Subjects::find()->all(), 'subject_id', 'subject_name'),
                ],

                [
                    'label' => Yii::t('academics', 'Subject Type'),
                    'attribute' => 'shst_subject_type',
                    'value' => function ($model) {
                        $map = [
                            'T' => 'Theory',
                            'L' => 'Laboratory',
                            'H' => 'Honors',
                            'V' => 'Value Added',
                        ];
                        return $map[$model->shst_subject_type] ?? $model->shst_subject_type;
                    },
                    'filter' => [
                        'T' => 'Theory',
                        'L' => 'Laboratory',
                        'H' => 'Honors',
                        'V' => 'Value Added',
                    ],
                ],

                [
                    'label' => Yii::t('academics', 'Group'),
                    'attribute' => 'student_group',
                    'value' => 'student_group',
                    'filter' => ArrayHelper::map(\app\modules\academics\models\SectionHouseSubjectTeacher::find()->distinct('student_group')->all(), 'student_group', 'student_group'),
                ],

               ['label' => Yii::t('academics', 'Strength'),
            'format' => 'raw',
            'value' => function($model) {
                $totalCount = app\modules\academics\models\studentattendance::find()->where([ 'student_attendance_date' => $model->student_attendance_date])->andWhere([ 'student_attendance_classstarttime' => $model->student_attendance_classstarttime])->andWhere([ 'student_attendance_classendtime' => $model->student_attendance_classendtime])->andWhere([ 'shst_course_id' => $model->shst_course_id])->andWhere([ 'shst_batch_id' => $model->shst_batch_id])->andWhere([ 'shst_semester' => $model->shst_semester])->andWhere([ 'shst_section_house_type' => $model->shst_section_house_type])->andWhere([ 'shst_section_house_id' => $model->shst_section_house_id])->andWhere([ 'student_attendance_lessonplan_id' => $model->student_attendance_lessonplan_id])->andWhere([ 'shst_subject_id' => $model->shst_subject_id])->andWhere([ 'shst_subject_type' => $model->shst_subject_type])->andWhere([ 'student_group' => $model->student_group])->andWhere(['rand_str' => $model->rand_str])->all();
                return count($totalCount);
                },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],

            ['label' => Yii::t('academics', 'Present'),
            'format' => 'raw',
            'value' => function($model) {
                $presentCount = app\modules\academics\models\studentattendance::find()->where([ 'student_attendance_date' => $model->student_attendance_date])->andWhere([ 'student_attendance_classstarttime' => $model->student_attendance_classstarttime])->andWhere([ 'student_attendance_classendtime' => $model->student_attendance_classendtime])->andWhere([ 'shst_course_id' => $model->shst_course_id])->andWhere([ 'shst_batch_id' => $model->shst_batch_id])->andWhere([ 'shst_semester' => $model->shst_semester])->andWhere([ 'shst_section_house_type' => $model->shst_section_house_type])->andWhere([ 'shst_section_house_id' => $model->shst_section_house_id])->andWhere([ 'student_attendance_lessonplan_id' => $model->student_attendance_lessonplan_id])->andWhere([ 'shst_subject_id' => $model->shst_subject_id])->andWhere([ 'shst_subject_type' => $model->shst_subject_type])->andWhere([ 'student_group' => $model->student_group])->andWhere([ 'student_attendance_present_absent' => '0'])->andWhere(['rand_str' => $model->rand_str])->all();
                return count($presentCount);
                },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],

           ['label' => Yii::t('academics', 'Absent'),
            'format' => 'raw',
            'value' => function($model) {
                $absentCount = app\modules\academics\models\studentattendance::find()->where([ 'student_attendance_date' => $model->student_attendance_date])->andWhere([ 'student_attendance_classstarttime' => $model->student_attendance_classstarttime])->andWhere([ 'student_attendance_classendtime' => $model->student_attendance_classendtime])->andWhere([ 'shst_course_id' => $model->shst_course_id])->andWhere([ 'shst_batch_id' => $model->shst_batch_id])->andWhere([ 'shst_semester' => $model->shst_semester])->andWhere([ 'shst_section_house_type' => $model->shst_section_house_type])->andWhere([ 'shst_section_house_id' => $model->shst_section_house_id])->andWhere([ 'student_attendance_lessonplan_id' => $model->student_attendance_lessonplan_id])->andWhere([ 'shst_subject_id' => $model->shst_subject_id])->andWhere([ 'shst_subject_type' => $model->shst_subject_type])->andWhere([ 'student_group' => $model->student_group])->andWhere([ 'student_attendance_present_absent' => '1'])->andWhere(['rand_str' => $model->rand_str])->all();
                return count($absentCount);
                },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            if (!empty($model->rand_str)) {
                                $url .= (strpos($url, '?') === false ? '?' : '&') . 'd=' . urlencode($model->rand_str);
                                return Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, ['title' => 'View/Edit']);
                            }
                            return '';
                        },
                    ],
                ],

            ],
        ]); ?>

      </div>
    </div>
  </div>
</div>
