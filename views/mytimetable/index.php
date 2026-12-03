<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\editable\Editable;
use app\modules\academics\models\OnlineInfo;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'My Timetable');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    My Online Class Timetable</h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     
      
       <div class="col-xs-8 left-padding">
        <?= Html::a(Yii::t('course', 'My Offline Class Timetable'), ['offline'], ['class' => 'btn btn-block btn-back']) ?>
        
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="sectionhousesubjectteacher-index">
         
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
             
          
          ['label'=>'Day',
              'attribute'=>'ot_day',
              'format'=>'raw',
              'value'=>function($model)
              {
                  if($model->ot_day=='1'){return 'Monday';}
                  if($model->ot_day=='2'){return 'Tuesday';}
                  if($model->ot_day=='3'){return 'Wednesday';}
                  if($model->ot_day=='4'){return 'Thursday';}
                  if($model->ot_day=='5'){return 'Friday';}
                  if($model->ot_day=='6'){return 'Saturday';}
              }
                  ]
           , 'ot_from','ot_to',
           ['label'=>'Batch and Section',
           'format'=>'raw',
           'value'=>function($model)
           {
               $info=\app\modules\academics\models\Timetablemaster::find()->where(['tt_id'=>$model->tt_id])->one();
               if(isset($info))
               {
                   if($info->tt_semester=='1'){$se=$info->tt_semester."<sup>ST</sup> Sem";}
                   else if($info->tt_semester=='2'){$se=$info->tt_semester."<sup>ND</sup> Sem";}
                   else if($info->tt_semester=='3'){$se=$info->tt_semester."<sup>RD</sup> Sem";}
                   else {$se=$info->tt_semester."<sup>TH</sup> Sem";}
                   
                   return $info->batchBy->batch_name.'/'.$se.'/'.$info->sectionhouseBy->section_name;
               }
           }
               ],
           [
          'label' => Yii::t('academics', 'Scheduled Subject'),
          'attribute' => 'ot_subject_id',
          'value' => 'subjectteacherSubject.subject_name',
          'filter' => ''

              ],
               ['label' => Yii::t('academics', 'My Online Class Link (Google Meet/ Zoom)'),
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'ot_link',
    'value' => function ($model) {
        if(isset($model->ot_link))
         return \Yii::$app->formatter->asUrl($model->ot_link, ['target' => '_blank']);
         else
         return '';
     },
    'format' => 'raw',
    'editableOptions'=>[
        'header'=>'Online Class Link',
        'formOptions' => ['action' => ['classlinkupdate']],
        'asPopover' => true,
        'format' => Editable::FORMAT_BUTTON,
        'options' => ['class'=>'form-control', 'placeholder'=>'Online Class Link..']
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
   
],

           
          
         
		],
	    ]); ?>

    
       
       </div>
     </div>
  </div>
</div>
