<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\BatchesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


$this->title = Yii::t('academics', 'Student Attendance');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Student Attendance'), 'url' => ['studentattendance/index']];

$verify = app\modules\academics\models\StudentAttendance::find()->andWhere(['rand_str' => $_GET['d']])->one();

if(isset($verify))
{
    $xs = app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_course_id' => $verify->shst_course_id])->andWhere(['shst_batch_id' => $verify->shst_batch_id])->andWhere(['shst_semester' => $verify->shst_semester])->andWhere(['shst_section_house_type' => $verify->shst_section_house_type])->andWhere(['shst_section_house_id' => $verify->shst_section_house_id])->andWhere(['shst_subject_id' => $verify->shst_subject_id])->andWhere(['student_group' => $verify->student_group])->andWhere(['teacher_type' => 'M'])->andWhere(['shst_teacher_id' => \Yii::$app->user->identity->id])->all();
    
    if (isset($xs)){
if (count($xs)>0){
    $course_name=app\modules\course\models\Courses::find()->select('course_name')->andWhere(['course_id' => $verify->shst_course_id])->one();
$semester="";
if ($verify->shst_semester=='1'){$semester="1<sup>st</sup> Sem";}
else if ($verify->shst_semester=='2'){$semester="2<sup>nd</sup> Sem";}
else if ($verify->shst_semester=='3'){$semester="3<sup>rd</sup> Sem";}
else {$semester=$verify->shst_semester."<sup>th</sup> Sem";}
if ($verify->shst_section_house_type=='S'){$seho_name=app\modules\course\models\SectionDefined::find()->andWhere(['sid' => $verify->shst_section_house_id])->one();}
if ($verify->shst_section_house_type=='H'){$seho_name=app\modules\academics\models\HouseDefined::find()->andWhere(['id' => $verify->shst_section_house_id])->one();}
$subject_name=app\modules\course\models\Subjects::find()->andWhere(['subject_id' => $verify->shst_subject_id])->one();
if ($verify->student_group=='ALL'){$whichstudent="";}
if ($verify->student_group=='GR1'){$whichstudent="/Group-1";}
if ($verify->student_group=='GR2'){$whichstudent="/Group-2";}
if ($verify->student_group=='SPL'){$whichstudent="/Value Added";}
if ($verify->student_group=='HON'){$whichstudent="/Honors Students";}
if ($verify->student_group=='MIN'){$whichstudent="/Minor Students";}


$this->params['breadcrumbs'][] = $this->title.' Date: '.Yii::$app->formatter->asDate($verify->student_attendance_date, 'dd-MM-yyyy').' Time: '.$verify->student_attendance_classstarttime.' - '.$verify->student_attendance_classendtime;
?>
<div class="col-xs-12">
    <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $course_name->course_name.'/'.$semester.'/'.$seho_name->section_name.'/'.$subject_name->subject_name.''.$whichstudent) ?></h3></div>
    <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
        <div class="col-xs-4 left-padding">
            <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
        </div>
        <div class="col-xs-4 left-padding">
            <?= Html::a(Yii::t('academics', 'PDF'), ['/export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
        </div>
        <div class="col-xs-4 left-padding">
            <?= Html::a(Yii::t('academics', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
        </div>
    </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
        <div class="box-body table-responsive">
            <div class="student-attendance-index">
   <?php
        \yii\widgets\Pjax::begin(
            [
                'id' => 'student_attendance_id',
                'enablePushState'=>false,
                'enableReplaceState' =>true,
            ]
        );
    ?>
        <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'pjaxSettings'=>[
'refreshGrid' => true,
'neverTimeout'=>true,
],
        'summary'=>'',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

             ['label' => Yii::t('academics', 'Attendance Serial No.'),
          'attribute' => 'student_attendance_student_id',
          'value' => function ($model) {                      
        return $model->studentserialBy->att_serial;
    },
    'filter'=>'',
            ],

             ['label' => Yii::t('academics', 'Regd. No'),
          'attribute' => 'student_attendance_student_id',
          'value' => function ($model) {                      
        return $model->studentBy->stu_unique_id;
    },
    'filter'=>'',
            ],

            ['label' => Yii::t('academics', 'Student'),
          'attribute' => 'student_attendance_student_id',
          'value' => function ($model) {                      
        return $model->studentBy->stu_first_name.' '.$model->studentBy->stu_middle_name.' '.$model->studentBy->stu_last_name;
    },
    'filter'=>'',
            ],
            

            //'student_attendance_id',
            
            
           // [
             //   'class' => '\pheme\grid\ToggleColumn',
               // 'contentOptions' => ['class' => 'text-center'],
            //    'attribute'=>'student_attendance_present_absent',
              //  'enableAjax' => false,
            //    'filter'=>['1'=>'Absent', '0'=>'Present']
            //],
            
            [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'student_attendance_present_absent',
    'format' => 'raw',
    'readonly'=>function($model){
            $stop_date = new DateTime($model->created_at);
            $stop_date->modify('+1 day');
            $stop_date=strtotime($stop_date->format('Y-m-d H:i:s'));
            $current = strtotime(date("Y-m-d H:i:s"));
            return $current<=$stop_date ? false:true; },
    'value' => function ($model)
    {
            
        if($model->student_attendance_present_absent=='0')
        {
            return '<i class="fa fa-check-square" style="font-size:24px; color:green;"></i>';
        }
        else
        {
            return '<i class="fa fa-square" style="font-size:24px; color:red;"></i>';
        }
    },
    'filter'=>['1'=>'Absent', '0'=>'Present'],
    'editableOptions'=>[
        'header'=>'Attendance',
        'formOptions' => ['action' => ['attendanceupdate']],
        'asPopover' => false,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => [0 => 'Present', 1 => 'Absent'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
        'displayValueConfig'=> [
        '0' => '<i class="fa fa-check-square" style="font-size:24px; color:green;"></i>',
        '1' => '<i class="fa fa-square" style="font-size:24px; color:red;"></i>',
        
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'20%',
   
],

             
      //       [
    //'class' => 'kartik\grid\FormulaColumn', 
    //'header' => '%ge Attendance', 
    //'vAlign' => 'middle',
    //'value' => function ($model, $key, $index, $widget) { 
      //  $totalclassesheldbyallx = app\modules\academics\models\StudentAttendance::find()->select('shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,student_group,student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime')->distinct()->andWhere(['shst_course_id' => $verify->shst_course_id])->andWhere(['shst_batch_id' => $verify->shst_batch_id])->andWhere(['shst_semester' => $verify->shst_semester])->andWhere(['shst_section_house_type' => $verify->shst_section_house_type])->andWhere(['shst_section_house_id' => $verify->shst_section_house_id])->andWhere(['shst_subject_id' => $verify->shst_subject_id])->andWhere(['student_group' => $verify->student_group])->all();
        

        //$totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $verify->shst_course_id])->andWhere(['shst_batch_id' => $verify->shst_batch_id])->andWhere(['shst_semester' => $verify->shst_semester])->andWhere(['shst_section_house_type' => $verify->shst_section_house_type])->andWhere(['shst_section_house_id' => $verify->shst_section_house_id])->andWhere(['shst_subject_id' => $verify->shst_subject_id])->andWhere(['student_group' => $verify->student_group])->andWhere(['student_attendance_student_id' => $model->student_attendance_student_id])->andWhere(['student_attendance_present_absent' => 0])->all();
        
        //return round((count($totalclassesattendedbystudentx)/count($totalclassesheldbyallx)*100),2);
   // },
   // 'headerOptions' => ['class' => 'kartik-sheet-style'],
   // 'hAlign' => 'right', 
   // 'width' => '7%',
   // 'format' => ['decimal', 2],
    //'mergeHeader' => true,
    //'pageSummary' => true,
    //'footer' => true
//],

            // ['label' => Yii::t('academics', '%ge Attendance'),
          
        //  'value' => function ($model) {
        //$totalclassesheldbyallx = app\modules\academics\models\StudentAttendance::find()->select('shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,student_group,student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime')->distinct()->andWhere(['shst_course_id' => $_GET['c']])->andWhere(['shst_batch_id' => $_GET['b']])->andWhere(['shst_semester' => $_GET['sm']])->andWhere(['shst_section_house_type' => $_GET['sh']])->andWhere(['shst_section_house_id' => $_GET['s']])->andWhere(['shst_subject_id' => $_GET['su']])->andWhere(['student_group' => $_GET['sg']])->all();
        

        //$totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $_GET['c']])->andWhere(['shst_batch_id' => $_GET['b']])->andWhere(['shst_semester' => $_GET['sm']])->andWhere(['shst_section_house_type' => $_GET['sh']])->andWhere(['shst_section_house_id' => $_GET['s']])->andWhere(['shst_subject_id' => $_GET['su']])->andWhere(['student_group' => $_GET['sg']])->andWhere(['student_attendance_student_id' => $model->student_attendance_student_id])->andWhere(['student_attendance_present_absent' => 0])->all();
        
        //return round((count($totalclassesattendedbystudentx)/count($totalclassesheldbyallx)*100),2).'%';
    //},
    //'filter'=>'',
      //      ],

            // ['label' => Yii::t('academics', 'Total Classes Attended by Student'),
          
         // 'value' => function ($model) {                      
       // $totalclassesattendedbystudent = //app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $verify->shst_course_id])->andWhere(['shst_batch_id' => $verify->shst_batch_id])->andWhere(['shst_semester' => $verify->shst_semester])->andWhere(['shst_section_house_type' => $verify->shst_section_house_type])->andWhere(['shst_section_house_id' => $verify->shst_section_house_id])->andWhere(['shst_subject_id' => $verify->shst_subject_id])->andWhere(['student_group' => $verify->student_group])->andWhere(['student_attendance_student_id' => $model->student_attendance_student_id])->andWhere(['student_attendance_present_absent' => 0])->all();
       // return count($totalclassesattendedbystudent);
    //},
    //'filter'=>'',
       //     ],

       //      ['label' => Yii::t('academics', 'Total Classes Held By all Faculties'),
          
       //   'value' => function ($model) {                      
        //$totalclassesheldbyall = app\modules\academics\models\StudentAttendance::find()->select('shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,student_group,student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime')->distinct()->andWhere(['shst_course_id' => $verify->shst_course_id])->andWhere(['shst_batch_id' => $verify->shst_batch_id])->andWhere(['shst_semester' => $verify->shst_semester])->andWhere(['shst_section_house_type' => $verify->shst_section_house_type])->andWhere(['shst_section_house_id' => $verify->shst_section_house_id])->andWhere(['shst_subject_id' => $verify->shst_subject_id])->andWhere(['student_group' => $verify->student_group])->all();
       // return count($totalclassesheldbyall);
   // },
   // 'filter'=>'',
      //      ],
//
      //      ['label' => Yii::t('academics', 'Total Classes Held By You'),
          
        //  'value' => function ($model) {                      
      //  $totalclassesheldbyyou = app\modules\academics\models\StudentAttendance::find()->select('shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,student_group,student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime')->distinct()->andWhere(['shst_course_id' => $verify->shst_course_id])->andWhere(['shst_batch_id' => $verify->shst_batch_id])->andWhere(['shst_semester' => $verify->shst_semester])->andWhere(['shst_section_house_type' => $verify->shst_section_house_type])->andWhere(['shst_section_house_id' => $verify->shst_section_house_id])->andWhere(['shst_subject_id' => $verify->shst_subject_id])->andWhere(['student_group' => $verify->student_group])->andWhere(['shst_teacher_user_id' => \Yii::$app->user->identity->id])->all();
       // return count($totalclassesheldbyyou);
    //},
   // 'filter'=>'',
     //       ],
//
           


           



            ['class' => 'app\components\CustomActionColumn','template'=>''],
        ],
        ]); ?>
    <?php \yii\widgets\Pjax::end(); ?>
    </div>
      </div>
    </div>
</div>
<?php
}
else
{
   echo '<div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> This view encountered some error. The error was logged in our system and we are trying to resolve it soon.</div>';
}
}         
    ###
}
else
{
    echo '<div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> This view encountered some error. The error was logged in our system and we are trying to resolve it soon.</div>';
}

?>
