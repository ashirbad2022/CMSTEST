<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\employee\models\EmpDepartment;
use app\modules\employee\models\EmpInfo;
use yii\helpers\Url;
use yii\widgets\Pjax;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\employee\models\EmpMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('emp', 'Employee Slot Preferrence');
$this->params['breadcrumbs'][] = ['label' => Yii::t('emp', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

$info = new EmpInfo();
?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
	<?php echo $this->title ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-4 left-padding">
	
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
	
<div class="emp-master-index">

 <?php Pjax::begin([ 'enablePushState' => false ]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
	'summary'=>'',
	

        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
		[
			'label' => Yii::t('emp', 'Employee ID'),
			'attribute' => 'emp_unique_id',
			'value' => 'empMasterEmpInfo.emp_unique_id',
			'contentOptions' => function($model, $key, $index, $grid){
    if($model->is_status==2){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
 	        ],
 	        [
			'label' => Yii::t('emp', 'Employee Code'),
			'attribute' => 'emp_master_user_id',
			'value' => 'emp_master_user_id',
			'contentOptions' => function($model, $key, $index, $grid){
    if($model->is_status==2){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
 	        ],
		[
			'label' => Yii::t('emp', 'First Name'),
			'attribute' => 'emp_first_name',
			'value' => 'empMasterEmpInfo.emp_first_name',
			'contentOptions' => function($model, $key, $index, $grid){
    if($model->is_status==2){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
 	        ],
		[
			'label' => Yii::t('emp', 'Middle Name'),
			'attribute' => 'emp_middle_name',
			'value' => 'empMasterEmpInfo.emp_middle_name',
			'contentOptions' => function($model, $key, $index, $grid){
    if($model->is_status==2){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
 	        ],
		[
			'label' => Yii::t('emp', 'Last Name'),
			'attribute' => 'emp_last_name',
			'value' => 'empMasterEmpInfo.emp_last_name',
			'contentOptions' => function($model, $key, $index, $grid){
    if($model->is_status==2){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
 	        ],
		[
			'label' => Yii::t('emp', 'Department'),
			'attribute' => 'emp_master_department_id',
			'value' => 'empMasterDepartment.emp_department_name',
			'contentOptions' => function($model, $key, $index, $grid){
    if($model->is_status==2){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
			'filter' =>ArrayHelper::map(app\modules\employee\models\EmpDepartment::find()->where(['is_status' => 0 ])->all(),'emp_department_id','emp_department_name')
                ],	
		[
			'label' => Yii::t('emp', 'Designation'),
			'attribute' => 'emp_master_designation_id',
			'value' => 'empMasterDesignation.emp_designation_name',
			'contentOptions' => function($model, $key, $index, $grid){
    if($model->is_status==2){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
			'filter' => ArrayHelper::map(app\modules\employee\models\EmpDesignation::find()->where(['is_status' => 0 ])->all(),'emp_designation_id','emp_designation_name')
	
                ],
		[
			'label' => Yii::t('emp', 'Category'),
			'attribute' => 'emp_master_category_id',
			'value' => 'empMasterCategory.emp_category_name',
			'contentOptions' => function($model, $key, $index, $grid){
    if($model->is_status==2){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
			'filter' => ArrayHelper::map(app\modules\employee\models\EmpCategory::find()->where(['is_status' => 0 ])->all(),'emp_category_id','emp_category_name')
	
                ],	
                
                
                 [
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'preferred_slot',
    			'contentOptions' => function($model, $key, $index, $grid){
    if($model->preferred_slot==0){
        return ['style' => 'background-color:#FCE7CB'];
    }
    else{
        return [];
      }
    
},
    'format' => 'raw',
    'value' => function ($model)
    {
        if($model->preferred_slot=='1')
         {
          return '<span class="label label-success">Slot-1</span>';
        }
        if($model->preferred_slot=='2')
         {
          return '<span class="label label-success">Slot-2</span>';
        }
        if($model->preferred_slot=='0')
        {
            return '<span class="label label-warning">-</span>';
        }
       
    },  
    'filter'=>[1 => 'Slot-1', 2 => 'Slot-2', 0 => '-'],
    'editableOptions'=>[
        'header'=>'Preferred Slot',
        'formOptions' => ['action' => ['empslotupdate']],
        'asPopover' => false,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => [1 => 'Slot-1', 2 => 'Slot-2', 0 => '-'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
        'displayValueConfig'=> [
        '1' => '<span class="label label-success">Slot-1</span>',
        '2' => '<span class="label label-success">Slot-2</span>',
        '0' => '<span class="label label-warning">-</span>',
        
        
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'20%',
   
],


  
		[
		    'class' => 'yii\grid\ActionColumn',
			'template' => '',
		
		],
	],
    ]); ?>
   <?php Pjax::end(); ?>
</div></div></div></div>
