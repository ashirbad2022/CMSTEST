<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
use kartik\widgets\Select2;
use app\modules\academics\models\Classroom;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Manage Preferred Class Rooms');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Syllabus')];
$this->params['breadcrumbs'][] = $this->title;


$data = ArrayHelper::map(Classroom::find()->andWhere(['room_type'=>'Theory'])->asArray()->orderBy(['room_no'=>SORT_ASC])->all(), 'room_no','room_no');
	foreach($data as $d)
		$langss[]=$d;
?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    Manage Preferred Class Rooms</h3></div>
      <div class="col-lg-2 col-sm-2 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-2 left-padding edusecArLangHide">
       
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
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
              ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'tt_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
          
            
            'tt_semester',
            //'shst_section_house_type',
         
          
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'tt_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ArrayHelper::map(\app\modules\academics\models\Timetablemaster::find()->all(), function($model){if($model->tt_section_house_type=='S')
              return $model->tt_section_house_id;
              else 
              return $model->tt_section_house_id;
          },function($model){if($model->tt_section_house_type=='S')
              return $model->onlyifsectionBy->section_name;
               else 
               return $model->onlyifhouseBy->section_name;
          },function($model){if($model->tt_section_house_type=='S')
              return "Section";
              else 
              return "House";
          })
          
         // 'filter' => ''
          ],
         
           [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'classrooms',
    //'format' => 'raw',
    'value' => 'classrooms',
    'editableOptions'=>function($model, $key, $index) use ($langss) {
        return [
          'header'=>'Room No.',
        'formOptions' => ['action' => ['roomupdate']],
        'asPopover' => true,
        'inputType'=>Editable::INPUT_SELECT2,
           'options' => [
                'attribute'=>'classrooms',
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
          

          
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
