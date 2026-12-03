<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Floor Manager Report (Online Classes)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Floor Management')];
$this->params['breadcrumbs'][] =$this->title;
Modal::begin([
    'header' => 'Online Class Floor Manager Observation',
    'id'=>'pModal',
    'size'   => 'modal-lg',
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
?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?=$this->title?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
     
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="timetable-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              
          ['label' => Yii::t('mentor', 'Date'),
          'attribute' => 'class_date',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->class_date));
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'class_date',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'class_date',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],
            
         ['label'=>'Time (From - To)',
          'attribute'=>'fm_id',
          'value'=>function($model)
          {
              return $model->onlinettBy->ot_from." - ".$model->onlinettBy->ot_to;
          }
             ],
         ['label'=>'Batch',
          'attribute'=>'mastertimetable_id',
          'value'=>function($model)
          {
              return $model->masterttBy->batchBy->batch_name;
          }
             ],
             
        ['label'=>'Section/House',
          'attribute'=>'mastertimetable_id',
          'value'=>function($model)
          {
              return $model->masterttBy->sectionhouseBy->section_name;
          },
          'filter'=>'',
             ],
          
          [
            'attribute' => 'subject_alias',
            'value' => 'subjectBy.subject_name',
            'filter' => ArrayHelper::map(app\modules\academics\models\Floormanagerol::find()->joinWith('subjectBy')->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_alias', 
function($model, $defaultValue) {
        return $model->subjectBy->subject_name;
    }
    )
            ],
            [
            'attribute' => 'subject_taught',
            'value' => 'subjectxBy.subject_name',
           'filter' => ArrayHelper::map(app\modules\academics\models\Floormanagerol::find()->joinWith('subjectxBy')->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_taught', 
function($model, $defaultValue) {
        return $model->subjectxBy->subject_name;
    }
    )
            ],
          
          [
            'attribute' => 'teacher_name',
            'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
          
          'filter' => ArrayHelper::map(app\modules\academics\models\Floormanagerol::find()->joinWith('facultyBy')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'teacher_name', 
function($model, $defaultValue) {
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    }
    )
    
          
              ],
          [
            'attribute' => 'taken_by',
            'value' => function ($model) {                      
        return $model->facultyxBy->emp_first_name.' '.$model->facultyxBy->emp_middle_name.' '.$model->facultyxBy->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\academics\models\Floormanagerol::find()->joinWith('facultyxBy')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'taken_by', 
function($model, $defaultValue) {
        return $model->facultyxBy->emp_first_name.' '.$model->facultyxBy->emp_middle_name.' '.$model->facultyxBy->emp_last_name;
    }
    )
              ],
          
          'late_to_class',
          'early_from_class',
          'remarks',
           [
            'label' => Yii::t('academics','Floor Manager'),
            'attribute' => 'created_by',
            'value' => function ($model) {                      
        return $model->facultyxxBy->emp_first_name.' '.$model->facultyxxBy->emp_middle_name.' '.$model->facultyxxBy->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\academics\models\Floormanagerol::find()->joinWith('facultyxxBy')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'created_by', 
function($model, $defaultValue) {
        return $model->facultyxxBy->emp_first_name.' '.$model->facultyxxBy->emp_middle_name.' '.$model->facultyxxBy->emp_last_name;
    }
    )
              ],
'teacher_camera',
'student_camera',
          
      [
         'class' => 'app\components\CustomActionColumn', 'template' => '{makeok}','buttons'=> [
                
                'makeok'=> 
				    function($url,$model) {
if (Yii::$app->user->can('/academics/floormanager/makeok') AND $model->created_by==Yii::$app->getid->getId() AND $model->class_date==date('Y-m-d')) {


                    return Html::a( '<span class="glyphicon glyphicon-remove text-white" style="color:red;"></span>', $url,['class' => 'btn-sm btn btn-danger', 'data-pjax' => '0']);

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
