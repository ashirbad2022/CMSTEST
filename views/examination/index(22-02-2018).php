<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Examination and Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
 <?php if($model->isNewRecord) 
    echo $this->render('create', ['model' => $model]); 
    
   else
    echo $this->render('update', ['model' => $model]);  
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
          'attribute' => 'subjectexam_shst_id',
          'value' => function ($model) {
          if($model->facs->shst_section_house_type=='S')  {                    
        return $model->btchBy->batch_name.'-SEM-'.$model->facs->shst_semester.'-'.$model->onlyifsectionBy->section_name.'-'.$model->subjectfromShst->subject_name.'-'.$model->facs->student_group;
          }
          else if($model->facs->shst_section_house_type=='H')  {                    
        return $model->btchBy->batch_name.'-SEM-'.$model->facs->shst_semester.'-'.$model->onlyifhouseBy->section_name.'-'.$model->subjectfromShst->subject_name.'-'.$model->facs->student_group;
          }
          },
          'filter' => ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacher::find()->select('shst_teacher_id, shst_id, shst_course_id, shst_batch_id, shst_semester, shst_section_house_type, shst_section_house_id, shst_subject_id, student_group, courses.course_name AS ccorse, batches.batch_name AS bbatch,emp_info.emp_first_name AS empname, subjects.subject_name AS subjectname, house_defined.section_name as housename, section_defined.section_name as sectionname')->distinct()->joinWith(['courseBy', 'batchBy', 'facultyBy','subjectBy','onlyifsectionBy','onlyifhouseBy'])->where(['section_house_subject_teacher.is_status' => 0])->andWhere(['shst_teacher_id' => \Yii::$app->user->identity->id])->andWhere(['teacher_type' => 'M'])->all(), 'shst_id',function($model, $defaultValue) {
        //return $model['empname'].'-'.$model['shst_id'].'-'.$model['ccorse'].'-'.$model['bbatch'].'-'.$model['shst_semester'].'-'.$model['shst_section_house_type'].'-'.$model['shst_section_house_id'].'-'.$model['subjectname'].'-'.$model['student_group'];
        if ($model['shst_section_house_type']=='H'){
        return $model['bbatch'].'-SEM-'.$model['shst_semester'].'-'.$model['housename'].'-'.$model['subjectname'].'-'.$model['student_group'];}
         if ($model['shst_section_house_type']=='S'){
        return $model['bbatch'].'-SEM-'.$model['shst_semester'].'-'.$model['sectionname'].'-'.$model['subjectname'].'-'.$model['student_group'];}
    })
        ],
        [
          'label' => Yii::t('academics', 'Examination Name'),
          'attribute' => 'subjectexam_exam_id',
          'value' => 'examfromExamdefined.exam_name',
          'filter' => ArrayHelper::map(app\modules\academics\models\ExaminationDefined::find()->all(), 'exam_id', 'exam_name')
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
         'class' => 'app\components\CustomActionColumn','template'=>'{view}'
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
