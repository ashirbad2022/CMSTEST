<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
//use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\BatchesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


$xs = app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_course_id' => $_GET['c']])->andWhere(['shst_batch_id' => $_GET['b']])->andWhere(['shst_semester' => $_GET['sm']])->andWhere(['shst_section_house_type' => $_GET['sh']])->andWhere(['shst_section_house_id' => $_GET['s']])->andWhere(['shst_subject_id' => $_GET['su']])->andWhere(['student_group' => $_GET['sg']])->andWhere(['teacher_type' => 'M'])->andWhere(['shst_teacher_id' => \Yii::$app->user->identity->id])->all();
if (isset($xs)){
if (count($xs)>0){
$course_name=app\modules\course\models\Courses::find()->select('course_name')->andWhere(['course_id' => $_GET['c']])->one();
$semester="";
if ($_GET['sm']=='1'){$semester="1<sup>st</sup> Sem";}
if ($_GET['sm']=='2'){$semester="2<sup>nd</sup> Sem";}
if ($_GET['sm']=='3'){$semester="3<sup>rd</sup> Sem";}
if ($_GET['sm']=='4'){$semester="4<sup>th</sup> Sem";}
if ($_GET['sm']=='5'){$semester="5<sup>th</sup> Sem";}
if ($_GET['sm']=='6'){$semester="6<sup>th</sup> Sem";}
if ($_GET['sm']=='7'){$semester="7<sup>th</sup> Sem";}
if ($_GET['sm']=='8'){$semester="8<sup>th</sup> Sem";}

if ($_GET['sh']=='S'){$seho_name=app\modules\course\models\SectionDefined::find()->andWhere(['sid' => $_GET['s']])->one();}
if ($_GET['sh']=='H'){$seho_name=app\modules\academics\models\HouseDefined::find()->andWhere(['id' => $_GET['s']])->one();}

$subject_name=app\modules\course\models\Subjects::find()->andWhere(['subject_id' => $_GET['su']])->one();
if ($_GET['sg']=='ALL'){$whichstudent="";}
if ($_GET['sg']=='GR1'){$whichstudent="/Group-1";}
if ($_GET['sg']=='GR2'){$whichstudent="/Group-2";}
if ($_GET['sg']=='SPL'){$whichstudent="/Value Added";}
if ($_GET['sg']=='HON'){$whichstudent="/Honors Students";}

//$this->title = Yii::t('academics', 'Student Attendance');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Student Attendance'), 'url' => ['studentattendance/index']];
$this->params['breadcrumbs'][] = $this->title.' Date: '.Yii::$app->formatter->asDate($_GET['d'], 'dd-MM-yyyy').' Time: '.$_GET['st'].' - '.$_GET['st'];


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
                'enableReplaceState' =>false,
            ]
        );
    ?>
        <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            ['label' => Yii::t('academics', 'Student'),
          'attribute' => 'student_attendance_student_id',
          'value' => function ($model) {                      
        return $model->studentBy->stu_first_name.' '.$model->studentBy->stu_middle_name.' '.$model->studentBy->stu_last_name;
    },
    'filter'=>'',
            ],
            

            //'student_attendance_id',
            
            
            [
                'class' => '\pheme\grid\ToggleColumn',
                'contentOptions' => ['class' => 'text-center'],
                'attribute'=>'student_attendance_present_absent',
                'enableAjax' => false,
                'filter'=>['1'=>'Absent', '0'=>'Present']
            ],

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
     <strong>Oops! </strong> You are trying to take attenadnce of a class to which you are not a teacher of any subject.</div>';
}
}
else
{
   echo '<div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> You are trying to take attenadnce of a class to which you are not a teacher of any subject.</div>';
}
?>
