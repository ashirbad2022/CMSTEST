<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Examination Duty Allotment Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

Modal::begin([
    'header' => 'Use this form to submit the reason if any for which you are unable to perform this examination duty...',
    'id'=>'qModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-danger').click(function(e){
       e.preventDefault();      
       $('#qModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

?>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
        
      </div>
       <div class="col-xs-4 left-padding">
       
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="courseoutcome-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
        ['label' => Yii::t('mentor', 'Date of Exam'),
          'attribute' => 'date_exam',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->date_exam));
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'date_exam',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'date_exam',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],
        ['label' => Yii::t('academics', 'From'),
          'attribute' => 'timefrom',
          ],
        ['label' => Yii::t('academics', 'To'),
          'attribute' => 'timeto',
          ],
          [
    'label' => Yii::t('academics', 'Duty Category'),
    'attribute' => 'duty_type',
    'filter' => [
        'Invigilation' => 'Invigilation',
        'Frisking'     => 'Frisking',
        'Squad'        => 'Squad',
        'Reliever'     => 'Reliever',
        'Modular'     => 'Modular',
    ],
    'value' => function ($model) {
        return $model->duty_type ?: '-';
    },
],
[
    'label' => Yii::t('academics', 'Duty Duration'),
    'attribute' => 'duty_duration',
    'filter' => [
        '3 Hours'   => '3 Hours',
        '1.5 Hours' => '1.5 Hours',
        '1 Hour'    => '1 Hour',
    ],
    'value' => function ($model) {
        return $model->duty_duration ?: '-';
    },
],
         [
            'label' => Yii::t('academics','Faculty Alotted'),
            'attribute' => 'alloted_to',
            'value' => function ($model) {                      
        return $model->createdToEmployee->emp_first_name.' '.$model->createdToEmployee->emp_middle_name.' '.$model->createdToEmployee->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
              ],
              
              [   'label'=>'Remarks',  
                  'format'=>'raw',
                  'value'=>function($model)
              {
                  if(isset(app\modules\academics\models\DeniedExamduty::findOne(['master_id'=>$model->id])->id))
            {
             return Html::a(Yii::t('course', '<i class="fa fa-comments-o"></i>'), ['examduty-related', 'id' => $model->id], ['class' => 'btn btn-block btn-warning']);   
            }
                  else if(strtotime($model->date_exam)>=strtotime(date('Y-m-d')))
                  {
                      if(Yii::$app->user->can('/academics/default/exam-duties-all'))
        {
          return '';  
        }
        else
        {
            if(isset(app\modules\academics\models\DeniedExamduty::findOne(['master_id'=>$model->id])->id))
            {
             return Html::a(Yii::t('course', '<i class="fa fa-comments-o"></i>'), ['examduty-related', 'id' => $model->id], ['class' => 'btn btn-block btn-warning']);   
            }
            else
            {
                  return Html::a(Yii::t('course', '<i class="fa fa-warning"></i>&nbsp;Any issues?'), ['deny-examduty', 'id' => $model->id], ['class' => 'btn btn-block btn-danger', 'data-pjax' => '0']);
            }
        }
                  }
                  else
                  {
                      return '';
                  }
              }
                  ],
                  
                   [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'status',
    'format' => 'raw',
    'readonly'=>function($model){
                       return Yii::$app->user->can('/academics/default/attendanceupdate') ? false:true; },
    'value' => function ($model)
    {
            
        if($model->status=='3')
        {
            return '<i class="fa fa-check-square" style="font-size:24px; color:green;"></i>';
        }
        else if($model->status=='2')
        {
            return '<i class="fa fa-square" style="font-size:24px; color:red;"></i>';
        }
        else
        {
         return '<i class="fa fa fa-circle" style="font-size:24px; color:#cccccc;"></i>';   
        }
    },
    'filter'=>[0 => 'Alloted', 1 => 'Exempted', 3 => 'Present', 2 => 'Absent'],
    'editableOptions'=>[
        'header'=>'Attendance',
        'formOptions' => ['action' => ['attendanceupdate']],
        'asPopover' => false,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => [0 => 'Alloted', 1 => 'Exempted', 3 => 'Present', 2 => 'Absent'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
        'displayValueConfig'=> [
        '0' => '<i class="fa fa fa-circle" style="font-size:24px; color:#cccccc;"></i>', 
        '1' => '<i class="fa fa fa-circle" style="font-size:24px; color:#cccccc;"></i>', 
        '3' => '<i class="fa fa-check-square" style="font-size:24px; color:green;"></i>',
        '2' => '<i class="fa fa-square" style="font-size:24px; color:red;"></i>',
        
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'20%',
   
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
