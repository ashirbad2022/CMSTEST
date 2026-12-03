<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Report on Attendance Taken by Faculty');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Class Attendance Report'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

Modal::begin([
    'header' => 'Update Attendance Date',
    'id'=>'pModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-danger').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");
?>
 <?php 
  $action = ['view'];
    $form = ActiveForm::begin([
            'id' => 'floormanager-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-2">
     <?= $form->field($model, 'fm_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'fm_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,],
                'options'=>[
            'class'=>'form-control',
                     ],])->label('From Date') ?> 
     
    </div>
     <div class="col-sm-2">
     <?= $form->field($model, 'to_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'to_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,],
                'options'=>[
            'class'=>'form-control',
                     ],])->label('To Date') ?> 
     
    </div>
    <div class="col-sm-2"><br>
   <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Search By Date') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
     
    </div>
      <div class="col-sm-2"><br>
   <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
     
    </div>
    </div>
   
     <?php ActiveForm::end(); ?>

<style>
.truncate {
   max-width: 50px !important;
   overflow: hidden;
   white-space: nowrap;
   text-overflow: ellipsis;
}

.truncate:hover{
   overflow: visible;
   white-space: normal;
   width: auto;
}
</style>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', 'Class Attendance Entry Report') ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
    </div>
    <div class="col-xs-4 left-padding">
    <?php if(Yii::$app->user->can("/export-data/export-to-pdf")) { ?>
        <?= Html::a(Yii::t('academics', 'PDF'), ['/export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
    <?php } ?>
    </div>
    <div class="col-xs-4 left-padding">
    <?php if(Yii::$app->user->can("/export-data/export-excel")) { ?>
        <?= Html::a(Yii::t('academics', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
    <?php } ?>
    </div>
  </div>
</div>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
    <div class="student-attendance-index">
    <?php $visible = Yii::$app->user->can("/academics/studentattendance/create") ? true : false; ?>
    
        <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'student_attendance_id',
            
             ['label' => Yii::t('mentor', 'Date'),
          'attribute' => 'student_attendance_date',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->student_attendance_date));
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'student_attendance_date',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'student_attendance_date',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],
            [
			'header' => Yii::t('fees', 'Update Date'),
			'class' => 'yii\grid\ActionColumn',
			'template' => '{update-date}',
			'buttons'=>[
            'update-date' => function ($url, $model) {
                //return $model->rand_str;
                if($model->rand_str!='')
                {
                 return (Html::a('<span class="glyphicon glyphicon-calendar text-white"></span>', ['update-date', "code" => $model->rand_str], ['class' => 'btn-sm btn btn-danger', 'data-pjax' => '0']));
				       
                }
            },      
            
                          ]
                          ],
            'student_attendance_classstarttime',
            'student_attendance_classendtime',
            ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'shst_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(), 'course_id', 'course_name')
          ],
          ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'shst_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(), 'batch_id', 'batch_name','batchCourse.course_name')
          ],

          
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'shst_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => '',
          //'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
          ],
           ['label' => Yii::t('academics', 'Semester'),
          'attribute' => 'shst_semester',
          'value' => function ($model) { 
                    if ($model->shst_semester == '1'){return '1st';}
                    if ($model->shst_semester == '2'){return '2nd';}
                    if ($model->shst_semester == '3'){return '3rd';}
                    if ($model->shst_semester == '4'){return '4th';}
                    if ($model->shst_semester == '5'){return '5th';}
                    if ($model->shst_semester == '6'){return '6th';}
                    if ($model->shst_semester == '7'){return '7th';}
                    if ($model->shst_semester == '8'){return '8th';}

                },
          'filter' => ArrayHelper::map(app\modules\academics\models\SemesterDefined::find()->distinct('semester')->all(), 'semester', 'semester')
          ],

            ['label' => Yii::t('academics', 'Topic Covered'),
          'attribute' => 'student_attendance_lessonplan_id',
          'value' => 'topiccoveredBy.item_name',
          'contentOptions' => ['style'=>'max-width: 50px;','class' => 'truncate'],
          'filter'=>'',
             ],
            // 'student_attendance_student_id',
            // 'student_attendance_present_absent',
            // 'student_attendance_master_id',
            // 'student_attendance_user_id',
           
            
            //'shst_section_house_type',
             ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'shst_subject_id',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->all(), 'subject_id', 'subject_name')
          ],
              ['label' => Yii::t('academics', 'Subject Type'),
          'attribute' => 'shst_subject_type',
          'value' => function ($model) { 
                    if ($model->shst_subject_type == 'T'){return 'Theory';}
                    if ($model->shst_subject_type == 'L'){return 'Laboratory';}
                    if ($model->shst_subject_type == 'H'){return 'Honors';}
                    if ($model->shst_subject_type == 'V'){return 'Value Added';}
                    },
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->distinct('subject_type')->all(), 'subject_type', function ($model){ 
                    if ($model->subject_type == 'T'){return 'Theory';}
                    if ($model->subject_type == 'L'){return 'Laboratory';}
                    if ($model->subject_type == 'H'){return 'Honors';}
                    if ($model->subject_type == 'V'){return 'Value Added';}
                    })
          ],
           
            // 'shst_teacher_emp_info_id',
            // 'shst_teacher_emp_master_id',
            // 'shst_teacher_user_id',
              ['label' => Yii::t('academics', 'Group'),
          'attribute' => 'student_group',
          'value' => 'student_group',
          'filter' => ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacher::find()->distinct('student_group')->all(), 'student_group', 'student_group')
          ],
            // 'created_at',
            // 'created_by',
            // 'updated_at',
            // 'updated_by',
            // 'is_status',
           ['label' => Yii::t('academics', 'Faculty'),
          'attribute' => 'shst_teacher_user_id',
          
          'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
          ],

             ['label' => Yii::t('academics', 'Strength'),
            'format' => 'raw',
            'value' => function($model) {
                $totalCount = app\modules\academics\models\Attendanceentrybyfacultyreport::find()->where([ 'student_attendance_date' => $model->student_attendance_date])->andWhere([ 'student_attendance_classstarttime' => $model->student_attendance_classstarttime])->andWhere([ 'student_attendance_classendtime' => $model->student_attendance_classendtime])->andWhere([ 'shst_course_id' => $model->shst_course_id])->andWhere([ 'shst_batch_id' => $model->shst_batch_id])->andWhere([ 'shst_semester' => $model->shst_semester])->andWhere([ 'shst_section_house_type' => $model->shst_section_house_type])->andWhere([ 'shst_section_house_id' => $model->shst_section_house_id])->andWhere([ 'student_attendance_lessonplan_id' => $model->student_attendance_lessonplan_id])->andWhere([ 'shst_subject_id' => $model->shst_subject_id])->andWhere([ 'shst_subject_type' => $model->shst_subject_type])->andWhere([ 'student_group' => $model->student_group])->andWhere(['rand_str' => $model->rand_str])->all();
                return count($totalCount);
                },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],

            ['label' => Yii::t('academics', 'Present'),
            'format' => 'raw',
            'value' => function($model) {
                $presentCount = app\modules\academics\models\Attendanceentrybyfacultyreport::find()->where([ 'student_attendance_date' => $model->student_attendance_date])->andWhere([ 'student_attendance_classstarttime' => $model->student_attendance_classstarttime])->andWhere([ 'student_attendance_classendtime' => $model->student_attendance_classendtime])->andWhere([ 'shst_course_id' => $model->shst_course_id])->andWhere([ 'shst_batch_id' => $model->shst_batch_id])->andWhere([ 'shst_semester' => $model->shst_semester])->andWhere([ 'shst_section_house_type' => $model->shst_section_house_type])->andWhere([ 'shst_section_house_id' => $model->shst_section_house_id])->andWhere([ 'student_attendance_lessonplan_id' => $model->student_attendance_lessonplan_id])->andWhere([ 'shst_subject_id' => $model->shst_subject_id])->andWhere([ 'shst_subject_type' => $model->shst_subject_type])->andWhere([ 'student_group' => $model->student_group])->andWhere([ 'student_attendance_present_absent' => '0'])->andWhere(['rand_str' => $model->rand_str])->all();
                return count($presentCount);
                },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],

           ['label' => Yii::t('academics', 'Absent'),
            'format' => 'raw',
            'value' => function($model) {
                $absentCount = app\modules\academics\models\Attendanceentrybyfacultyreport::find()->where([ 'student_attendance_date' => $model->student_attendance_date])->andWhere([ 'student_attendance_classstarttime' => $model->student_attendance_classstarttime])->andWhere([ 'student_attendance_classendtime' => $model->student_attendance_classendtime])->andWhere([ 'shst_course_id' => $model->shst_course_id])->andWhere([ 'shst_batch_id' => $model->shst_batch_id])->andWhere([ 'shst_semester' => $model->shst_semester])->andWhere([ 'shst_section_house_type' => $model->shst_section_house_type])->andWhere([ 'shst_section_house_id' => $model->shst_section_house_id])->andWhere([ 'student_attendance_lessonplan_id' => $model->student_attendance_lessonplan_id])->andWhere([ 'shst_subject_id' => $model->shst_subject_id])->andWhere([ 'shst_subject_type' => $model->shst_subject_type])->andWhere([ 'student_group' => $model->student_group])->andWhere([ 'student_attendance_present_absent' => '1'])->andWhere(['rand_str' => $model->rand_str])->all();
                return count($absentCount);
                },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],
          
           ['label' => Yii::t('academics', 'Time of Entry'),
            'format' => 'raw',
            'value' => function($model) {
                return date("d-m-Y h:i:s A", strtotime(app\modules\academics\models\Attendanceentrybyfacultyreport::find()->where([ 'student_attendance_date' => $model->student_attendance_date])->andWhere([ 'student_attendance_classstarttime' => $model->student_attendance_classstarttime])->andWhere([ 'student_attendance_classendtime' => $model->student_attendance_classendtime])->andWhere([ 'shst_course_id' => $model->shst_course_id])->andWhere([ 'shst_batch_id' => $model->shst_batch_id])->andWhere([ 'shst_semester' => $model->shst_semester])->andWhere([ 'shst_section_house_type' => $model->shst_section_house_type])->andWhere([ 'shst_section_house_id' => $model->shst_section_house_id])->andWhere([ 'student_attendance_lessonplan_id' => $model->student_attendance_lessonplan_id])->andWhere([ 'shst_subject_id' => $model->shst_subject_id])->andWhere([ 'shst_subject_type' => $model->shst_subject_type])->andWhere([ 'student_group' => $model->student_group])->andWhere([ 'IS NOT','created_at',NULL])->min('created_at')));
                 
                },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],
            //[
            //'class' => '\pheme\grid\ToggleColumn',
            //'contentOptions' => ['class' => 'text-center'],
            //'attribute'=>'is_status',
            //'enableAjax' => false,
            //'filter'=>['0'=>'Active', '1'=>'Inactive']
            //],
            ['class' => 'yii\grid\ActionColumn','template'=>'',
'buttons' => [],
            ],
        ],
        ]); ?>
  
       </div>
     </div>
   </div>
</div>
