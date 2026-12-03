<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Subject-Teacher Allotment List');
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
     <div class="subjectteacher-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],

              
        [
          'label' => Yii::t('academics', 'Subjects'),
          'attribute' => 'subjectteacher_subject_id',
                'value' => function($model){return isset($model->subjectteacherSubject)?$model->subjectteacherSubject->subject_name." (".$model->subjectteacherSubject->subject_code.")":'';},
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')

              ],
        [
          'label' => Yii::t('academics', 'Faculty Name'),
          'attribute' => 'subjectteacher_employee_id',
          'value' => function ($model) {                      
        return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
              ],
                 [
          'label' => Yii::t('academics', 'Lessonplan Required'),
          'attribute' => 'lessonplan_exempted',
          'format' => 'raw',
          'value' => function($model) {
            if($model->lessonplan_exempted=='0'){return 'Yes';}
             else if($model->lessonplan_exempted=='1'){return '<font color="red">No</font>';}
           },
          'filter' => ''

              ],
               [
          'label' => Yii::t('academics', 'Lesson Plan'),
          //'attribute' => 'subjectteacher_id',
          'format' => 'raw',
          'value' => function($model) {
            $lessonplanInfo = app\modules\academics\models\Lessonplan::find()->where([ 'title' => $model->subjectteacher_id])->one();
            if (!is_null($lessonplanInfo))
            {
             $xlessonplanInfo = app\modules\academics\models\LessonplanDetail::find()->where([ 'lessonplan_id' => $lessonplanInfo->id])->all();
             if(!is_null($xlessonplanInfo)){return count($xlessonplanInfo);}
             else{
if($model->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return '0';
                  }

             }
            }
            else{
              if($model->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return '0';
                  }
            }
          },

          'filter' => ''

              ],
              [
          'label' => Yii::t('academics', 'PPT'),
          //'attribute' => 'subjectteacher_id',
          'format' => 'raw',
          'value' => function($model) {
             $lessonplanInfo = app\modules\academics\models\Lessonplan::find()->where([ 'title' => $model->subjectteacher_id])->one();
            if (!is_null($lessonplanInfo))
            {
             $xlessonplanInfo = app\modules\academics\models\LessonplanDetail::find()->where([ 'lessonplan_id' => $lessonplanInfo->id])->all();
             if(!is_null($xlessonplanInfo)){
              $ylessonplanInfo = app\modules\academics\models\LessonplanDocs::find()->where([ 'lessonplan_master_id' => $lessonplanInfo->id])->all();
              if (!is_null($ylessonplanInfo)){
                return count($ylessonplanInfo);
                }
                else{
                  if($model->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return '0';
                  }
                
                }
              }
             else{
              if($model->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return '0';
                  }

             }
            }
            else{
              if($model->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return '0';
                  }
            }
          },

          'filter' => ''

              ],

               [
          'label' => Yii::t('academics', 'Study Note Required?'),
          'attribute' => 'study_material_exempted',
          'format' => 'raw',
          'value' => function($model) {
            if($model->study_material_exempted=='0'){return 'Yes';}
             else if($model->study_material_exempted=='1'){return '<font color="red">No</font>';}
           },
          'filter' => ''

              ],
                [
          'label' => Yii::t('academics', 'Study Material Submitted at Library?'),
          'attribute' => 'study_material',
          'format' => 'raw',
          'value' => function($model) {
            if($model->study_material=='0'){return 'Yes';}
             else if($model->study_material=='1'){return '<font color="red">No</font>';}
           },
          'filter' => ''

              ],


              [
         'class' => 'app\components\CustomActionColumn',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>






