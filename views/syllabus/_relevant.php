<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
use kartik\widgets\Select2;
use app\modules\academics\models\Classroom;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Relevant Theory and Laboraty Subjects for Current Semester');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Syllabus')];
$this->params['breadcrumbs'][] = $this->title;




?>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('subjects', 'Relevant Theory and Laboraty Subjects for Current Semester') ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
    
    </div>
    <div class="col-xs-4 left-padding">
    <?php if(Yii::$app->user->can("/export-data/export-to-pdf")) { ?>
        <?= Html::a(Yii::t('course', 'PDF'), ['/export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
    <?php } ?>
    </div>
    <div class="col-xs-4 left-padding">
    <?php if(Yii::$app->user->can("/export-data/export-excel")) { ?>
        <?= Html::a(Yii::t('course', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
    <?php } ?>
    </div>
  </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
    <div class="subjects-index">
    <?php $visible = Yii::$app->user->can("/course/subjects/create") ? true : false; ?>
    <?php
    \yii\widgets\Pjax::begin(
        [
        'id' => 'subject-id',
        'enablePushState'=>false,
        'enableReplaceState' =>false,
        ]
    ); ?>
        <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            ['label'=>'Subject Type',
            'attribute'=>'subject_type',
            'filter'=>['T'=>'Theory','L'=>'Lab','H'=>'Honors','M'=>'Minor','V'=>'Value Added'],
            ],
             ['label'=>'subject_name Type',
            'attribute'=>'subject_name',
            'value'=>function($model)
            {
                return $model->subject_name." (".$model->subject_code.")";
            }
            ],
            
            
        

  [
    'class'=>'kartik\grid\EditableColumn',
    'label'=>'Relevant to current Semester?',
    'attribute'=>'is_relevant',
    'format' => 'raw',
    'value' => function($model){
        if($model->is_relevant=='0')
        {return '<span class="label label-success">YES</span>';}
        else
        return '<span class="label label-danger">No</span>';
    }
        ,
    'filter' => ['0'=>'Yes','1'=>'No'],
    'editableOptions'=>[
        'header'=>'Relevant?',
        'formOptions' => ['action' => ['relevantsetup']],
        'asPopover' => true,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => ['0'=>'Yes','1'=>'No'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
        'displayValueConfig'=> [
        '1' => '<span class="label label-danger">No</span>',
        '0' => '<span class="label label-success">YES</span>',
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'15%',
   
],

  
            [
            'class' => 'app\components\CustomActionColumn', 'template'=>'',
            'visible' => $visible,
            ],
        ],
        ]); ?>
    <?php \yii\widgets\Pjax::end(); ?>
       </div>
     </div>
   </div>
</div>
