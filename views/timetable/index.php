<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Manage Timetable');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
 <?php if($model->isNewRecord) 
    echo $this->render('create', ['model' => $model]); 
    
   else
    echo $this->render('update', ['model' => $model]);  
?>
<div class="col-xs-12">
  <div class="col-lg-9 col-sm-9 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    Section/House and Semester List</h3></div>
      <div class="col-lg-3 col-sm-3 col-xs-12 no-padding" style="padding-top: 20px !important;">

      <div class="col-xs-6 left-padding">
        <?= Html::a(Yii::t('academics', 'PDF'), ['export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
      </div>
       <div class="col-xs-6 left-padding">
        <?= Html::a(Yii::t('academics', 'EXCEL'), ['export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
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
          ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'tt_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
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
          'starttime',
          'endtime',
          'lunch_time_start',
          'lunch_time_end',
          ['label' => Yii::t('academics', 'Hobby Class On'),
          'attribute' => 'hobby_day',
          'value' => function ($model){
            if ($model->hobby_day=='0'){return '';}
            if ($model->hobby_day=='1'){return 'Monday';}
            if ($model->hobby_day=='2'){return 'Tuesday';}
            if ($model->hobby_day=='3'){return 'Wednesday';}
            if ($model->hobby_day=='4'){return 'Thursday';}
            if ($model->hobby_day=='5'){return 'Friday';}
            if ($model->hobby_day=='6'){return 'saturday';}
            else {return '';}
          },
          'filter' => '',
          ],
          'hobby_time_start',
          'hobby_time_end',
          [
    'class'=>'kartik\grid\EditableColumn',
    'label'=>'Display to Floor Manager',
    'attribute'=>'report_send',
    'format' => 'raw',
    'value' => function($model){
        if($model->report_send=='0')
        {return '<font color="green">Yes</font>';}
        else
        return '<font color="red">No</font>';
    }
        ,
    'filter' => ['0'=>'Yes','2'=>'No'],
    'editableOptions'=>[
        'header'=>'Display to Floor Manager',
        'formOptions' => ['action' => ['displaytofloormanager']],
        'asPopover' => true,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => ['0'=>'Yes','2'=>'No'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
        'displayValueConfig'=> [
        '2' => '<font color="red">No</font>',
        '0' => '<font color="green">Yes</font>',
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'15%',
   
],

          
        [
         'class' => 'yii\grid\ActionColumn', 'template'=>'{update}',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
