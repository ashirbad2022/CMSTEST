<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\editable\Editable;
use kartik\select2\Select2;
use app\modules\academics\models\SubjectClass;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Improvement Examination Setting');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="sectionhousesubjectteacher-form">
  
    
    <?php $form = ActiveForm::begin([
            'id' => 'sectionhousesubjectteacher-form',
            'action' => ['createimprovementexam'],
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-2">
       <?= $form->field($model, 'course_name',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),'course_id','course_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadbatchsemhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'batch_name').'" ).html( data );
                            }
                        );
                    '    
                ])->label('Course'); ?>
    </div>
     <div class="col-sm-3">
        <?= $form->field($model, 'batch_name',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([],
        [
                    'prompt'=>Yii::t('academics', '--- Select (Batch/Semester) ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/examdetails').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'subj_name').'" ).html( data );
                            }
                        );'    
                ])->label('Batch/Semester'); ?>

    </div>
    <div class="col-sm-7">
        
    <?= $form->field($model, 'subj_name',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([],
        [
                    'prompt'=>Yii::t('academics', '--- Select Examination ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/examstudentdetails').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'stu_name').'" ).html( data );
                            }
                        );'
                ])->label('Select Examination'); ?>
                
    
    </div>
    
    <div class="col-sm-12">
        
   
                <?php
                $data=[];
            echo $form->field($model, 'stu_name')->widget(Select2::classname(), [
    'data' => $data,
    'options' => [
        'placeholder' => 'Select Student(s) ...',
        'multiple' => true
    ],
    'pluginOptions' => [
        'allowClear' => true,
    ],
])->label('Enroll Student(s)');    
?>
    
    </div>
   
   
    </div>

    <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
    <div class="col-xs-6">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Create') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-6">
    <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
    </div>
     </div>

    <?php ActiveForm::end(); ?>
</div>
  </div>
</div>
<div class="col-xs-12">
  <div class="col-lg-7 col-sm-7 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-5 col-sm-5 col-xs-12 no-padding" style="padding-top: 20px !important;">
   
      <div class="col-xs-3 left-padding">
        
      </div>
       <div class="col-xs-3 left-padding">
       
       </div>
       
       <div class="col-xs-6 left-padding">
        
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="sectionhousesubjectteacher-index">
      

    <?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
          'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
              ['label'=>'Batch',
              'attribute'=>'batch_id',
              'value'=>'batchBy.batch_name'
                  ],
           
           'sem',
            ['label'=>'Subject',
              'attribute'=>'subject_id',
              'value'=>'subjectBy.subject_name'
                  ],
                  ['label'=>'Exam Name',
              'attribute'=>'exam_id',
              'value'=>'examfromExamdefined.exam_name'
                  ],
                  'exam_no',
                  ['attribute'=>'noofstudents',
                  'format'=>'raw',
                    'value'=> function ($model) {
				        return Html::a('<i class="fa fa-user"></i>&nbsp;'.Yii::t('stu', $model->noofstudents), ['viewstudentsforimptest', 's' => $model->subject_id,'b' => $model->batch_id,'e'=>$model->exam_id,'se'=>$model->sem,'en'=>$model->exam_no], ['class' => 'btn-sm btn btn-success', 'id' => 'export-pdf', 'target' => 'blank']);
				    },
                      ],
            
             [
    'class'=>'kartik\grid\EditableColumn',
    'label'=>'Mark to be Entered By',
    'attribute'=>'faculty_assigned',
    'format' => 'raw',
    'value' => function ($model) {                      
        return $model->facultyBy ? $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name : '<p><font style="background-color:#FF0000;">???</font></p>';

        },
        'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
    'editableOptions'=>[
        'header'=>'Mark to be entered by',
        'formOptions' => ['action' => ['mentorupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select Faculty --'],
    ],
      'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
],
            ['label'=>'Created By',
              'attribute'=>'created_by',
              'value'=>function($model)
              {
                  return $model->createdBy->emp_title." ".$model->createdBy->emp_first_name." ".$model->createdBy->emp_middle_name." ".$model->createdBy->emp_last_name;
              }
                  ],
            
            ['label' => Yii::t('mentor', 'Date'),
          'attribute' => 'created_at',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->created_at));
                },
                ],
            
             
           [
    'class'=>'kartik\grid\EditableColumn',
    'label'=>'Action',
    'attribute'=>'is_status',
    'format' => 'raw',
    //'readonly'=>function($model){
      //      $stop_date = new DateTime($model->created_at);
        //    $stop_date->modify('+1 day');
          //  $stop_date=strtotime($stop_date->format('Y-m-d H:i:s'));
            //$current = strtotime(date("Y-m-d H:i:s"));
        //    return $current<=$stop_date ? false:true; },
    'value' => function ($model)
    {
            
        if($model->is_status=='1')
        {
            return '<i class="fa fa-check-square" style="font-size:24px; color:green;"></i>';
        }
        else
        {
            return '<i class="fa fa-square" style="font-size:24px; color:red;"></i>';
        }
    },
    'filter'=>['1'=>'Enabled', '0'=>'Disabled'],
    'editableOptions'=>[
        'header'=>'Action',
        'formOptions' => ['action' => ['attendanceupdate']],
        'asPopover' => false,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => [0 => 'Disable', 1 => 'Enable'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
        'displayValueConfig'=> [
        '1' => '<i class="fa fa-check-square" style="font-size:24px; color:green;"></i>',
        '0' => '<i class="fa fa-square" style="font-size:24px; color:red;"></i>',
        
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


