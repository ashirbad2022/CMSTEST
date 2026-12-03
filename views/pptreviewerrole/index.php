<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('mentor', 'PPT Reviewer Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'PPT Reviewer Allotment'), 'url' => ['default/index']];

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
          'label' => Yii::t('mentor', 'Subject'),
          'attribute' => 'subjectteacher_subject_id',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
              ],
            [
          'label' => Yii::t('mentor', 'Faculty'),
          'attribute' => 'subjectteacher_employee_id',
          'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
        'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
            ],
             

              [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'ppt_reviewer',
    'format' => 'raw',
    'value' => function ($model) {                      
        return $model->facultyreviewerBy ? $model->facultyreviewerBy->emp_first_name.' '.$model->facultyreviewerBy->emp_middle_name.' '.$model->facultyreviewerBy->emp_last_name : '<p><font style="background-color:#FF0000;">???</font></p>';

        },
        'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
    'editableOptions'=>[
        'header'=>'PPT Reviewer Name',
        'formOptions' => ['action' => ['pptreviewerupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select Reviewer --'],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
],
            
          

            ['class' => 'yii\grid\ActionColumn','template'=>''],
        ],
    ]); ?>
    
       
       </div>
     </div>
  </div>
</div>

