<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\ExaminationDefined;
use app\modules\academics\models\StudentMarks;
?>

<?php

if (isset($examid))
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

$this->title = Yii::t('mentor', 'Mark Entry Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Examination and Marks'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="col-xs-12">
    <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $batchinfo->batch_name.'/'.$sectioninfo->section_name.'/'.$subjectrow->subject_name.'/<font color="blue">'.$queryexamfinal->exam_name.' (FM: '.$queryexamfinal->exam_fullmark.')</font>') ?></h4></div>
    <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
        <div class="col-xs-4 left-padding">
            <?= Html::a(Yii::t('academics', 'Back'), ['report'], ['class' => 'btn btn-block btn-back']) ?>
        </div>
        <div class="col-xs-4 left-padding">
           
        </div>
        <div class="col-xs-4 left-padding">
            
        </div>
    </div>
</div>
<br><br>
<h4><i class="fa fa-calendar" style="color:#52595D"></i><font color="#52595D">&nbsp;Date of Entry of Marks :- <?=Yii::$app->formatter->asDate(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$examid])->min('created_at'))?></font></h4>

<?= 
       
        
 GridView::widget([
         'filterModel' => $searchModel,
            'dataProvider' => $dataProvider,
          
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
              ['label'=>'Registration No.',
              'value'=>function($model)
              {
                  return $model->stuInfos->stu_unique_id;
              }
                  ],
                   ['label'=>'Student Name',
              'value'=>function($model)
              {
                  return $model->stuInfos->stu_first_name." ".$model->stuInfos->stu_middle_name." ".$model->stuInfos->stu_last_name;
              }
                  ],
      
       ['label'=>'Marks Awarded',
              'value'=>function($model)
              {
                  return $model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30;
              }
                  ],
      

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>''
        ],
          ],
      ]); 
?>

