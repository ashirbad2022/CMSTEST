<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Registered Students');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
.truncate {
   max-width: 200px !important;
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
<script>
$(function () {
  $('[data-toggle="popover"]').popover({placement: function() { return $(window).width() < 768 ? 'bottom' : 'right'; }})
})
</script>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', 'Student Semester Paper Registartion') ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-12 left-padding">
    
    </div>
   
  </div>
</div>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
    <div class="student-attendance-index">
    
         <?= GridView::widget([
          'id' => 'kv-grid-demo',
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
          'showOnEmpty'=>true,
          'emptyText'=>'No current fees data available.',
          'showPageSummary' => true,
          'panel' => [
        
        'after' => '',
        ],
          'columns' => [
              ['class' => 'kartik\grid\SerialColumn'],

           ['label'=>'Registration No.',
           'attribute'=>'student_regd',
           'value'=>function($model)
           {
               if(isset($model->studentBy))
               return $model->studentBy->stu_unique_id;
               else
               return '';
           }
           ],
           ['label'=>'Name of the Student',
           'attribute'=>'student_name',
           'value'=>function($model)
           {
               if(isset($model->studentBy))
               return $model->studentBy->stu_first_name." ".$model->studentBy->stu_middle_name." ".$model->studentBy->stu_last_name;
               else
               return '';
           }
           ],
           
           ['label'=>'Batch',
           'attribute'=>'batch_name',
           'value'=>function($model)
           {
               if(isset($model->batchBy))
               return $model->batchBy->batch_name;
               else
               return '';
           }
           ],
            ['label'=>'Section',
           'value'=>function($model)
           {
               if(isset($model->sectionBy))
               return $model->sectionBy->section_name;
               else
               return '';
           }
           ],
           ['label'=>'Date Registered',
           'attribute'=>'at_timre',
           'value'=>function($model)
           {
               return Yii::$app->formatter->asDate($model->at_timre, 'php:d-m-Y');
           }
               ],
          
          
            ['class' => 'yii\grid\ActionColumn','template'=>'',
            ],
        ],
        ]); ?>
  
       </div>
     </div>
   </div>
</div>
