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
?>
<style>
    input[type=text] {
  width: 50px;
}
</style>
<script>
$(function () {
  $('[data-toggle="popover"]').popover({placement: function() { return $(window).width() < 768 ? 'bottom' : 'left'; }})
})
</script>
<?php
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
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
}
//
if($subjectrow->subject_type=='V')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'vcourse1'=>$queryshstfinal->shst_subject_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'vcourse1'=>$queryshstfinal->shst_subject_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
}

//
if($subjectrow->subject_type=='H')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'honors'=>'Y','is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'honors'=>'Y','is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
}

//
if($subjectrow->subject_type=='L')
{
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='GR1')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'grop'=>1,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='GR2')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'grop'=>2,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='ALL')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='GR1')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'grop'=>1,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='GR2')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'grop'=>2,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='ALL')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['att_serial' => SORT_ASC]);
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




    $query = StudentMarks::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,stu_master.att_serial,student_marks_id,student_marks_student_master_id,student_marks_student_user_id, intqonea, intqoneb, intqonec, intqoned, intqonee, intqonef, intqtwoa, intqtwob, intqthreea, intqthreeb, intqfoura, intqfourb, surpriseqone, surpriseqtwo, surpriseqthree, surpriseqfour, surpriseqfive, quizqone, quizqtwo, quizqthree, quizqfour, quizqfive, quizqsix, quizqseven, quizqeight, quizqnine, quizqten, labperformance, labrecord, seminarmaterial, seminarpresentation, seminarqueans, entreprenurshipmaterial, entreprenurshippresentation, entreprenurshipqueans,int_1,int_2,int_3,int_4,int_5,int_6,int_7,int_8,int_9,int_10,int_11,int_12,int_13,int_14,int_15,int_16,int_17,int_18,int_19,int_20,int_21,int_22,int_23,int_24,int_25,int_26,int_27,int_28,int_29,int_30,ent_1,ent_2,ent_3,ent_4,ent_5,ent_6,ent_7,ent_8,ent_9,ent_10,ent_11,ent_12,lab_exam_marks','assignment','miniproject','module1','module2','module3','module4','mtechp_assessment','mtechp_report','mtechp_viva','student_marks_present_absent','projectname','externalname','internalname'])->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_subjectexam_id'=>$examid,'student_marks.is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC]);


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
if(isset($subjectrow->subject_name)){$subjectrowname=$subjectrow->subject_name;}
else
$subjectrowname='';
?>

<div class="col-xs-12">
    <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $batchinfo->batch_name.'/'.$sectioninfo->section_name.'/'.$subjectrowname.'/<font color="blue">'.$queryexamfinal->exam_name.' (FM: '.$queryexamfinal->exam_fullmark.')</font>') ?></h4></div>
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
        'pagesize' => 300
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
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Q1.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoneb'=>['label'=>'Q1.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonec'=>['label'=>'Q1.c','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoned'=>['label'=>'Q1.d','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonee'=>['label'=>'Q1.e','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonef'=>['label'=>'Q1.f','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'Q2.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwob'=>['label'=>'Q2.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqthreea'=>['label'=>'Q3.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqthreeb'=>['label'=>'Q3.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqfoura'=>['label'=>'Q4.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqfourb'=>['label'=>'Q4.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='IA')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Q1.','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'Q2.','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqthreea'=>['label'=>'Q3.','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    else
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
    }
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='MTM')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'module1'=>['label'=>'MODULAR TEST','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->module1+$model->module2+$model->module3+$model->module4;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
   
     $(this).closest('tr').find('td:eq(6)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==5)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(6) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    
    
    
    
     $(this).closest('tr').find('td:eq(6)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(6) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(6) input').prop('checked', false);
      }
      
    }
 
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
   
    
    
     $(this).closest('tr').find('td:eq(6)').text(total);
  });
});
</script>
<?php
}
$conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
if ($queryexamfinal->exam_alias=='MT' AND $conditionforediting->shst_batch_id==76)
{
    
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'module1'=>['label'=>'MODULE-1','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'module2'=>['label'=>'MODULE-2','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->module1+$model->module2+$model->module3+$model->module4;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   
   
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
  
   
    
    
     $(this).closest('tr').find('td:eq(7)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==6)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
   
    
    
    
     $(this).closest('tr').find('td:eq(7)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(7) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(7) input').prop('checked', false);
      }
    }
    
   
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
  
  
    
    
     $(this).closest('tr').find('td:eq(7)').text(total);
  });
});
</script>
<?php
}
$conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
if ($queryexamfinal->exam_alias=='MT' AND $conditionforediting->shst_batch_id!=76)
{
    
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'module1'=>['label'=>'MODULE-1','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'module2'=>['label'=>'MODULE-2','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'module3'=>['label'=>'MODULE-3','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'module4'=>['label'=>'MODULE-4','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->module1+$model->module2+$model->module3+$model->module4;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
   
    
    
     $(this).closest('tr').find('td:eq(9)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==8)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
   
    
    
    
     $(this).closest('tr').find('td:eq(9)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(9) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(9) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(9) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(9) input').prop('checked', false);
      }
    }
    

    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
  
    
    
     $(this).closest('tr').find('td:eq(9)').text(total);
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='MTP')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'mtechp_assessment'=>['label'=>'Project Assessment','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'mtechp_report'=>['label'=>'Project Report','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'mtechp_viva'=>['label'=>'Viva Voice','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->mtechp_assessment+$model->mtechp_report+$model->mtechp_viva;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 200 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 200 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   
   
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
  
   
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==7)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
   
   
    
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 200 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 200 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    


    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
   
  
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
  });
});
</script>
<?php
}
###
if ($queryexamfinal->exam_alias=='MPI')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Continuous Internal Assessment+ Attendance (40)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoneb'=>['label'=>'Understanding the relevance (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonec'=>['label'=>'Relation to literature / application (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoned'=>['label'=>'Methodology (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonee'=>['label'=>'Quality of Analysis and Results (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonef'=>['label'=>'Conclusions or Prototype/ Model (40)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'Power point Presentation (80)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwob'=>['label'=>'Project Report (60)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqthreea'=>['label'=>'Via-Voce (100)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea;
            }
            return $total;
        }],
        'projectname'=>['label'=>'Topic of the major Project','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC,],
        'externalname'=>['label'=>'Faculty Member with detail designation as External Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'internalname'=>['label'=>'Faculty Member assigned as Internal Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   
   
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
  
   
    
    
     $(this).closest('tr').find('td:eq(14)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==13)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
   
   
    
    
    
     $(this).closest('tr').find('td:eq(14)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    


    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
   
  
    
    
     $(this).closest('tr').find('td:eq(14)').text(total);
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='MMP')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Initial Project Assessment (60)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoneb'=>['label'=>'Mid-term Progress Assessment (80)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonec'=>['label'=>'Final Internal Assessment (80)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoned'=>['label'=>'Final External Evaluation (120)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonee'=>['label'=>'Attendance & Sincerity (60)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee;
            }
            return $total;
        }],
        'projectname'=>['label'=>'Topic of the major Project','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC,],
        'externalname'=>['label'=>'Faculty Member with detail designation as External Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'internalname'=>['label'=>'Faculty Member assigned as Internal Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 120 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   
   
   
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
   
  
   
    
    
     $(this).closest('tr').find('td:eq(10)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==9)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
   
   
   
    
    
    
     $(this).closest('tr').find('td:eq(10)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 120 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    

    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
   
  
    
    
     $(this).closest('tr').find('td:eq(10)').text(total);
  });
});
</script>
<?php
}
#########
if ($queryexamfinal->exam_alias=='BMP')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Continuous Internal Assessment + Attendance	(40)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoneb'=>['label'=>'Understanding the relevance (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonec'=>['label'=>'Relation to literature / application (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoned'=>['label'=>'Methodology (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonee'=>['label'=>'Quality of Analysis and Results (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonef'=>['label'=>'Project Report (80)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        
        'intqtwoa'=>['label'=>'Conclusions or  Prototype/ Model (40)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwob'=>['label'=>'Power point Presentation (60)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        
        'intqthreea'=>['label'=>'Via-Voce (100)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea;
            }
            return $total;
        }],
        'projectname'=>['label'=>'Topic of the major Project','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC,],
        'externalname'=>['label'=>'Faculty Member with detail designation as External Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'internalname'=>['label'=>'Faculty Member assigned as Internal Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   
   
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
   
  
   
    
    
     $(this).closest('tr').find('td:eq(14)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==13)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
   
   
   
    
    
    
     $(this).closest('tr').find('td:eq(14)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    

    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
   
  
    
    
     $(this).closest('tr').find('td:eq(14)').text(total);
  });
});
</script>
<?php
}
#####

###
if ($queryexamfinal->exam_alias=='MIP')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'mtechp_assessment'=>['label'=>'Internal Examiner (For Project Assessment)/100','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'mtechp_report'=>['label'=>'Internal Examiner (For Project Report and Presentation)/100','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'mtechp_viva'=>['label'=>'Viva Voce (External Examiner)/100','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->mtechp_assessment+$model->mtechp_report+$model->mtechp_viva;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   
   
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
  
   
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==7)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
   
   
    
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    


    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
   
  
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='IE')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Presentation & Report (50)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'External Evaluation (Organization Concerned) (25)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqthreea'=>['label'=>'Internal Evaluation (Mentor/Guide & SPOC) (25)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->intqonea+$model->intqtwoa+$model->intqthreea;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 50 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
     $(this).closest('tr').find('td:eq(8)').text(total);
     
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 50 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    else
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
     $(this).closest('tr').find('td:eq(8)').text(total);
     
  });
});
</script>
<?php
}


if ($queryexamfinal->exam_alias=='SI')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarks'],
            'enableAjaxValidation' => true,
                ]);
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
        'intqonea'=>['label'=>'External Mark(25)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoneb'=>['label'=>'Internship Attendance(10)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonec'=>['label'=>'Organization Grade(5)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoned'=>['label'=>'Report(20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonee'=>['label'=>'Diary maintenance(10)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonef'=>['label'=>'Presentation(20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'Presentation attendance(5)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwob'=>['label'=>'Certificate(5)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(13)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==12)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
      if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(13)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
     if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
      else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
     if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
  
      if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
  
   
    
    
     $(this).closest('tr').find('td:eq(13)').text(total); 
     
  });
});
</script>
<?php
}
##
if ($queryexamfinal->exam_alias=='WIP')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarks'],
            'enableAjaxValidation' => true,
                ]);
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
        'intqonea'=>['label'=>'Diary maintenance(5)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoneb'=>['label'=>'Internship Attendance(10)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonec'=>['label'=>'Presentation(20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoned'=>['label'=>'Presentation Skill(10)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonee'=>['label'=>'Report(20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonef'=>['label'=>'Certificate(5)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'External Evaluation(10)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwob'=>['label'=>'Internal Evaluation(20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(13)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==12)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
      if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(13)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
     if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
      else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
     if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val()+ $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(12) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(12) input').prop('checked', false);
      }
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
  
      if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
  
   
    
    
     $(this).closest('tr').find('td:eq(13)').text(total); 
     
  });
});
</script>
<?php
}
##
if ($queryexamfinal->exam_alias=='QA')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'quizqone'=>['label'=>'Quiz','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='STW')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'mtechp_viva'=>['label'=>'Seminar & Technical Writing','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='SA')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
    
  //  echo $isedittingblocked;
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
        'surpriseqone'=>['label'=>'Surprise Test','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}
 $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
if ($queryexamfinal->exam_alias=='AA' AND $conditionforediting->shst_batch_id!=76)
{
   
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'assignment'=>['label'=>'Assignment','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}
$conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
if ($queryexamfinal->exam_alias=='AA' AND $conditionforediting->shst_batch_id==76)
{
    echo "Full Mark is : <b>10</b>";
    
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'assignment'=>['label'=>'Assignment','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='MP')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'miniproject'=>['label'=>'Mini Project','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='Q1' or $queryexamfinal->exam_alias=='Q2' or $queryexamfinal->exam_alias=='Q3' or $queryexamfinal->exam_alias=='Q4' or $queryexamfinal->exam_alias=='Q5' or $queryexamfinal->exam_alias=='Q6' or $queryexamfinal->exam_alias=='Q7' or $queryexamfinal->exam_alias=='Q8' or $queryexamfinal->exam_alias=='Q9' or $queryexamfinal->exam_alias=='Q10' or $queryexamfinal->exam_alias=='Q11' or $queryexamfinal->exam_alias=='Q12')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'miniproject'=>['label'=>'Quiz Mark','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}


if ($queryexamfinal->exam_alias=='IA2')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Mid Semester','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='LA')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
       
        'lab_exam_marks'=>['label'=>'Lab Exam','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 30 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 30 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}


if ($queryexamfinal->exam_alias=='EA')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'labperformance'=>['label'=>'Daily Performance & Viva Voce (40)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'labrecord'=>['label'=>'Lab Record (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        //'lab_exam_marks'=>['label'=>'Lab Exam','type'=>TabularForm::INPUT_TEXT],
        'lab_attendance'=>['label'=>'Lab Attendance','type'=>TabularForm::INPUT_STATIC,'value'=>function($model){if($model->student_marks_present_absent==1){return 10;}else
    {return '0';}
        }],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=10;
            $total+=$model->labperformance+$model->labrecord;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if($(this).closest('tr').find('td:eq(7) input').is(':checked')==true)
    {
     total+=10; 
    }
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==7)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() > 0 )
        {
        $(this).closest('tr').find('td:eq(6)').text(10);
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);    
        }
        else
        {
        $(this).closest('tr').find('td:eq(6)').text(0);     
        }
        }
        if ($(this).is(':checked'))
        {
        $(this).closest('tr').find('td:eq(6)').text(10);    
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if($(this).closest('tr').find('td:eq(7) input').is(':checked')==true)
    {
     total+=10; 
    }
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(6)').text(10);
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(6)').text(0);
       $(this).closest('tr').find('td:eq(7) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(6)').text(10);
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(6)').text(0);
       $(this).closest('tr').find('td:eq(7) input').prop('checked', false);
      }
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if($(this).closest('tr').find('td:eq(7) input').is(':checked')==true)
    {
     total+=10; 
    }
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='IO')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'int_1'=>['label'=>'Q1','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_2'=>['label'=>'Q2','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_3'=>['label'=>'Q3','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_4'=>['label'=>'Q4','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_5'=>['label'=>'Q5','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_6'=>['label'=>'Q6','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_7'=>['label'=>'Q7','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_8'=>['label'=>'Q8','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_9'=>['label'=>'Q9','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_10'=>['label'=>'Q10','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_11'=>['label'=>'Q11','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_12'=>['label'=>'Q12','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_13'=>['label'=>'Q13','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_14'=>['label'=>'Q14','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_15'=>['label'=>'Q15','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_16'=>['label'=>'Q16','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_17'=>['label'=>'Q17','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_18'=>['label'=>'Q18','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_19'=>['label'=>'Q19','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_20'=>['label'=>'Q20','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_21'=>['label'=>'Q21','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_22'=>['label'=>'Q22','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_23'=>['label'=>'Q23','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_24'=>['label'=>'Q24','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_25'=>['label'=>'Q25','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_26'=>['label'=>'Q26','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_27'=>['label'=>'Q27','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_28'=>['label'=>'Q28','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_29'=>['label'=>'Q29','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'int_30'=>['label'=>'Q30','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='DI')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Q1.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoneb'=>['label'=>'Q1.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonec'=>['label'=>'Q1.c','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoned'=>['label'=>'Q1.d','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonee'=>['label'=>'Q1.e','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'Q2.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwob'=>['label'=>'Q2.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqthreea'=>['label'=>'Q3.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqthreeb'=>['label'=>'Q3.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
}


if ($queryexamfinal->exam_alias=='PD')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'intqonea'=>['label'=>'Q1.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoneb'=>['label'=>'Q1.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqonec'=>['label'=>'Q1.c','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqoned'=>['label'=>'Q1.d','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'Q2.a','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwob'=>['label'=>'Q2.b','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""

        ]

    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='QZ' OR $queryexamfinal->exam_alias=='AS')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'quizqone'=>['label'=>'Q1','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqtwo'=>['label'=>'Q2','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqthree'=>['label'=>'Q3','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqfour'=>['label'=>'Q4','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqfive'=>['label'=>'Q5','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqsix'=>['label'=>'Q6','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqseven'=>['label'=>'Q7','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqeight'=>['label'=>'Q8','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqnine'=>['label'=>'Q9','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'quizqten'=>['label'=>'Q10','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""
            
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='ST')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'surpriseqone'=>['label'=>'Q1','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'surpriseqtwo'=>['label'=>'Q2','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'surpriseqthree'=>['label'=>'Q3','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'surpriseqfour'=>['label'=>'Q4','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'surpriseqfive'=>['label'=>'Q5','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""
            
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='EX' OR $queryexamfinal->exam_alias=='BS' OR $queryexamfinal->exam_alias=='FE')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'labperformance'=>['label'=>'Marks Secured (25)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""
            
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='SM')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'seminarmaterial'=>['label'=>'Material','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'seminarpresentation'=>['label'=>'Presentation','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'seminarqueans'=>['label'=>'Question Answer','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""
            
        ]
    ]
]);
ActiveForm::end(); 
}


if ($queryexamfinal->exam_alias=='SD')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'seminarmaterial'=>['label'=>'Material','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'seminarpresentation'=>['label'=>'Presentation','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'seminarqueans'=>['label'=>'Question Answer','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""
            
        ]
    ]
]);
ActiveForm::end(); 
}

if ($queryexamfinal->exam_alias=='PR' OR $queryexamfinal->exam_alias=='PA' OR $queryexamfinal->exam_alias=='SP' OR $queryexamfinal->exam_alias=='P1' OR $queryexamfinal->exam_alias=='P2' OR $queryexamfinal->exam_alias=='P3' OR $queryexamfinal->exam_alias=='P4')
{
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'entreprenurshipmaterial'=>['label'=>'Submitted on or before deadline (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'entreprenurshippresentation'=>['label'=>'Finishing & functioning of the product (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'entreprenurshipqueans'=>['label'=>'Technical parameters adopted and its usefulness (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'seminarmaterial'=>['label'=>'Project Report (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'seminarpresentation'=>['label'=>'Presentation & Viva Voce (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total (100)','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->seminarmaterial+$model->seminarpresentation;
            }
            return $total;
        }],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""
            
        ]
    ]
]);
ActiveForm::end(); 
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(10)').text(total);
    
  });
  $("input").change(function () {
      if($(this).closest("td").index()==9)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);    
        }
        }
        
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(10)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==4)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(4) input').val() + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==5)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(4) input').val() + + $(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
   
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(4) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(4) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    
    
     $(this).closest('tr').find('td:eq(10)').text(total);
  });
});
</script>
<?php
} 

if ($queryexamfinal->exam_alias=='EN')
{
    ?>
    <br><br>
    <table border=1><tr>
	<th>SL NO</th><th>PARAMETERS OF ASSESMENT</th><th>Scheduled TIME</th><th>	EVALUATOR</th><th>MARKS ALLOTED</th><th>Marking Scheme</th></tr>
<tr><td>1</td><td>	Presentation</td><td>	within 20 days of completion date of internship</td><td>	1 external from other dept, Internship coordinator, 2 faculty of dept	</td><td>30</td><td>	Relevance to branch - 5; Presentation Skill - 10; Viva Voce - 5; Mode of internship - Industry(10), Training Centre(5), Online(2)</td></tr>
<tr><td>
2</td><td>	Internship diary</td><td>	Within 15 days of student reporting in the college	</td><td>mentor & hod</td><td>	20</td><td>	Book - 20/10, Spiral  - 15/5 </td></tr>
<tr><td>
3</td><td>	Internship report</td><td>	Within 30 days of student reporting in the college	</td><td>branch internship coordinator</td><td>	20	Book - 20/10, Spiral  - 15/5 </td></tr>
<tr><td>
4</td><td>	Mentor feedback	</td><td>Twice, once after completion of half of the SIP, once after total completion, within 3 days of completion</td><td>	mentor</td><td>20</td><td>	Knowledge acquired - 10, Attendance - 5, Enthusiasm in communication - 5</td></tr>
<tr><td>
5</td><td>	Branch Internship Coordinator feedback</td><td>Twice, once after completion of half of the SIP, once after total completion, within 3 days of completion</td><td>	branch spoc</td><td>	10</td><td>	Knowledge acquired - 5, Attendance - 2.5, Enthusiasm in communication - 2.5</td></tr>
</table>
    <?php
    $conditionforediting=app\modules\academics\models\SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>app\modules\academics\models\Examination::findOne($examid)->subjectexam_shst_id])->one();
    $isedittingblocked=app\modules\academics\models\SemesterDefined::findOne(['sem_batch_master_id'=>$conditionforediting->shst_batch_id,'semester'=>$conditionforediting->shst_semester,'sem_section_house_type'=>$conditionforediting->shst_section_house_type])->is_markentry_active;
    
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
        'ent_1'=>['label'=>'Relevance to Branch','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>['0'=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5'], ],
        'ent_2'=>['label'=>'Presentation Skill','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>['0'=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5','6'=>'6','7'=>'7','8'=>'8','9'=>'9','10'=>'10'], ],
        'ent_3'=>['label'=>'Viva Voce','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5'],],
        'ent_4'=>['label'=>'Mode of Internship','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>['0'=>'-','2'=>'Online (2)','5'=>'Training Centre (5)','10'=>'Industry (10)'],],
        'ent_5'=>['label'=>'Internship Diary','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>['0'=>'-','5'=>'Spiral (5)','10'=>'Spiral (10)','14'=>'Spiral (14)','15'=>'Spiral (15)','10'=>'Book (10)','15'=>'Book (15)','19'=>'Book (19)','20'=>'Book (20)']],
        'ent_6'=>['label'=>'Internship Report','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>['0'=>'-','5'=>'Spiral (5)','10'=>'Spiral (10)','14'=>'Spiral (14)','15'=>'Spiral (15)','10'=>'Book (10)','15'=>'Book (15)','19'=>'Book (19)','20'=>'Book (20)']],
        'ent_7'=>['label'=>'Mentor feedback - Knowledge Acquired','type'=>TabularForm::INPUT_STATIC,'items'=>['0'=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5','6'=>'6','7'=>'7','8'=>'8','9'=>'9','10'=>'10']],
        'ent_8'=>['label'=>'Mentor feedback - Attendance','type'=>TabularForm::INPUT_STATIC,'items'=>['0'=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5']],
        'ent_9'=>['label'=>'Mentor feedback - Enthusiasm in Communication','type'=>TabularForm::INPUT_STATIC,'items'=>['0'=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5']],
        'ent_10'=>['label'=>'Branch Internship Coordinator feedback - Knowledge Acquired','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>['0'=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5']],
        'ent_11'=>['label'=>'Branch Internship Coordinator feedback - Attendance','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>['0'=>'-','0'=>'0','1'=>'1','2'=>'2','2.5'=>'2.5']],
        'ent_12'=>['label'=>'Branch Internship Coordinator feedback - Enthusiasm in Communication','type'=>$isedittingblocked==1?TabularForm::INPUT_STATIC:TabularForm::INPUT_DROPDOWN_LIST,'items'=>['0'=>'-','0'=>'0','1'=>'1','2'=>'2','2.5'=>'2.5']],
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
            'after'=>$isedittingblocked==0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete']):""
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


if ($queryexamfinal->exam_alias=='IA')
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
        'intqonea'=>['label'=>'Q1.','type'=>TabularForm::INPUT_TEXT],
        'intqtwoa'=>['label'=>'Q2.','type'=>TabularForm::INPUT_TEXT],
        'intqthreea'=>['label'=>'Q3.','type'=>TabularForm::INPUT_TEXT],
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    else
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
    }
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='SI')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => true,
                ]);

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
        'intqonea'=>['label'=>'External Mark(25)','type'=>TabularForm::INPUT_TEXT],
        'intqoneb'=>['label'=>'Internship Attendance(10)','type'=>TabularForm::INPUT_TEXT],
        'intqonec'=>['label'=>'Organization Grade(5)','type'=>TabularForm::INPUT_TEXT],
        'intqoned'=>['label'=>'Report(20)','type'=>TabularForm::INPUT_TEXT],
        'intqonee'=>['label'=>'Diary maintenance(10)','type'=>TabularForm::INPUT_TEXT],
        'intqonef'=>['label'=>'Presentation(20)','type'=>TabularForm::INPUT_TEXT],
        'intqtwoa'=>['label'=>'Presentation attendance(5)','type'=>TabularForm::INPUT_TEXT],
        'intqtwob'=>['label'=>'Certificate(5)','type'=>TabularForm::INPUT_TEXT],
        
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
         'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(14)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==13)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
      if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(14)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
      else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
  
      if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
   
    
    
     $(this).closest('tr').find('td:eq(14)').text(total); 
     
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='WIP')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => true,
                ]);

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
        'intqonea'=>['label'=>'Diary maintenance(5)','type'=>TabularForm::INPUT_TEXT],
        'intqoneb'=>['label'=>'Internship Attendance(10)','type'=>TabularForm::INPUT_TEXT],
        'intqonec'=>['label'=>'Presentation(20)','type'=>TabularForm::INPUT_TEXT],
        'intqoned'=>['label'=>'Presentation Skill(10)','type'=>TabularForm::INPUT_TEXT],
        'intqonee'=>['label'=>'Report (20)','type'=>TabularForm::INPUT_TEXT],
        'intqonef'=>['label'=>'Certificate(5)','type'=>TabularForm::INPUT_TEXT],
        'intqtwoa'=>['label'=>'External Evaluation(10)','type'=>TabularForm::INPUT_TEXT],
        'intqtwob'=>['label'=>'Internal Evaluation(20)','type'=>TabularForm::INPUT_TEXT],
        
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
         'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(14)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==13)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+ $(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
      if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(14)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
      else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val()+$(this).closest('tr').find('td:eq(9) input').val()+ $(this).closest('tr').find('td:eq(10) input').val()+ $(this).closest('tr').find('td:eq(11) input').val()+ $(this).closest('tr').find('td:eq(12) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(13) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(13) input').prop('checked', false);
      }
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
  
      if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
   if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
   
    
    
     $(this).closest('tr').find('td:eq(14)').text(total); 
     
  });
});
</script>
<?php
}

########
if ($queryexamfinal->exam_alias=='IE')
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
        'intqonea'=>['label'=>'Presentation & Report','type'=>TabularForm::INPUT_TEXT],
        'intqtwoa'=>['label'=>'External Evaluation (Organization Concerned)','type'=>TabularForm::INPUT_TEXT],
        'intqthreea'=>['label'=>'Internal Evaluation (Mentor/Guide & SPOC)','type'=>TabularForm::INPUT_TEXT],
       
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 50 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
     var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    
    
     $(this).closest('tr').find('td:eq(9)').text(total);
     
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 50 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    else
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
    }
     var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    
    
     $(this).closest('tr').find('td:eq(9)').text(total);
  });
});
</script>
<?php
}


if($queryexamfinal->exam_alias=='MT' AND $queryshstfinal->shst_batch_id==76)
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
        'module1'=>['label'=>'MODULE-1','type'=>TabularForm::INPUT_TEXT],
        'module2'=>['label'=>'MODULE-2','type'=>TabularForm::INPUT_TEXT],
       
       
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
   
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
   
    
    
    
     $(this).closest('tr').find('td:eq(8)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==7)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
   
     
    
    
    
     $(this).closest('tr').find('td:eq(8)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(7) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(7) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(7) input').prop('checked', false);
      }
    }
    
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
   
   
    
    
     $(this).closest('tr').find('td:eq(8)').text(total); 
     
  });
});
</script>
<?php    
}

if ($queryexamfinal->exam_alias=='MT' AND $queryshstfinal->shst_batch_id!=76)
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
        'module1'=>['label'=>'MODULE-1','type'=>TabularForm::INPUT_TEXT],
        'module2'=>['label'=>'MODULE-2','type'=>TabularForm::INPUT_TEXT],
        'module3'=>['label'=>'MODULE-3','type'=>TabularForm::INPUT_TEXT],
       'module4'=>['label'=>'MODULE-4','type'=>TabularForm::INPUT_TEXT],
       
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
   
    
    
    
     $(this).closest('tr').find('td:eq(10)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==9)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
     
    
    
    
     $(this).closest('tr').find('td:eq(10)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(9) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(9) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(9) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(9) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(9) input').prop('checked', false);
      }
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
   
   
    
    
     $(this).closest('tr').find('td:eq(10)').text(total); 
     
  });
});
</script>
<?php
}


if ($queryexamfinal->exam_alias=='MTP')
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
        'mtechp_assessment'=>['label'=>'Project Assessment','type'=>TabularForm::INPUT_TEXT],
        'mtechp_report'=>['label'=>'Project Report','type'=>TabularForm::INPUT_TEXT],
        'mtechp_viva'=>['label'=>'Viva Voice','type'=>TabularForm::INPUT_TEXT],
       
       
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 200 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 200 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
   
   
    
    
    
     $(this).closest('tr').find('td:eq(9)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==8)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
   
     
    
    
    
     $(this).closest('tr').find('td:eq(9)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 200 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 200 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    
  
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    
   
   
    
    
     $(this).closest('tr').find('td:eq(9)').text(total); 
     
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='MIP')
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
        'mtechp_assessment'=>['label'=>'Internal Examiner (For Project Assessment)','type'=>TabularForm::INPUT_TEXT],
        'mtechp_report'=>['label'=>'Internal Examiner (For Project Report and Presentation)','type'=>TabularForm::INPUT_TEXT],
        'mtechp_viva'=>['label'=>'Viva Voce (External Examiner)','type'=>TabularForm::INPUT_TEXT],
       
       
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
   
   
    
    
    
     $(this).closest('tr').find('td:eq(9)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==8)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
   
     
    
    
    
     $(this).closest('tr').find('td:eq(9)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    
  
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    
   
   
    
    
     $(this).closest('tr').find('td:eq(9)').text(total); 
     
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='MPI')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => false,
                ]);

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
        'intqonea'=>['label'=>'Continuous Internal Assessment+ Attendance (40)','type'=>TabularForm::INPUT_TEXT],
        'intqoneb'=>['label'=>'Understanding the relevance (20)','type'=>TabularForm::INPUT_TEXT],
        'intqonec'=>['label'=>'Relation to literature / application (20)','type'=>TabularForm::INPUT_TEXT],
        'intqoned'=>['label'=>'Methodology (20)','type'=>TabularForm::INPUT_TEXT],
        'intqonee'=>['label'=>'Quality of Analysis and Results (20)','type'=>TabularForm::INPUT_TEXT],
        'intqonef'=>['label'=>'Conclusions or Prototype/ Mode (40)','type'=>TabularForm::INPUT_TEXT],
        'intqtwoa'=>['label'=>'Power point Presentation (80)','type'=>TabularForm::INPUT_TEXT],
        'intqtwob'=>['label'=>'Project Report (60)','type'=>TabularForm::INPUT_TEXT],
        'intqthreea'=>['label'=>'Via-Voce (100)','type'=>TabularForm::INPUT_TEXT],
        
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
        //'projectname'=>['label'=>'Topic of the major Project','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        //'externalname'=>['label'=>'Faculty Member with detail designation as External Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        //'internalname'=>['label'=>'Faculty Member assigned as Internal Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
    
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
      else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
      else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==13)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(13) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(13) input').val());   
    }
   
   
    
    
    
     $(this).closest('tr').find('td:eq(15)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==14)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(15) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(13) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(13) input').val());   
    }
   
     
    
    
    
     $(this).closest('tr').find('td:eq(15)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==13)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
  
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(13) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(13) input').val());   
    }
    
   
   
    
    
     $(this).closest('tr').find('td:eq(15)').text(total); 
     
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='MMP')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => false,
                ]);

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
        'intqonea'=>['label'=>'Initial Project Assessment (60)','type'=>TabularForm::INPUT_TEXT],
        'intqoneb'=>['label'=>'Mid-term Progress Assessment (80)','type'=>TabularForm::INPUT_TEXT],
        'intqonec'=>['label'=>'Final Internal Assessment (80)','type'=>TabularForm::INPUT_TEXT],
        'intqoned'=>['label'=>'Final External Evaluation (120)','type'=>TabularForm::INPUT_TEXT],
        'intqonee'=>['label'=>'Attendance & Sincerity (60)','type'=>TabularForm::INPUT_TEXT],
       
        
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
        //'projectname'=>['label'=>'Topic of the major Project','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        //'externalname'=>['label'=>'Faculty Member with detail designation as External Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        //'internalname'=>['label'=>'Faculty Member assigned as Internal Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
    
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 120 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
 
    
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    
    
     $(this).closest('tr').find('td:eq(11)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==10)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(11) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    
        $(this).closest('tr').find('td:eq(11)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 120 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
   
  
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    
    
   
   
    
    
     $(this).closest('tr').find('td:eq(11)').text(total); 
     
  });
});
</script>
<?php
}


if ($queryexamfinal->exam_alias=='BMP')
{
   $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['addmarks'],
            'enableAjaxValidation' => false,
                ]);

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
        'intqonea'=>['label'=>'Continuous Internal Assessment + Attendance  (40)','type'=>TabularForm::INPUT_TEXT],
        'intqoneb'=>['label'=>'Understanding the relevance (20)','type'=>TabularForm::INPUT_TEXT],
        'intqonec'=>['label'=>'Relation to literature / application (20)','type'=>TabularForm::INPUT_TEXT],
        'intqoned'=>['label'=>'Methodology (20)','type'=>TabularForm::INPUT_TEXT],
        'intqonee'=>['label'=>'Quality of Analysis and Results (20)','type'=>TabularForm::INPUT_TEXT],
        'intqonef'=>['label'=>'Project Report (80)','type'=>TabularForm::INPUT_TEXT],
        
        'intqtwoa'=>['label'=>'Conclusions or  Prototype/ Model (40)','type'=>TabularForm::INPUT_TEXT],
        'intqtwob'=>['label'=>'Power point Presentation (60)','type'=>TabularForm::INPUT_TEXT],
        'intqthreea'=>['label'=>'Via-Voce (100)','type'=>TabularForm::INPUT_TEXT],
       
        
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
        //'stu_master_course_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        //'stu_master_batch_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        


        ],
        //'projectname'=>['label'=>'Topic of the major Project','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        //'externalname'=>['label'=>'Faculty Member with detail designation as External Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        //'internalname'=>['label'=>'Faculty Member assigned as Internal Examiner','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
    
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
     else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
     else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==13)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
 
    
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(13) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(13) input').val());   
    }
    
    
     $(this).closest('tr').find('td:eq(15)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==14)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(15) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(13) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(13) input').val());   
    }
    
        $(this).closest('tr').find('td:eq(15)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
     else if($(this).closest("td").index()==10)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 80 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==11)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==12)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 60 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    else if($(this).closest("td").index()==13)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() + $(this).closest('tr').find('td:eq(10) input').val() + $(this).closest('tr').find('td:eq(11) input').val() + $(this).closest('tr').find('td:eq(12) input').val() + $(this).closest('tr').find('td:eq(13) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(14) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(14) input').prop('checked', false);
      }
    }
    
   
  
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(10) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(10) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(11) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(11) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(12) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(12) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(13) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(13) input').val());   
    }
    
    
   
   
    
    
     $(this).closest('tr').find('td:eq(15)').text(total); 
     
  });
});
</script>
<?php
}


if ($queryexamfinal->exam_alias=='MTM')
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
        'module1'=>['label'=>'MODULAR TEST','type'=>TabularForm::INPUT_TEXT],
       
       
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
   
   
    
    
    
     $(this).closest('tr').find('td:eq(7)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==6)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(6) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
   
     
    
    
    
     $(this).closest('tr').find('td:eq(7)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(6) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(6) input').prop('checked', false);
      }
      
    }
  
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
   
   
   
    
    
     $(this).closest('tr').find('td:eq(7)').text(total); 
     
  });
});
</script>
<?php
}


########

if ($queryexamfinal->exam_alias=='QA')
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
        'quizqone'=>['label'=>'Quiz.','type'=>TabularForm::INPUT_TEXT],
        
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
   
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='STW')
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
        'mtechp_viva'=>['label'=>'Seminar & Technical Writing','type'=>TabularForm::INPUT_TEXT],
        
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 100 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
   
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='SA')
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
        'surpriseqone'=>['label'=>'Surprise Test.','type'=>TabularForm::INPUT_TEXT],
        
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
   
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='AA' AND $queryshstfinal->shst_batch_id!=76)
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
        'assignment'=>['label'=>'Assignment','type'=>TabularForm::INPUT_TEXT],
        
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 5 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
   
  });
});
</script>
<?php
}
if ($queryexamfinal->exam_alias=='AA' AND $queryshstfinal->shst_batch_id==76)
{
    echo "Full Mark is : <b>10</b>";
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
        'assignment'=>['label'=>'Assignment','type'=>TabularForm::INPUT_TEXT],
        
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
   
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='MP')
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
        'miniproject'=>['label'=>'Mini Project','type'=>TabularForm::INPUT_TEXT],
        
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
   
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='Q1' or $queryexamfinal->exam_alias=='Q2' or $queryexamfinal->exam_alias=='Q3' or $queryexamfinal->exam_alias=='Q4' or $queryexamfinal->exam_alias=='Q5' or $queryexamfinal->exam_alias=='Q6' or $queryexamfinal->exam_alias=='Q7' or $queryexamfinal->exam_alias=='Q8' or $queryexamfinal->exam_alias=='Q9' or $queryexamfinal->exam_alias=='Q10' or $queryexamfinal->exam_alias=='Q11' or $queryexamfinal->exam_alias=='Q12')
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
        //'miniproject'=>['label'=>'Quiz Mark','type'=>TabularForm::INPUT_TEXT],
        'miniproject'=>['label'=>'','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_RAW,'value'=>function($model, $key, $index, $widget){
            $val=\app\modules\onlineexam\models\OnlineQuizResult::find()->andWhere(['quid'=>Examination::findOne($_GET['id'])->markfetch_id,'uid'=>$model->stu_master_user_id])->One();
            if(isset($val->score_obtained))
            return '<input type="hidden" id="stumaster-'.$model->stu_master_id.'-miniproject" name="StuMaster['.$model->stu_master_id.'][miniproject]" value='.$val->score_obtained.'>';
            else
            return '<input type="hidden" id="stumaster-'.$model->stu_master_id.'-miniproject" name="StuMaster['.$model->stu_master_id.'][miniproject]" value=0>';
            
        }],
        'intqonea'=>['label'=>'Quiz Mark','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model, $key, $index, $widget){
            $val=\app\modules\onlineexam\models\OnlineQuizResult::find()->andWhere(['quid'=>Examination::findOne($_GET['id'])->markfetch_id,'uid'=>$model->stu_master_user_id])->One();
            if(isset($val->score_obtained))
            return $val->score_obtained;
            else
            return 0;
            
        }],
        
        
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
   
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='IA2')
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
        'intqonea'=>['label'=>'Mid Semester','type'=>TabularForm::INPUT_TEXT],
        
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 25 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
   
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='LA')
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
       
        'lab_exam_marks'=>['label'=>'Lab Exam','type'=>TabularForm::INPUT_TEXT],
       
       
       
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 30 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
   
    
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 30 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
    }
    
  });
});
</script>
<?php
}


if ($queryexamfinal->exam_alias=='EA')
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
        'labperformance'=>['label'=>'Daily Performance & Viva Voce (40)','type'=>TabularForm::INPUT_TEXT],
        'labrecord'=>['label'=>'Lab Record (20)','type'=>TabularForm::INPUT_TEXT],
        'lab_attendance'=>['label'=>'Lab Attendance','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
       
       
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if($(this).closest('tr').find('td:eq(8) input').is(':checked')==true)
    {
     total+=10; 
    }
    
    
     $(this).closest('tr').find('td:eq(9)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==8)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
        {
        $(this).closest('tr').find('td:eq(7)').text(10);
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);    
        }
        else
        {
        $(this).closest('tr').find('td:eq(7)').text(0);     
        }
        }
        if ($(this).is(':checked'))
        {
        $(this).closest('tr').find('td:eq(7)').text(10);    
        }
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if($(this).closest('tr').find('td:eq(8) input').is(':checked')==true)
    {
     total+=10; 
    }
    
    
     $(this).closest('tr').find('td:eq(9)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 40 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(7)').text(10);
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(7)').text(0);
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(7)').text(10);
          $(this).closest('tr').find('td:eq(8) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(7)').text(0);
       $(this).closest('tr').find('td:eq(8) input').prop('checked', false);
      }
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 10 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if($(this).closest('tr').find('td:eq(8) input').is(':checked')==true)
    {
     total+=10; 
    }
    
    
     $(this).closest('tr').find('td:eq(9)').text(total); 
     
  });
});
</script>
<?php
}

if ($queryexamfinal->exam_alias=='IO')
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
        'int_1'=>['label'=>'Q1','type'=>TabularForm::INPUT_TEXT],
        'int_2'=>['label'=>'Q2','type'=>TabularForm::INPUT_TEXT],
        'int_3'=>['label'=>'Q3','type'=>TabularForm::INPUT_TEXT],
        'int_4'=>['label'=>'Q4','type'=>TabularForm::INPUT_TEXT],
        'int_5'=>['label'=>'Q5','type'=>TabularForm::INPUT_TEXT],
        'int_6'=>['label'=>'Q6','type'=>TabularForm::INPUT_TEXT],
        'int_7'=>['label'=>'Q7','type'=>TabularForm::INPUT_TEXT],
        'int_8'=>['label'=>'Q8','type'=>TabularForm::INPUT_TEXT],
        'int_9'=>['label'=>'Q9','type'=>TabularForm::INPUT_TEXT],
        'int_10'=>['label'=>'Q10','type'=>TabularForm::INPUT_TEXT],
        'int_11'=>['label'=>'Q11','type'=>TabularForm::INPUT_TEXT],
        'int_12'=>['label'=>'Q12','type'=>TabularForm::INPUT_TEXT],
        'int_13'=>['label'=>'Q13','type'=>TabularForm::INPUT_TEXT],
        'int_14'=>['label'=>'Q14','type'=>TabularForm::INPUT_TEXT],
        'int_15'=>['label'=>'Q15','type'=>TabularForm::INPUT_TEXT],
        'int_16'=>['label'=>'Q16','type'=>TabularForm::INPUT_TEXT],
        'int_17'=>['label'=>'Q17','type'=>TabularForm::INPUT_TEXT],
        'int_18'=>['label'=>'Q18','type'=>TabularForm::INPUT_TEXT],
        'int_19'=>['label'=>'Q19','type'=>TabularForm::INPUT_TEXT],
        'int_20'=>['label'=>'Q20','type'=>TabularForm::INPUT_TEXT],
        'int_21'=>['label'=>'Q21','type'=>TabularForm::INPUT_TEXT],
        'int_22'=>['label'=>'Q22','type'=>TabularForm::INPUT_TEXT],
        'int_23'=>['label'=>'Q23','type'=>TabularForm::INPUT_TEXT],
        'int_24'=>['label'=>'Q24','type'=>TabularForm::INPUT_TEXT],
        'int_25'=>['label'=>'Q25','type'=>TabularForm::INPUT_TEXT],
        'int_26'=>['label'=>'Q26','type'=>TabularForm::INPUT_TEXT],
        'int_27'=>['label'=>'Q27','type'=>TabularForm::INPUT_TEXT],
        'int_28'=>['label'=>'Q28','type'=>TabularForm::INPUT_TEXT],
        'int_29'=>['label'=>'Q29','type'=>TabularForm::INPUT_TEXT],
        'int_30'=>['label'=>'Q30','type'=>TabularForm::INPUT_TEXT],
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

if ($queryexamfinal->exam_alias=='DI')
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
        'intqtwoa'=>['label'=>'Q2.a','type'=>TabularForm::INPUT_TEXT],
        'intqtwob'=>['label'=>'Q2.b','type'=>TabularForm::INPUT_TEXT],
        'intqthreea'=>['label'=>'Q3.a','type'=>TabularForm::INPUT_TEXT],
        'intqthreeb'=>['label'=>'Q3.b','type'=>TabularForm::INPUT_TEXT],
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

if ($queryexamfinal->exam_alias=='PD')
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
        'intqtwoa'=>['label'=>'Q2.a','type'=>TabularForm::INPUT_TEXT],
        'intqtwob'=>['label'=>'Q2.b','type'=>TabularForm::INPUT_TEXT],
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

if ($queryexamfinal->exam_alias=='SD')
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

if ($queryexamfinal->exam_alias=='PR' OR $queryexamfinal->exam_alias=='PA' OR $queryexamfinal->exam_alias=='SP' OR $queryexamfinal->exam_alias=='P1' OR $queryexamfinal->exam_alias=='P2' OR $queryexamfinal->exam_alias=='P3' OR $queryexamfinal->exam_alias=='P4')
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
        'entreprenurshipmaterial'=>['label'=>'Submitted on or before deadline (20)','type'=>TabularForm::INPUT_TEXT],
        'entreprenurshippresentation'=>['label'=>'Finishing & functioning of the product (20)','type'=>TabularForm::INPUT_TEXT],
        'entreprenurshipqueans'=>['label'=>'Technical parameters adopted and its usefulness (20)','type'=>TabularForm::INPUT_TEXT],
        'seminarmaterial'=>['label'=>'Project Report (20)','type'=>TabularForm::INPUT_TEXT],
        'seminarpresentation'=>['label'=>'Presentation & Viva Voce (20)','type'=>TabularForm::INPUT_TEXT],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total (100)','type'=>TabularForm::INPUT_STATIC,'value'=>0],
        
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
?>
<script>
$(function () {
  $("input").keydown(function () {
    // Save old value.
    
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
    $(this).data("old", $(this).val());   
    }
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(11)').text(total); 
     
  });
  $("input").change(function () {
      if($(this).closest("td").index()==10)
    {
        if (!$(this).is(':checked'))
        {
        if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
        {
        
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);    
        }
     
        }
       
        
    }
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
    
    if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
    
    
    
     $(this).closest('tr').find('td:eq(11)').text(total);
  });
  $("input").keyup(function () {
    // Check correct, else revert back to old value.
    if($(this).closest("td").index()==5)
    {
    if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
      
    }
    else if($(this).closest("td").index()==6)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==7)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==8)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    else if($(this).closest("td").index()==9)
    {
     if (!$(this).val() || (parseInt($(this).val()) <= 20 && parseInt($(this).val()) >= 0))
      ;
    else
      $(this).val($(this).data("old"));   
      
      if($(this).closest('tr').find('td:eq(5) input').val() + $(this).closest('tr').find('td:eq(6) input').val() + $(this).closest('tr').find('td:eq(7) input').val() + $(this).closest('tr').find('td:eq(8) input').val() + $(this).closest('tr').find('td:eq(9) input').val() > 0 )
      {
          $(this).closest('tr').find('td:eq(10) input').prop('checked', true);
          
      }
      else
      {
       $(this).closest('tr').find('td:eq(10) input').prop('checked', false);
      }
    }
    
    
    var total=0;
    if(parseInt($(this).closest('tr').find('td:eq(5) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(5) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(6) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(6) input').val());   
    }
     if(parseInt($(this).closest('tr').find('td:eq(7) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(7) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(8) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(8) input').val());   
    }
    if(parseInt($(this).closest('tr').find('td:eq(9) input').val()))
    {
     total+=parseInt($(this).closest('tr').find('td:eq(9) input').val());   
    }
   
    
    
     $(this).closest('tr').find('td:eq(11)').text(total); 
     
  });
});
</script>

<?php
}

if ($queryexamfinal->exam_alias=='EN')
{
    ?>
    <br><br>
    <table border=1><tr>
	<th>SL NO</th><th>PARAMETERS OF ASSESMENT</th><th>Scheduled TIME</th><th>	EVALUATOR</th><th>MARKS ALLOTED</th><th>Marking Scheme</th></tr>
<tr><td>1</td><td>	Presentation</td><td>	within 20 days of completion date of internship</td><td>	1 external from other dept, Internship coordinator, 2 faculty of dept	</td><td>30</td><td>	Relevance to branch - 5; Presentation Skill - 10; Viva Voce - 5; Mode of internship - Industry(10), Training Centre(5), Online(2)</td></tr>
<tr><td>
2</td><td>	Internship diary</td><td>	Within 15 days of student reporting in the college	</td><td>mentor & hod</td><td>	20</td><td>	Book - 20/10, Spiral  - 15/5 </td></tr>
<tr><td>
3</td><td>	Internship report</td><td>	Within 30 days of student reporting in the college	</td><td>branch internship coordinator</td><td>	20	Book - 20/10, Spiral  - 15/5 </td></tr>
<tr><td>
4</td><td>	Mentor feedback	</td><td>Twice, once after completion of half of the SIP, once after total completion, within 3 days of completion</td><td>	mentor</td><td>20</td><td>	Knowledge acquired - 10, Attendance - 5, Enthusiasm in communication - 5</td></tr>
<tr><td>
5</td><td>	Branch Internship Coordinator feedback</td><td>Twice, once after completion of half of the SIP, once after total completion, within 3 days of completion</td><td>	branch spoc</td><td>	10</td><td>	Knowledge acquired - 5, Attendance - 2.5, Enthusiasm in communication - 2.5</td></tr>
</table>
    <?php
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
        'ent_1'=>['label'=>'Relevance to Branch','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5'], ],
        'ent_2'=>['label'=>'Presentation Skill','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5','6'=>'6','7'=>'7','8'=>'8','9'=>'9','10'=>'10'], ],
        'ent_3'=>['label'=>'Viva Voce','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5'],],
        'ent_4'=>['label'=>'Mode of Internship','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','2'=>'Online (2)','5'=>'Training Centre (5)','10'=>'Industry (10)'],],
        'ent_5'=>['label'=>'Internship Diary','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','5'=>'Spiral (5)','10'=>'Spiral (10)','14'=>'Spiral (14)','15'=>'Spiral (15)','10'=>'Book (10)','15'=>'Book (15)','19'=>'Book (19)','20'=>'Book (20)']],
        'ent_6'=>['label'=>'Internship Report','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','5'=>'Spiral (5)','10'=>'Spiral (10)','14'=>'Spiral (14)','15'=>'Spiral (15)','10'=>'Book (10)','15'=>'Book (15)','19'=>'Book (19)','20'=>'Book (20)']],
        'ent_7'=>['label'=>'Mentor feedback - Knowledge Acquired','type'=>TabularForm::INPUT_STATIC,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5','6'=>'6','7'=>'7','8'=>'8','9'=>'9','10'=>'10']],
        'ent_8'=>['label'=>'Mentor feedback - Attendance','type'=>TabularForm::INPUT_STATIC,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5']],
        'ent_9'=>['label'=>'Mentor feedback - Enthusiasm in Communication','type'=>TabularForm::INPUT_STATIC,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5']],
        'ent_10'=>['label'=>'Branch Internship Coordinator feedback - Knowledge Acquired','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5']],
        'ent_11'=>['label'=>'Branch Internship Coordinator feedback - Attendance','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','2.5'=>'2.5']],
        'ent_12'=>['label'=>'Branch Internship Coordinator feedback - Enthusiasm in Communication','type'=>TabularForm::INPUT_DROPDOWN_LIST,'items'=>[''=>'-','0'=>'0','1'=>'1','2'=>'2','2.5'=>'2.5']],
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
?>
<?php

// renders the ajax login form at the end of the form script

echo $this->render('//site/_ajax_login', [

    'mainFormId' => 'examination-form',  // id of the main form

]);
?>