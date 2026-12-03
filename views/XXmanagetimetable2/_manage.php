<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->title = Yii::t('academics', 'Manage Timetable Section Wise ('.$model->batchBy->batch_name." Sem-".$model->semester.')');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;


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
    width: 99%;
   max-width:1200px;
  }
}</style>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('academics', $this->title); ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['homefront'], ['class' => 'btn btn-block btn-back']) ?>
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
        
       
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'tt_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ''
          ],
          
           ['label' => Yii::t('academics', 'No. of Classes/Day'),
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'offlineclasses',
    //'format' => 'raw',
    'value' => 'offlineclasses',
    'editableOptions'=>[
        'header'=>'No. of Classes/Day',
        'formOptions' => ['action' => ['classupdate']],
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
			'template' => '{thetimetable}',
			'buttons'=>[
            'thetimetable' => function ($url, $model) {
                 return (Html::a('<span class="glyphicon glyphicon-plus text-white"></span>', ['thetimetable', "id" => $model->tt_id,"hhid" => $_GET['id']], ['class' => 'btn-sm btn btn-danger']));   				    },
            
                          ]
				
		    ],
		    
		    
        
        
        [
         'class' => 'app\components\CustomActionColumn', 'template' => '{viewit}  {viewitx}',
         'buttons' => [
                        'viewit' => function ($url, $model) {
                            
                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', $url);    
                           
                            
                        },
                        
                        'viewitx' => function ($url, $model) {
                            
                            return Html::a('<span class="glyphicon glyphicon-eye-close"></span>', $url);    
                           
                            
                        },],
        ],
          ],
      ]); ?>
     
</div>
</div>
</div>
