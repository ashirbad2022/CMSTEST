<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Student Semester Paper Registartion');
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
     <?php if(Yii::$app->user->can("/academics/regdsetup/generate")) { ?>
             <?= Html::a(Yii::t('academics', 'SEMESTER REGISTRATION SUBJECT SETUP'), ['create'], ['class' => 'btn btn-block btn-success']) ?>
     <?php } ?>
    </div>
   
  </div>
</div>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
    <div class="student-attendance-index">
    
        <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
        'columns' => [
              [
    'class'=>'kartik\grid\ExpandRowColumn',
    'width'=>'50px',
    'value'=>function ($model, $key, $index, $column) {
        return GridView::ROW_COLLAPSED;
    },
    'detail'=>function ($model, $key, $index, $column) {
        return Yii::$app->controller->renderPartial('_req_flow', ['model'=>$model]);
    },
    'headerOptions'=>['class'=>'kartik-sheet-style'], 
    'expandOneOnly'=>'true',
],
            ['class' => 'yii\grid\SerialColumn'],

           
          
          
           [
			'label' => Yii::t('stu', 'Batch'),
			'attribute' => 'batch_name',
			'value' => 'batchBy.batch_name',
			'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(), 'batch_id', 'batch_name', 'batchCourse.course_name')
		    ],
            'semester',
            ['class' => 'yii\grid\ActionColumn','template'=>'{update}',
            ],
        ],
        ]); ?>
  
       </div>
     </div>
   </div>
</div>
