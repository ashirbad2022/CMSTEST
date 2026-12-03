<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use wbraganca\dynamicform\DynamicFormWidget;
use kartik\widgets\FileInput;
use yii\jui\JuiAsset;
use yii\web\JsExpression;
use app\modules\academics\models\UniversitySubjects;
use kartik\widgets\Select2;

$datah = ArrayHelper::map(UniversitySubjects::find()->asArray()->all(), 'subject_code', 'subject_code');
  foreach($datah as $dh)
    $hobbyss[]=$dh;
    
/* @var $this yii\web\View */
/* @var $modelCustomer app\modules\yii2extensions\models\Customer */
/* @var $modelsAddress app\modules\yii2extensions\models\Address */

$js = '
jQuery(".dynamicform_wrapper").on("afterInsert", function(e, item) {
    jQuery(".dynamicform_wrapper .panel-title-address").each(function(ij) {
        jQuery(this).html("Date/Time: " + (ij + 1))
    });
});

jQuery(".dynamicform_wrapper").on("afterDelete", function(e) {
    jQuery(".dynamicform_wrapper .panel-title-address").each(function(ij) {
        jQuery(this).html("Date/Time: " + (ij + 1))
    });
});
';

$this->registerJs($js);

$this->registerJs(' 
$(function () {
    $(".dynamicform_wrapper").on("afterInsert", function(e, item) {
        $( ".date_required" ).each(function() {
           $( this ).datepicker({
              dateFormat : "dd-mm-yy",
              yearRange : "1925:+0",
              maxDate : "",
              changeMonth: true,
              changeYear: true
           });
      });          
    });
});
$(function () {
    $(".dynamicform_wrapper").on("afterDelete", function(e, item) {
        $( ".date_required" ).each(function() {
           $( this ).removeClass("hasDatepicker").datepicker({
              dateFormat : "dd-mm-yy",
              yearRange : "1925:+0",
              maxDate : "",
              changeMonth: true,
              changeYear: true
           });
      });          
    });
});
');
?>

<div class="customer-form">

    <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
    <div class="row">
        <div class="col-sm-4">
          
                <?= $form->field($modelCustomer, 'batch_name',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\course\models\Batches::find()->orderBy(['batch_id'=>SORT_DESC])->all(),'batch_id','batch_name','batchCourse.course_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Batch ---'),
                   
                ])->label('Batch'); ?>
        </div>
        <div class="col-sm-2">
           
            <?= $form->field($modelCustomer, 'semester',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array(''=>'-','1'=>'1ST','2'=>'2ND','3'=>'3RD','4'=>'4TH','5'=>'5TH','6'=>'6TH','7'=>'7TH','8'=>'8TH'),array('size'=>1))->label('For Semester'); ?>
        </div>
        </div>
      

    <div class="padding-v-md">
        <div class="line line-dashed"></div>
    </div>
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.container-items', // required: css class selector
        'widgetItem' => '.item', // required: css class
        'limit' => 50, // the maximum times, an element can be cloned (default 999)
        'min' => 1, // 0 or 1 (default 1)
        'insertButton' => '.add-item', // css class
        'deleteButton' => '.remove-item', // css class
        'model' => $modelsAddress[0],
        'formId' => 'dynamic-form',
        'formFields' => [
            'section_name',
            'paper_code',
            'paper_name',
            'exam_date',
            'sitting',
            'xamtime',
            ],
    ]); ?>
    <div class="panel panel-default">
        <div class="panel-heading">
            <i class="fa fa-cart-plus"></i> Branch/Subject and Other Configuration
            <button type="button" class="pull-right add-item btn btn-success btn-xs"><i class="fa fa-plus"></i> Add Section/House</button>
            <div class="clearfix"></div>
        </div>
        <div class="panel-body container-items"><!-- widgetContainer -->
            <?php foreach ($modelsAddress as $ij => $modelAddress): ?>
                <div class="item panel panel-default"><!-- widgetBody -->
                    <div class="panel-heading">
                        <span class="panel-title-address">Section/House: <?= ($ij + 1) ?></span>
                        <button type="button" class="pull-right remove-item btn btn-danger btn-xs"><i class="fa fa-minus"></i></button>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-body">
                        

                        <div class="row">
                            <div class="col-sm-4">
                                <?php
                                
                            // necessary for update action.
                            if (!$modelAddress->isNewRecord) {
                                echo Html::activeHiddenInput($modelAddress, "[{$ij}]id");
                            }
                        ?>
                        
                        <?php
                        
                    $data= ArrayHelper::map(\app\modules\academics\models\TimetablemasterAdmitcard::find()->andWhere(['or',['admit_card'=>'Y'],['is_status'=>0]])->all(), function($model){if($model->tt_section_house_type=='S')
              return 'S'.$model->tt_section_house_id;
              else 
              return 'H'.$model->tt_section_house_id;
          },function($model){if($model->tt_section_house_type=='S')
              return $model->onlyifsectionBy->section_name;
               else 
               return $model->onlyifhouseBy->section_name;
          },function($model){if($model->tt_section_house_type=='S')
              return "Section";
              else 
              return "House";
          });
                    
                    echo $form->field($modelAddress, "[{$ij}]section_name")->widget(Select2::classname(), [
    'data' => $data,
    'language' => 'en',
    'options' => ['placeholder' => 'Select Section ...','value' =>$modelAddress->s_type.''.$modelAddress->section_name],
    'pluginOptions' => [
        'allowClear' => true
    ],
])->label('Section/House Name');
                        ?>
                         
                            </div>
                            
                             <div class="col-sm-4">
                            
                             <?= $form->field($modelAddress, "[{$ij}]exam_date")->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$modelAddress,
            'attribute'=>"[{$ij}]exam_date", 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,
                'minDate' => '-0d',
                'maxDate' => '',
                ],
                'options'=>[
            'class'=>'form-control date_required',
                     ],])->label('Last Date of Applying') ?>   
                     </div>
                     
                      <div class="col-sm-4">
                              <?= $form->field($modelAddress, "[{$ij}]amountrestriction")->textInput()->label('Must Have Paid (% of Dues)') ?>
                            </div>
                          
                            
                          </div>
                          <div class="row">
                           
                              
                              <div class="col-sm-12">
                                  <?= $form->field($modelAddress, "[{$ij}]paper_code")->widget(Select2::classname(),[
     //'name' => 'stu_hobbies[]',
      'options' => ['placeholder' => ''],
      'pluginOptions' => [
        'tags' => $hobbyss,
        'maximumInputLength' => 10,
        'multiple' => true
      ],
    ])->label('Select Papers'); 
    ?>
                              
                            </div>    
                          
                           
                            
                           
                            
                        </div><!-- end:row -->

                       
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
      
    </div>
    
    <?php DynamicFormWidget::end(); ?>
   

   




   
   

    <div class="form-group">
        <?= Html::submitButton($modelAddress->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('course', 'Back'), ['index'], ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

