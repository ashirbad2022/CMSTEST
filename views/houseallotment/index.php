<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('mentor', 'House Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Academics'), 'url' => ['default/index']];

?>
 
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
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
     <div class="mentorallotment-index">
      
 <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'stu_master_id',
            [
          'label' => Yii::t('mentor', 'Course'),
          'attribute' => 'stu_master_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
              ],
            [
          'label' => Yii::t('mentor', 'Batch'),
          'attribute' => 'stu_master_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(), 'batch_id', 'batch_name', 'batchCourse.course_name')
            ],
            [
          'label' => Yii::t('mentor', 'Section'),
          'attribute' => 'stu_master_section_id',
          'value' => 'onlyifsectionBy.section_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Section::find()->where(['is_status' => 0])->all(), 'section_id', 'section_name', 'sectionBatch.batch_name'),
            ],
            
[
         'class'=>'kartik\grid\EditableColumn',
          'label' => Yii::t('mentor', 'House'),
          'attribute' => 'student_master_house_id',
          'value' => 'onlyifhouseBy.house_name',
          'filter' => ArrayHelper::map(\app\modules\academics\models\HouseDefined::find()->all(), 'id', 'house_name'),
    
    'editableOptions'=>[
        'header'=>'House',
        'formOptions' => ['action' => ['sectionupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\academics\models\HouseDefined::find()->orderBy(['(house_name)' => SORT_ASC])->all(), 'id', 'house_name'),
        
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select --'],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
],
           [
          'label' => Yii::t('mentor', 'Group'),
          'attribute' => 'grop',
          'value' => function($model){
          if($model->grop==0){return 'No Grouping';}
              else
              return "Gr-".$model->grop;
          },
          'filter' => ArrayHelper::map(app\modules\course\models\Section::find()->where(['is_status' => 0])->all(), 'section_id', 'section_name', 'sectionBatch.batch_name'),
            ],   
             
              

               [
          'label' => Yii::t('mentor', 'Honors'),
          'attribute' => 'honors',
          'value' => 'honors',
          'filter' => ArrayHelper::map(\app\modules\student\models\StuMaster::find()->all(), 'honors', 'honors')
              ],
               [
          'label' => Yii::t('mentor', 'Minor'),
          'attribute' => 'minor',
          'value' => 'minor',
          'filter' => ArrayHelper::map(\app\modules\student\models\StuMaster::find()->all(), 'minor', 'minor')
              ],
            
             [
          'label' => Yii::t('mentor', 'Registration No.'),
          'attribute' => 'stu_reg',
          'value' => function ($model) {                      
        return $model->studentBy->stu_unique_id;
    },
        //'filter' => ArrayHelper::map(\app\modules\student\models\StuInfo::find()->joinWith('stuMasters')->orderBy(['(stu_unique_id)' => SORT_ASC])->all(), 'stu_info_id', 
//function($model, $defaultValue) {
  //      return $model['stu_unique_id'];
    //})
          
              ],

            [
          'label' => Yii::t('mentor', 'Student Name'),
          'attribute' => 'stu_name',
          'value' => function ($model) {                      
        return $model->studentBy->stu_first_name.' '.$model->studentBy->stu_middle_name.' '.$model->studentBy->stu_last_name;
    },
        //'filter' => ArrayHelper::map(\app\modules\student\models\StuInfo::find()->joinWith('stuMasters')->orderBy(['(stu_first_name)' => SORT_ASC])->all(), 'stu_info_id', 
//function($model, $defaultValue) {
  //      return $model['stu_first_name'].' '.$model['stu_middle_name'].' '.$model['stu_last_name'];
   // })
          
              ],
'att_serial',
             
            
       

            ['class' => 'yii\grid\ActionColumn','template'=>''],
        ],
    ]); ?>
    
       
       </div>
     </div>
  </div>
</div>

