<?php
use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\TabularForm;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\ExaminationDefined;
use app\modules\academics\models\StudentMarks;

$examid = $_GET['id'];
if ($examid!='')
{
 
 $queryismarkedntered = StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$examid])->all();

/////////////

if (count($queryismarkedntered)==0)
{
 $queryshst = Examination::find()->andWhere(['subjectexam_id'=>$examid])->one();
 if ($queryshst->subjectexam_shst_id!='' AND $queryshst->subjectexam_exam_id!='')
{
$queryshstfinal = SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>$queryshst->subjectexam_shst_id])->one();
//echo  $queryshstfinal->shst_course_id;
//echo  $queryshstfinal->shst_batch_id;
if ($queryshstfinal->shst_subject_id!='')
{

$subjectrow = \app\modules\course\models\Subjects::find()->where(['subject_id' => $queryshstfinal->shst_subject_id, 'is_status' => 0])->one();

if($subjectrow->subject_type=='T')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
}
//
if($subjectrow->subject_type=='V')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'vcourse1'=>$queryshstfinal->shst_subject_id,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'vcourse1'=>$queryshstfinal->shst_subject_id,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
}

//
if($subjectrow->subject_type=='H')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'honors'=>'Y','is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'honors'=>'Y','is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
}

//
if($subjectrow->subject_type=='L')
{
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='GR1')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'grop'=>1,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='GR2')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'grop'=>2,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='ALL')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='GR1')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'grop'=>1,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='GR2')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'grop'=>2,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='ALL')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['<>','att_serial', '0'])->orderBy(['att_serial' => SORT_ASC]);
}
}

}

//echo  $queryshstfinal->shst_semester;
//echo  $queryshstfinal->shst_section_house_type;
//echo  $queryshstfinal->shst_section_house_id;
//echo  $queryshstfinal->shst_subject_id;
//echo  $queryshstfinal->shst_teacher_id;
//echo  $queryshstfinal->student_group;
//echo  $queryshst->subjectexam_exam_id;
$queryexamfinal = ExaminationDefined::find()->andWhere(['exam_id'=>$queryshst->subjectexam_exam_id])->one();
}
}
////////////////////////////////////////////
else if (count($queryismarkedntered)<>0)
{
 $queryshst = Examination::find()->andWhere(['subjectexam_id'=>$examid])->one();
 if ($queryshst->subjectexam_shst_id!='' AND $queryshst->subjectexam_exam_id!='')
{
$queryshstfinal = SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>$queryshst->subjectexam_shst_id])->one();
//echo  $queryshstfinal->shst_course_id;
//echo  $queryshstfinal->shst_batch_id;
if ($queryshstfinal->shst_subject_id!='')
{

$subjectrow = \app\modules\course\models\Subjects::find()->where(['subject_id' => $queryshstfinal->shst_subject_id, 'is_status' => 0])->one();




    $query = StudentMarks::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,stu_master.att_serial,student_marks_id,student_marks_student_master_id, intqonea, intqoneb, intqonec, intqoned, intqonee, intqonef, intqtwoa, intqtwob, intqthreea, intqthreeb, intqfoura, intqfourb, surpriseqone, surpriseqtwo, surpriseqthree, surpriseqfour, surpriseqfive, quizqone, quizqtwo, quizqthree, quizqfour, quizqfive, quizqsix, quizqseven, quizqeight, quizqnine, quizqten, labperformance, labrecord, seminarmaterial, seminarpresentation, seminarqueans, entreprenurshipmaterial, entreprenurshippresentation, entreprenurshipqueans','student_marks_present_absent'])->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_subjectexam_id'=>$examid,'student_marks.is_status' => 0])->andWhere(['<>','stu_master.att_serial', '0'])->orderBy(['stu_master.att_serial' => SORT_ASC]);


}

//echo  $queryshstfinal->shst_semester;
//echo  $queryshstfinal->shst_section_house_type;
//echo  $queryshstfinal->shst_section_house_id;
//echo  $queryshstfinal->shst_subject_id;
//echo  $queryshstfinal->shst_teacher_id;
//echo  $queryshstfinal->student_group;
//echo  $queryshst->subjectexam_exam_id;
$queryexamfinal = ExaminationDefined::find()->andWhere(['exam_id'=>$queryshst->subjectexam_exam_id])->one();
}
}
}


$batchinfo = \app\modules\course\models\Batches::find()->andWhere(['batch_id'=>$queryshstfinal->shst_batch_id])->one();
if ($queryshstfinal->shst_section_house_type=='S'){
$sectioninfo = \app\modules\course\models\SectionDefined::find()->andWhere(['sid'=>$queryshstfinal->shst_section_house_id])->one();
}
if ($queryshstfinal->shst_section_house_type=='H'){
$sectioninfo = \app\modules\academics\models\HouseDefined::find()->andWhere(['id'=>$queryshstfinal->shst_section_house_id])->one();
}

$this->title = Yii::t('mentor', 'Examination and Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Examination and Marks'), 'url' => ['index']];

?>

<div class="col-xs-12">
    <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $batchinfo->batch_name.'/'.$sectioninfo->section_name.'/'.$subjectrow->subject_name.'/<font color="blue">'.$queryexamfinal->exam_name.' (FM: '.$queryexamfinal->exam_fullmark.')</font>') ?></h4></div>
    <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
        <div class="col-xs-4 left-padding">
            <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
        </div>
        <div class="col-xs-4 left-padding">
           
        </div>
        <div class="col-xs-4 left-padding">
            
        </div>
    </div>
</div>
<br><br>

<?php

//add your conditions
//$query->andWhere($condition1);
$dataProvider = new \yii\data\ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pagesize' => 100
    ]
]);

if(count($queryismarkedntered)<>0)
{
    //echo "&nbsp;&nbsp;&nbsp;&nbsp;<i class=\"fa fa-info-circle\" style=\"color:red\"></i>&nbsp;&nbsp;<font color=\"red\">Any change in Marks will be saved automatically. </font><br>&nbsp;&nbsp;&nbsp;&nbsp;<i class=\"fa fa-info-circle\" style=\"color:red\"></i>&nbsp;&nbsp;<font color=\"red\">Enter only round figures.</font>";
//$queryshst = Examination::find()->andWhere(['subjectexam_id'=>$examid])->one();
//$queryexamfinal = ExaminationDefined::find()->andWhere(['exam_id'=>$queryshst->subjectexam_exam_id])->one();
//echo $examid;

if ($queryexamfinal->exam_alias=='IN')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarks'],
            'enableAjaxValidation' => false,
                ]);;
echo $form->field($model, 'which_exam')->hiddenInput(['value'=> $examid])->label(false);
echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,

    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        
        //'student_marks_id'=>['label'=>'ID', 'type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        //'student_marks_student_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'intqonea'=>['label'=>'Q1.a','type'=>TabularForm::INPUT_TEXT],
        'intqoneb'=>['label'=>'Q1.b','type'=>TabularForm::INPUT_TEXT],
        'intqonec'=>['label'=>'Q1.c','type'=>TabularForm::INPUT_TEXT],
        'intqoned'=>['label'=>'Q1.d','type'=>TabularForm::INPUT_TEXT],
        'intqonee'=>['label'=>'Q1.e','type'=>TabularForm::INPUT_TEXT],
        'intqonef'=>['label'=>'Q1.f','type'=>TabularForm::INPUT_TEXT],
        'intqtwoa'=>['label'=>'Q2.a','type'=>TabularForm::INPUT_TEXT],
        'intqtwob'=>['label'=>'Q2.b','type'=>TabularForm::INPUT_TEXT],
        'intqthreea'=>['label'=>'Q3.a','type'=>TabularForm::INPUT_TEXT],
        'intqthreeb'=>['label'=>'Q3.b','type'=>TabularForm::INPUT_TEXT],
        'intqfoura'=>['label'=>'Q4.a','type'=>TabularForm::INPUT_TEXT],
        'intqfourb'=>['label'=>'Q4.b','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Add/Update Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            //'after'=>Html::a(Yii::t('academics', 'Update'), ['index'], ['type'=>'button','class' => 'btn btn-success kv-batch-update']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=>Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=> Html::submitButton(Yii::t('academics', 'Update'), ['class' => 'btn btn-block btn-success'])
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])

        ]

    ]
]);
ActiveForm::end(); 
}


if ($queryexamfinal->exam_alias=='QZ' OR $queryexamfinal->exam_alias=='AS')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarks'],
            'enableAjaxValidation' => false,
                ]);;
echo $form->field($model, 'which_exam')->hiddenInput(['value'=> $examid])->label(false);

echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        
       //'student_marks_id'=>['label'=>'ID', 'type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        //'student_marks_student_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'quizqone'=>['label'=>'Q1','type'=>TabularForm::INPUT_TEXT],
        'quizqtwo'=>['label'=>'Q2','type'=>TabularForm::INPUT_TEXT],
        'quizqthree'=>['label'=>'Q3','type'=>TabularForm::INPUT_TEXT],
        'quizqfour'=>['label'=>'Q4','type'=>TabularForm::INPUT_TEXT],
        'quizqfive'=>['label'=>'Q5','type'=>TabularForm::INPUT_TEXT],
        'quizqsix'=>['label'=>'Q6','type'=>TabularForm::INPUT_TEXT],
        'quizqseven'=>['label'=>'Q7','type'=>TabularForm::INPUT_TEXT],
        'quizqeight'=>['label'=>'Q8','type'=>TabularForm::INPUT_TEXT],
        'quizqnine'=>['label'=>'Q9','type'=>TabularForm::INPUT_TEXT],
        'quizqten'=>['label'=>'Q10','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            //'after'=>Html::a(Yii::t('academics', 'Update'), ['index'], ['type'=>'button','class' => 'btn btn-success kv-batch-update']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=>Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=> Html::submitButton(Yii::t('academics', 'Update'), ['class' => 'btn btn-block btn-success'])
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='ST')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarks'],
            'enableAjaxValidation' => false,
                ]);;
echo $form->field($model, 'which_exam')->hiddenInput(['value'=> $examid])->label(false);
echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        
       //'student_marks_id'=>['label'=>'ID', 'type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        //'student_marks_student_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'surpriseqone'=>['label'=>'Q1','type'=>TabularForm::INPUT_TEXT],
        'surpriseqtwo'=>['label'=>'Q2','type'=>TabularForm::INPUT_TEXT],
        'surpriseqthree'=>['label'=>'Q3','type'=>TabularForm::INPUT_TEXT],
        'surpriseqfour'=>['label'=>'Q4','type'=>TabularForm::INPUT_TEXT],
        'surpriseqfive'=>['label'=>'Q5','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
           // 'after'=>Html::a(Yii::t('academics', 'Update'), ['index'], ['type'=>'button','class' => 'btn btn-success kv-batch-update']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=>Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=> Html::submitButton(Yii::t('academics', 'Update'), ['class' => 'btn btn-block btn-success'])
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='EX' OR $queryexamfinal->exam_alias=='BS' OR $queryexamfinal->exam_alias=='FE')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarks'],
            'enableAjaxValidation' => false,
                ]);;
echo $form->field($model, 'which_exam')->hiddenInput(['value'=> $examid])->label(false);
echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        
        //'student_marks_id'=>['label'=>'ID', 'type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        //'student_marks_student_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'labperformance'=>['label'=>'Marks Secured (25)','type'=>TabularForm::INPUT_TEXT],
        //'labrecord'=>['label'=>'Record','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            //'after'=> Html::submitButton(Yii::t('academics', 'Update'), ['class' => 'btn btn-block btn-success'])
            //'after'=>Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='SM')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarks'],
            'enableAjaxValidation' => false,
                ]);;
echo $form->field($model, 'which_exam')->hiddenInput(['value'=> $examid])->label(false);
echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        
        //'student_marks_id'=>['label'=>'ID', 'type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        //'student_marks_student_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'seminarmaterial'=>['label'=>'Material','type'=>TabularForm::INPUT_TEXT],
        'seminarpresentation'=>['label'=>'Presentation','type'=>TabularForm::INPUT_TEXT],
        'seminarqueans'=>['label'=>'Question Answer','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            //'after'=>Html::a(Yii::t('academics', 'Update'), ['index'], ['type'=>'button','class' => 'btn btn-success kv-batch-update']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
           // 'after'=>Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=> Html::submitButton(Yii::t('academics', 'Update'), ['class' => 'btn btn-block btn-success'])
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='EN' or $queryexamfinal->exam_alias=='PR')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarks'],
            'enableAjaxValidation' => false,
                ]);;
echo $form->field($model, 'which_exam')->hiddenInput(['value'=> $examid])->label(false);
echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        
        //'student_marks_id'=>['label'=>'ID', 'type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        //'student_marks_student_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN,'columnOptions'=>['width'=>'0px']],
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'entreprenurshipmaterial'=>['label'=>'Material','type'=>TabularForm::INPUT_TEXT],
        'entreprenurshippresentation'=>['label'=>'Presentation','type'=>TabularForm::INPUT_TEXT],
        'entreprenurshipqueans'=>['label'=>'Question Answer','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            //'after'=>Html::a(Yii::t('academics', 'Update'), ['index'], ['type'=>'button','class' => 'btn btn-success kv-batch-update']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=>Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
            //'after'=> Html::submitButton(Yii::t('academics', 'Update'), ['class' => 'btn btn-block btn-success'])
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
} 
}
/////////
if(count($queryismarkedntered)==0)
{
if ($queryexamfinal->exam_alias=='IN')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => false,
                ]);;

echo $form->field($model, 'shst_section_house_type')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_type])->label(false);
echo $form->field($model, 'shst_section_house_id')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_id])->label(false);
echo $form->field($model, 'shst_subject_id')->hiddenInput(['value'=> $queryshstfinal->shst_subject_id])->label(false);
echo $form->field($model, 'subject_type')->hiddenInput(['value'=> $subjectrow->subject_type])->label(false);
echo $form->field($model, 'student_group')->hiddenInput(['value'=> $queryshstfinal->student_group])->label(false);
echo $form->field($model, 'subject_exam_id')->hiddenInput(['value'=> $queryshst->subjectexam_exam_id])->label(false);
echo $form->field($model, 'exam_id')->hiddenInput(['value'=> $examid])->label(false);
echo $form->field($model, 'shst_id')->hiddenInput(['value'=> $queryshst->subjectexam_shst_id])->label(false);
echo $form->field($model, 'semester')->hiddenInput(['value'=> $queryshstfinal->shst_semester])->label(false);
echo $form->field($model, 'course')->hiddenInput(['value'=> $queryshstfinal->shst_course_id])->label(false);
echo $form->field($model, 'batch')->hiddenInput(['value'=> $queryshstfinal->shst_batch_id])->label(false);



echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    
    'checkboxColumn' =>[
     'contentOptions' => ['style' => 'display:none;'],
     'headerOptions' => ['style' => 'display:none;'],
],
    
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'stu_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_stu_info_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_user_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        'intqonea'=>['label'=>'Q1.a','type'=>TabularForm::INPUT_TEXT],
        'intqoneb'=>['label'=>'Q1.b','type'=>TabularForm::INPUT_TEXT],
        'intqonec'=>['label'=>'Q1.c','type'=>TabularForm::INPUT_TEXT],
        'intqoned'=>['label'=>'Q1.d','type'=>TabularForm::INPUT_TEXT],
        'intqonee'=>['label'=>'Q1.e','type'=>TabularForm::INPUT_TEXT],
        'intqonef'=>['label'=>'Q1.f','type'=>TabularForm::INPUT_TEXT],
        'intqtwoa'=>['label'=>'Q2.a','type'=>TabularForm::INPUT_TEXT],
        'intqtwob'=>['label'=>'Q2.b','type'=>TabularForm::INPUT_TEXT],
        'intqthreea'=>['label'=>'Q3.a','type'=>TabularForm::INPUT_TEXT],
        'intqthreeb'=>['label'=>'Q3.b','type'=>TabularForm::INPUT_TEXT],
        'intqfoura'=>['label'=>'Q4.a','type'=>TabularForm::INPUT_TEXT],
        'intqfourb'=>['label'=>'Q4.b','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Save', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])

        ]
    ]
]);
ActiveForm::end(); 
}


if ($queryexamfinal->exam_alias=='QZ' OR $queryexamfinal->exam_alias=='AS')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => true,
                ]);;

echo $form->field($model, 'shst_section_house_type')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_type])->label(false);
echo $form->field($model, 'shst_section_house_id')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_id])->label(false);
echo $form->field($model, 'shst_subject_id')->hiddenInput(['value'=> $queryshstfinal->shst_subject_id])->label(false);
echo $form->field($model, 'subject_type')->hiddenInput(['value'=> $subjectrow->subject_type])->label(false);
echo $form->field($model, 'student_group')->hiddenInput(['value'=> $queryshstfinal->student_group])->label(false);
echo $form->field($model, 'subject_exam_id')->hiddenInput(['value'=> $queryshst->subjectexam_exam_id])->label(false);
echo $form->field($model, 'exam_id')->hiddenInput(['value'=> $examid])->label(false);
echo $form->field($model, 'shst_id')->hiddenInput(['value'=> $queryshst->subjectexam_shst_id])->label(false);
echo $form->field($model, 'semester')->hiddenInput(['value'=> $queryshstfinal->shst_semester])->label(false);
echo $form->field($model, 'course')->hiddenInput(['value'=> $queryshstfinal->shst_course_id])->label(false);
echo $form->field($model, 'batch')->hiddenInput(['value'=> $queryshstfinal->shst_batch_id])->label(false);



echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
     'checkboxColumn' =>[
     'contentOptions' => ['style' => 'display:none;'],
     'headerOptions' => ['style' => 'display:none;'],
],
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'stu_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_stu_info_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_user_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        'quizqone'=>['label'=>'Q1','type'=>TabularForm::INPUT_TEXT],
        'quizqtwo'=>['label'=>'Q2','type'=>TabularForm::INPUT_TEXT],
        'quizqthree'=>['label'=>'Q3','type'=>TabularForm::INPUT_TEXT],
        'quizqfour'=>['label'=>'Q4','type'=>TabularForm::INPUT_TEXT],
        'quizqfive'=>['label'=>'Q5','type'=>TabularForm::INPUT_TEXT],
        'quizqsix'=>['label'=>'Q6','type'=>TabularForm::INPUT_TEXT],
        'quizqseven'=>['label'=>'Q7','type'=>TabularForm::INPUT_TEXT],
        'quizqeight'=>['label'=>'Q8','type'=>TabularForm::INPUT_TEXT],
        'quizqnine'=>['label'=>'Q9','type'=>TabularForm::INPUT_TEXT],
        'quizqten'=>['label'=>'Q10','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Save', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='ST')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => true,
                ]);;

echo $form->field($model, 'shst_section_house_type')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_type])->label(false);
echo $form->field($model, 'shst_section_house_id')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_id])->label(false);
echo $form->field($model, 'shst_subject_id')->hiddenInput(['value'=> $queryshstfinal->shst_subject_id])->label(false);
echo $form->field($model, 'subject_type')->hiddenInput(['value'=> $subjectrow->subject_type])->label(false);
echo $form->field($model, 'student_group')->hiddenInput(['value'=> $queryshstfinal->student_group])->label(false);
echo $form->field($model, 'subject_exam_id')->hiddenInput(['value'=> $queryshst->subjectexam_exam_id])->label(false);
echo $form->field($model, 'exam_id')->hiddenInput(['value'=> $examid])->label(false);
echo $form->field($model, 'shst_id')->hiddenInput(['value'=> $queryshst->subjectexam_shst_id])->label(false);
echo $form->field($model, 'semester')->hiddenInput(['value'=> $queryshstfinal->shst_semester])->label(false);
echo $form->field($model, 'course')->hiddenInput(['value'=> $queryshstfinal->shst_course_id])->label(false);
echo $form->field($model, 'batch')->hiddenInput(['value'=> $queryshstfinal->shst_batch_id])->label(false);



echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
     'checkboxColumn' =>[
     'contentOptions' => ['style' => 'display:none;'],
     'headerOptions' => ['style' => 'display:none;'],
],
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'stu_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_stu_info_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_user_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        'surpriseqone'=>['label'=>'Q1','type'=>TabularForm::INPUT_TEXT],
        'surpriseqtwo'=>['label'=>'Q2','type'=>TabularForm::INPUT_TEXT],
        'surpriseqthree'=>['label'=>'Q3','type'=>TabularForm::INPUT_TEXT],
        'surpriseqfour'=>['label'=>'Q4','type'=>TabularForm::INPUT_TEXT],
        'surpriseqfive'=>['label'=>'Q5','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Save', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='EX' OR $queryexamfinal->exam_alias=='BS' OR $queryexamfinal->exam_alias=='FE')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => true,
                ]);;

echo $form->field($model, 'shst_section_house_type')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_type])->label(false);
echo $form->field($model, 'shst_section_house_id')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_id])->label(false);
echo $form->field($model, 'shst_subject_id')->hiddenInput(['value'=> $queryshstfinal->shst_subject_id])->label(false);
echo $form->field($model, 'subject_type')->hiddenInput(['value'=> $subjectrow->subject_type])->label(false);
echo $form->field($model, 'student_group')->hiddenInput(['value'=> $queryshstfinal->student_group])->label(false);
echo $form->field($model, 'subject_exam_id')->hiddenInput(['value'=> $queryshst->subjectexam_exam_id])->label(false);
echo $form->field($model, 'exam_id')->hiddenInput(['value'=> $examid])->label(false);
echo $form->field($model, 'shst_id')->hiddenInput(['value'=> $queryshst->subjectexam_shst_id])->label(false);
echo $form->field($model, 'semester')->hiddenInput(['value'=> $queryshstfinal->shst_semester])->label(false);
echo $form->field($model, 'course')->hiddenInput(['value'=> $queryshstfinal->shst_course_id])->label(false);
echo $form->field($model, 'batch')->hiddenInput(['value'=> $queryshstfinal->shst_batch_id])->label(false);



echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn' =>[
     'contentOptions' => ['style' => 'display:none;'],
     'headerOptions' => ['style' => 'display:none;'],
],
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'stu_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_stu_info_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_user_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        'labperformance'=>['label'=>'Marks Secured (25)','type'=>TabularForm::INPUT_TEXT],
        //'labrecord'=>['label'=>'Record','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Save', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='SM')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => true,
                ]);;

echo $form->field($model, 'shst_section_house_type')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_type])->label(false);
echo $form->field($model, 'shst_section_house_id')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_id])->label(false);
echo $form->field($model, 'shst_subject_id')->hiddenInput(['value'=> $queryshstfinal->shst_subject_id])->label(false);
echo $form->field($model, 'subject_type')->hiddenInput(['value'=> $subjectrow->subject_type])->label(false);
echo $form->field($model, 'student_group')->hiddenInput(['value'=> $queryshstfinal->student_group])->label(false);
echo $form->field($model, 'subject_exam_id')->hiddenInput(['value'=> $queryshst->subjectexam_exam_id])->label(false);
echo $form->field($model, 'exam_id')->hiddenInput(['value'=> $examid])->label(false);
echo $form->field($model, 'shst_id')->hiddenInput(['value'=> $queryshst->subjectexam_shst_id])->label(false);
echo $form->field($model, 'semester')->hiddenInput(['value'=> $queryshstfinal->shst_semester])->label(false);
echo $form->field($model, 'course')->hiddenInput(['value'=> $queryshstfinal->shst_course_id])->label(false);
echo $form->field($model, 'batch')->hiddenInput(['value'=> $queryshstfinal->shst_batch_id])->label(false);



echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn' =>[
     'contentOptions' => ['style' => 'display:none;'],
     'headerOptions' => ['style' => 'display:none;'],
],
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
       'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'stu_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_stu_info_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_user_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        'seminarmaterial'=>['label'=>'Material','type'=>TabularForm::INPUT_TEXT],
        'seminarpresentation'=>['label'=>'Presentation','type'=>TabularForm::INPUT_TEXT],
        'seminarqueans'=>['label'=>'Question Answer','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Save', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='EN' or $queryexamfinal->exam_alias=='PR')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => true,
                ]);;

echo $form->field($model, 'shst_section_house_type')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_type])->label(false);
echo $form->field($model, 'shst_section_house_id')->hiddenInput(['value'=> $queryshstfinal->shst_section_house_id])->label(false);
echo $form->field($model, 'shst_subject_id')->hiddenInput(['value'=> $queryshstfinal->shst_subject_id])->label(false);
echo $form->field($model, 'subject_type')->hiddenInput(['value'=> $subjectrow->subject_type])->label(false);
echo $form->field($model, 'student_group')->hiddenInput(['value'=> $queryshstfinal->student_group])->label(false);
echo $form->field($model, 'subject_exam_id')->hiddenInput(['value'=> $queryshst->subjectexam_exam_id])->label(false);
echo $form->field($model, 'exam_id')->hiddenInput(['value'=> $examid])->label(false);
echo $form->field($model, 'shst_id')->hiddenInput(['value'=> $queryshst->subjectexam_shst_id])->label(false);
echo $form->field($model, 'semester')->hiddenInput(['value'=> $queryshstfinal->shst_semester])->label(false);
echo $form->field($model, 'course')->hiddenInput(['value'=> $queryshstfinal->shst_course_id])->label(false);
echo $form->field($model, 'batch')->hiddenInput(['value'=> $queryshstfinal->shst_batch_id])->label(false);



echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
     'checkboxColumn' =>[
     'contentOptions' => ['style' => 'display:none;'],
     'headerOptions' => ['style' => 'display:none;'],
],
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'stu_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_stu_info_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_user_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        'entreprenurshipmaterial'=>['label'=>'Material','type'=>TabularForm::INPUT_TEXT],
        'entreprenurshippresentation'=>['label'=>'Presentation','type'=>TabularForm::INPUT_TEXT],
        'entreprenurshipqueans'=>['label'=>'Question Answer','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Save', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end(); 
}
}