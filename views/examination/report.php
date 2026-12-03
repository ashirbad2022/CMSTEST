<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Subjects;
use app\modules\academics\models\StudentMarks;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Marks Entry Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>

 

<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'PDF'), ['export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
      </div>
       <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'EXCEL'), ['export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="examination-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],

              
        [
          'label' => Yii::t('academics', 'Subjects'),
          'attribute' => 'subj_name',
          'value' => function ($model) {
                              
        return $model->subjectDetails->subject_name;
          }
         ],
         
         [
          'label' => Yii::t('academics', 'Faculty'),
          'attribute' => 'faculty',
          'value' => function ($model) {
                              
        return $model->theFac->emp_first_name." ".$model->theFac->emp_middle_name." ".$model->theFac->emp_last_name;
          }
         ],
         
         [
          'label' => Yii::t('academics', 'Course'),
          'attribute' => 'course_name',
          'value' => function ($model) {
                              
        return $model->courseDetails->course_name;
          }
         ],
         [
          'label' => Yii::t('academics', 'Batch'),
          'attribute' => 'batch_name',
          'value' => function ($model) {
                              
        return $model->batchDetails->batch_name;
          },
           'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(), 'batch_id', 'batch_name', 'batchCourse.course_name')
         ],
         
         [
          'label' => Yii::t('academics', 'Semester'),
          'attribute' => 'sem_name',
          'value' => function ($model) {
                     
                    return $model->allotmentDetails->shst_semester;
                  
          }
         ],
         
        [
          'label' => Yii::t('academics', 'Examination Name'),
          'attribute' => 'subjectexam_exam_id',
          'value' => 'examfromExamdefined.exam_name',
          'filter' => ArrayHelper::map(app\modules\academics\models\ExaminationDefined::find()->all(), 'exam_id', 'exam_name')
              ],
              [
          'label' => Yii::t('academics', 'Mark Entry Date'),
          'format'=>'raw',
          'value' => function($model)
          {
              $date_e=StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id])->min('created_at');
              if(isset($date_e))
              return Yii::$app->formatter->asDate($date_e);
              else
              return "<i class=\"fa fa-close\" style=\"color:red\">";
              
          },
              ],
              
              [
          'label' => Yii::t('academics', 'M-1'),
          'value' => function($model)
          {
           if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id])->max('module1')>0)
           {
               return "Y";
           }
           else
           {
               return '';
           };   
          },
          
              ],
               [
          'label' => Yii::t('academics', 'M-2'),
          'value' => function($model)
          {
           if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id])->max('module2')>0)
           {
               return "Y";
           }
           else
           {
               return '';
           };   
          },
          
              ],
               [
          'label' => Yii::t('academics', 'M-3'),
          'value' => function($model)
          {
           if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id])->max('module3')>0)
           {
               return "Y";
           }
           else
           {
               return '';
           };   
          },
          
              ],
              [
          'label' => Yii::t('academics', 'M-4'),
          'value' => function($model)
          {
           if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id])->max('module4')>0)
           {
               return "Y";
           }
           else
           {
               return '';
           };   
          },
          
              ],
             
              
        [
          'label' => Yii::t('academics', 'Full Mark'),
          'attribute' => 'subjectexam_exam_id',
          'value' => 'examfromExamdefined.exam_fullmark',
          'filter' => '',
              ],

        [
          'label' => Yii::t('academics', 'Students Attended Exam'),
          'value' => function ($model) {
          $stuCount = app\modules\academics\models\StudentMarks::find()->where([ 'student_marks_subjectexam_exam_id' => $model->subjectexam_exam_id])->andWhere([ 'student_marks_subjectexam_shst_id' => $model->subjectexam_shst_id])->andWhere([ 'student_marks_present_absent' => 1])->all();
          return count($stuCount);
          }
              ],
              [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{stuview} {unmarkedview}', 'buttons'=> [
             
             'stuview'=> function($url,$model) {
                 if(app\modules\academics\models\StudentMarks::find()->where([ 'student_marks_subjectexam_exam_id' => $model->subjectexam_exam_id])->andWhere([ 'student_marks_subjectexam_shst_id' => $model->subjectexam_shst_id])->andWhere([ 'student_marks_present_absent' => 1])->count()>0){
                 return Html::a( '<button type="button" class="btn btn-default btn-sm">
          <span class="glyphicon glyphicon-eye-open" style="color:green;"></span></button>', $url);  }
             },
             'unmarkedview'=> function($url,$model) {

          $queryismarkedntered = app\modules\academics\models\StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id])->count();

if ($queryismarkedntered>0) {


  $queryshst = Examination::find()->andWhere(['subjectexam_id'=>$model->subjectexam_id])->one();

  if ($queryshst->subjectexam_shst_id!='' AND $queryshst->subjectexam_exam_id!='')
{
  $queryshstfinal = SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>$queryshst->subjectexam_shst_id])->one();
  if ($queryshstfinal->shst_subject_id!='')
{
$subjectrow = \app\modules\course\models\Subjects::find()->where(['subject_id' => $queryshstfinal->shst_subject_id, 'is_status' => 0])->one();

$alreadymarked = app\modules\academics\models\StudentMarks::find()->joinwith('stuMasters')->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id,'student_marks.is_status' => 0])->andWhere(['stu_master.stu_master_stu_status_id'=>'0'])->count();


if($subjectrow->subject_type=='T')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
}
//
if($subjectrow->subject_type=='V')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'vcourse1'=>$queryshstfinal->shst_subject_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'vcourse1'=>$queryshstfinal->shst_subject_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
}

//
if($subjectrow->subject_type=='H')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'honors'=>'Y','is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'honors'=>'Y','is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
}

//
if($subjectrow->subject_type=='L')
{
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='GR1')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'grop'=>1,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='GR2')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'grop'=>2,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='ALL')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='GR1')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'grop'=>1,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='GR2')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'grop'=>2,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='ALL')
{
    $strength = StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
}
if($alreadymarked<$strength)
{
return Html::a( '<button type="button" class="btn btn-default btn-sm">
          <span class="glyphicon glyphicon-exclamation-sign" style="color:red;"></span> '.$alreadymarked."/".$strength.'
        </button>', $url);  
}

}

}         

                    

} 

                },
               
                ],
        ],
          ],
      ]); ?> 
    
       
       </div>
     </div>
  </div>
</div>
