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

$this->title = Yii::t('academics', 'Manage Preferred Lab Rooms');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Syllabus')];
$this->params['breadcrumbs'][] = $this->title;



$data = ArrayHelper::map(Classroom::find()->andWhere(['room_type'=>'Lab'])->asArray()->orderBy(['room_no'=>SORT_ASC])->all(), 'room_no', function($model){return $model['room_no']."(".$model['room_desc'].")";});
	foreach($data as $d)
		$langss[]=$d;
		
?>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('subjects', 'Manage Preferred Lab Rooms') ?></h3></div>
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
            'subject_name',
            
            [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'labroom',
    //'format' => 'raw',
    'value' => 'labroom',
    'editableOptions'=>function($model, $key, $index) use ($langss) {
        return [
          'header'=>'Room No.',
        'formOptions' => ['action' => ['roomupdate']],
        'asPopover' => false,
        'inputType'=>Editable::INPUT_SELECT2,
           'options' => [
                'attribute'=>'labroom',
                //'data' => $langss, 
                'options' => [
                    'multiple' => true,
                ],                    
                'pluginOptions' => [
                    'tags' => $langss,
                ],
            ], 

			];
    },

    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'40%',
   
],

  
            
            //[
            //'class' => '\pheme\grid\ToggleColumn',
            //'contentOptions' => ['class' => 'text-center'],
            //'attribute'=>'is_status',
            //'enableAjax' => false,
            //'filter'=>['0'=>'Active', '1'=>'Inactive']
            //],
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
