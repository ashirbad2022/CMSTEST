<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'Assign Evaluator');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>



<div class="col-xs-12">
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?= $this->title ?></h3></div>
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-2 left-padding edusecArLangHide">
	    
	</div>
	<div class="col-xs-4 left-padding edusecArLangHide">
	   
	    
	</div>
	<div class="col-xs-2 left-padding">
	
	</div>
	<div class="col-xs-2 left-padding">
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('hostel', "Back"), ['view'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
  </div>
</div>
 
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	   <?php Pjax::begin(); ?>
	    <?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'summary' => '',
		'columns' => [
		    ['class' => 'yii\grid\SerialColumn'],
		    
		     [
		         'label'=>'Encrypted Code',
		         'attribute'=>'stu_code',
		         'format'=>'raw',
		         'value'=>function($model)
		         {
		             if($model->stu_code==NULL)
		             {
		                 return '<font color="red">ABSENT</font>';
		             }
		             else
		             {
		                 return $model->stu_code;
		             }
		         }
		         ],
		         
		         [
		         'label'=>'Mark Secured',
		        'attribute'=>'mark_secured',
		        'value'=>function($model)
		        {
		            if($model->mark_secured!=NULL)
		            {
		                return $model->mark_secured;
		            }
		            else
		            {
		                return '-';
		            }
		        }
		        ],
		    
		     [
		         'label'=>'Assigned for Evaluation to',
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'faculty_assignedto',
    'format' => 'raw',
    'value' => function ($model) {   
        if($model->stu_code==NULL)
        {
         return '';   
        }
        else
        return $model->facultyBy ? $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name : '<p><i class="fa fa-question-circle" style="color:#FEC2C0"></i></p>';

        },
        'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
    'editableOptions'=>
    function ($model, $key, $index, $widget) {
        if($model->stu_code<>NULL AND $model->mark_secured==NULL)
        {
    return [
        'header'=>'Evaluator Name',
        'formOptions' => ['action' => ['evaluatorupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select Evaluator --'],
    ];
        }
        else
        {
return ['readonly'=> true,];

        }
    },
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
],

		    [
                'class'       => '\kartik\grid\CheckboxColumn',
                'checkboxOptions' => [
                    'class' => 'checkbox-row'
                ],
                'rowSelectedClass' => GridView::TYPE_SUCCESS,
                'header'=>Html::checkbox('selection_all', false, ['class'=>'select-on-check-all', 'value'=>1, 'onclick'=>'$(".kv-row-checkbox").prop("checked", $(this).is(":checked"));']),
    'contentOptions'=>['class'=>'kv-row-select'],
    'content'=>function($model, $key){
        if($model->stu_code==NULL OR $model->mark_secured<>NULL)
        {
        return ''; 
        }
        else
        {
        return Html::checkbox('selection[]', false, ['class'=>'kv-row-checkbox', 'value'=>$key, 'onclick'=>'$(this).closest("tr").toggleClass("danger");', 'disabled'=> isset($model->faculty_assignedto)&&!($model->faculty_assignedto===0)]);
        }
    },
    'hAlign'=>'center',
    'vAlign'=>'middle',
    'hiddenFromExport'=>true,
    'mergeHeader'=>true,
            ],
		    ['class' => 'app\components\CustomActionColumn', 'template' => '',
		    
		    ],
		],
	    ]); ?>
	    <?php Pjax::end(); ?>
        </div>
     </div>
   </div>
</div>
<?php $form = ActiveForm::begin([
			'id' => 'checkbox-form',
			'action'=>['assign'],
    ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-12">
        <?php echo $form->field($model, 'hidden1')->hiddenInput(['value'=> $mister])->label(false);?>
        <?php echo $form->field($model, 'hidden2')->hiddenInput(['value'=> $su_code])->label(false);?>
        
        <?php echo $form->field($model,'faculty_assignedto',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(),'empMastersagain.emp_master_user_id',function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }),
            [
                    'prompt'=> Yii::t('academics', '--- Select Faculty ---'),
                  
                ]       
                )->label('Evaluator'); 
                ?>
    </div>
</div>
<div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
	<div class="col-xs-6">
	    <input id="john" type="hidden" value="" name="user">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('fees', 'Assign') : Yii::t('fees', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info', 'id'=>'btn-success']) ?>
	</div>
	<div class="col-xs-6">
	    <?= Html::a(Yii::t('fees', 'Cancel'), ['view'], ['class' => 'btn btn-default btn-block']); ?>
	</div>
    </div>

    <?php ActiveForm::end(); ?>
    
  
    
<script type="text/javascript">
    $(document).ready(function(){
        $('.btn-success').click(function(){
            var s = $('#w0').yiiGridView('getSelectedRows');
            //alert(s);
            //return false;
       $("#john").val(s);
        });
    });
</script>
