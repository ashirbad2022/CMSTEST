<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('mentor', 'Serial Number/Section/Group Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Academics'), 'url' => ['default/index']];

?>
 
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      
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
    'label' => Yii::t('mentor', 'Branch'),
    'attribute' => 'stu_master_branch_id',

    'value' => function ($model) {
        return Yii::$app->db->createCommand("
            SELECT section_master_name
            FROM section_master
            WHERE section_master_id = :branchId
              AND is_status = 0
            LIMIT 1
        ")
        ->bindValue(':branchId', $model->stu_master_branch_id)
        ->queryScalar();
    },

    'filter' => ArrayHelper::map(
        Yii::$app->db->createCommand("
            SELECT section_master_id, section_master_name
            FROM section_master
            WHERE is_status = 0
            ORDER BY section_master_name ASC
        ")->queryAll(),
        'section_master_id',
        'section_master_name'
    ),

    'filterInputOptions' => [
        'class' => 'form-control',
        'prompt' => 'All Branches',
    ],
],
             [
         'class'=>'kartik\grid\EditableColumn',
          'label' => Yii::t('mentor', 'Section'),
          'attribute' => 'stu_master_section_id',
          'value' => 'onlyifsectionBy.section_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Section::find()->where(['is_status' => 0])->all(), 'section_id', 'section_name', 'sectionBatch.batch_name'),
    
    'editableOptions'=>[
        'header'=>'Section',
        'formOptions' => ['action' => ['sectionupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\course\models\SectionDefined::find()->orderBy(['(section_name)' => SORT_ASC])->all(), 'sid', 'section_name'),
        
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select --'],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
],

 [
          'label' => Yii::t('mentor', 'House'),
          'attribute' => 'student_master_house_id',
          'value' => 'onlyifhouseBy.house_name',
          'filter' => ArrayHelper::map(\app\modules\academics\models\HouseDefined::find()->all(), 'id', 'section_name'),
            ],
            

              
             
               [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'grop',
    'format' => 'raw',
    'value' => 'grop',
        'filter' => ArrayHelper::map(\app\modules\student\models\StuMaster::find()->all(), 'grop', function($model, $defaultValue) {
        return 'GR-'.$model['grop'];
            }),
    'editableOptions'=>[
        'header'=>'Group',
        'formOptions' => ['action' => ['groupupdate']],
        'asPopover' => true,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => [1 => 'Gr-1', 2 => 'Gr-2', 3 => 'Gr-3', 0 => 'No Group'],
        'options' => ['class'=>'form-control', 'placeholder'=>'Group...'],
        'displayValueConfig'=> [
        '1' => 'Gr-1',
        '2' => 'Gr-2',
        '3' => 'Gr-3',
        '0' => 'No Group',
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'15%',
   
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

              [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'att_serial',
    //'format' => 'raw',
    'value' => 'att_serial',
    'editableOptions'=>[
        'header'=>'Attendance Serial No',
        'formOptions' => ['action' => ['mentorupdate']],
        'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'options' => ['class'=>'form-control', 'placeholder'=>'Serial No...']
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
   
],
            
       

            ['class' => 'yii\grid\ActionColumn','template'=>''],
        ],
    ]); ?>
    
       
       </div>
     </div>
  </div>
</div>

