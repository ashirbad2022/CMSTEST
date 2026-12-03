<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Lessonplan Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Lessonplan Report')];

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
     <div class="lessonplanstatus-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
              ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'shst_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
          ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'shst_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
          ],
            
            'shst_semester',
            //'shst_section_house_type',
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'shst_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ''
          ],
          'student_group',
           ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'shst_subject_id',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->andWhere(['<>','subject_type','L'])->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
          ],

           ['label' => Yii::t('academics', 'Faculty'),
          'attribute' => 'shst_teacher_id',
          
          'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
          ],
            
            

            ['label' => Yii::t('academics', 'is Lessonplan Required?'),
            'format' => 'raw',
            'value' => function($model) {
                
                $subjectteacherallotment = app\modules\academics\models\Subjectteacher::find()->where(['subjectteacher_subject_id' => $model->shst_subject_id])->andWhere(['subjectteacher_employee_id' => $model->shst_teacher_id])->andWhere(['is_status' => '0'])->one();
                if (isset($subjectteacherallotment))
                {
if ($subjectteacherallotment->lessonplan_exempted=='1')
{
return '<font color="red">No</font>';
}
else
{
return 'Yes';
}              }
                else
                {
                  return '-';
                }
 
               
              },
          ],
             [
          'label' => Yii::t('academics', 'Lesson Plans Exist'),
          //'attribute' => 'subjectteacher_id',
          'format' => 'raw',
          'value' => function($model) {

$subjectteacherallotment = app\modules\academics\models\Subjectteacher::find()->where(['subjectteacher_subject_id' => $model->shst_subject_id])->andWhere(['subjectteacher_employee_id' => $model->shst_teacher_id])->andWhere(['is_status' => '0'])->one();
                if (isset($subjectteacherallotment))
                {


            $lessonplanInfo = app\modules\academics\models\Lessonplan::find()->where([ 'title' => $subjectteacherallotment->subjectteacher_id])->one();
            if (isset($lessonplanInfo))
            {
             $xlessonplanInfo = app\modules\academics\models\LessonplanDetail::find()->where([ 'lessonplan_id' => $lessonplanInfo->id,'lplan_status'=>'0'])->all();
             if(isset($xlessonplanInfo)){return count($xlessonplanInfo);}
             else
             {
              return '-';
             }
             }

             else

             {
              return '-';
             }
       
          }
          else
          {
           return '-'; 
          }
          },

          'filter' => ''

              ],

            [
          'label' => Yii::t('academics', 'PPT Uploaded'),
          //'attribute' => 'subjectteacher_id',
          'format' => 'raw',
          'value' => function($model) {

$subjectteacherallotment = app\modules\academics\models\Subjectteacher::find()->where(['subjectteacher_subject_id' => $model->shst_subject_id])->andWhere(['subjectteacher_employee_id' => $model->shst_teacher_id])->andWhere(['is_status' => '0'])->one();
                if (isset($subjectteacherallotment))
                {


             $lessonplanInfo = app\modules\academics\models\Lessonplan::find()->where([ 'title' => $subjectteacherallotment->subjectteacher_id])->one();
            if (!is_null($lessonplanInfo))
            {
             $xlessonplanInfo = app\modules\academics\models\LessonplanDetail::find()->where([ 'lessonplan_id' => $lessonplanInfo->id])->all();
             if(!is_null($xlessonplanInfo)){
              $ylessonplanInfo = app\modules\academics\models\LessonplanDocs::find()->where([ 'lessonplan_master_id' => $lessonplanInfo->id])->all();
              if (!is_null($ylessonplanInfo)){
                return count($ylessonplanInfo);
                }
                else{
               return '';                
                }
              }
             else{
             return '';
             }
            }
            else{
        return '';
            }
          }
          else
          {
            return '-';
          }
          },

          'filter' => ''

              ],
           
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
