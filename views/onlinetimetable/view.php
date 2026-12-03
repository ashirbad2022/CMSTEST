<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->title = Yii::t('academics', 'Online Class Setting ('.$model->batchBy->batch_name." Sem-".$model->semester.')');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

Modal::begin([
    'header' => 'Create Online Classes',
    'id'=>'pModal',
    'size'   => 'modal-xl',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-danger').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

$query=\app\modules\academics\models\Timetablemaster::find()->where(['tt_batch_id'=>$model->sem_batch_master_id,'tt_semester'=>$model->semester,'is_status' => 0]);

        
$dataProvider = new \yii\data\ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pagesize' => 0
    ]
]);
?>
<style>@media (min-width: 768px) {
  .modal-xl {
    width: 90%;
   max-width:1200px;
  }
}</style>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('academics', $this->title); ?></h3></div>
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
  
<div class="col-xs-12">
<div class="box box-primary view-item">
  <div class="semesterdefined-view">
   
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
         [
    'class'=>'kartik\grid\ExpandRowColumn',
    'width'=>'50px',
    'value'=>function ($model, $key, $index, $column) {
        return GridView::ROW_COLLAPSED;
    },
    'detail'=>function ($model, $key, $index, $column) {
        return Yii::$app->controller->renderPartial('_timetable', ['model'=>$model]);
    },
    'headerOptions'=>['class'=>'kartik-sheet-style'], 
    'expandOneOnly'=>'true',
],
       
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'tt_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ''
          ],
          
           [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'onlineclasses',
    //'format' => 'raw',
    'value' => 'onlineclasses',
    'editableOptions'=>[
        'header'=>'No. of Online Classes/Day',
        'formOptions' => ['action' => ['onlineclassupdate']],
        'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'options' => ['class'=>'form-control', 'placeholder'=>'No. of Classes..']
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
   
],
         [
			'header' => Yii::t('fees', 'Schedule Classes'),
			'class' => 'yii\grid\ActionColumn',
			'template' => '{allowed}',
			'buttons'=>[
            'allowed' => function ($url, $model) {
                $is_exist=\app\modules\academics\models\OnlineInfo::find()->where(['tt_id'=>$model->tt_id])->andWhere(['is_status'=>0])->count();
                if($is_exist=='' or $is_exist==0){
                 return (Html::a('<span class="glyphicon glyphicon-plus text-white"></span>', ['onlinett', "id" => $model->tt_id], ['class' => 'btn-sm btn btn-danger', 'data-pjax' => '0']));   
                }
				        
				    },
            
                          ]
				
		    ],
        
        
        [
         'class' => 'app\components\CustomActionColumn', 'template' => ''
        ],
          ],
      ]); ?>
     
</div>
</div>
</div>
