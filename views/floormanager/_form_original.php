<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\widgets\TimePicker;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="floormanager-form">
  <?php
    if($this->context->action->id == 'update')
        $action = ['update', 'id'=>$_REQUEST['id']];
    else
        $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'floormanager-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-2">
     <?= $form->field($model, 'fm_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'fm_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,],
                'options'=>[
            'class'=>'form-control',
                     ],]) ?> 
     
    </div>
    <div class="col-sm-2">
      <?= $form->field($model, 'fm_classstarttime')->widget(TimePicker::classname(), []); ?>
    </div>
    <div class="col-sm-2">
     <?= $form->field($model, 'fm_classendtime')->widget(TimePicker::classname(), []); ?>
    </div>
    <div class="col-sm-2">
    <?= $form->field($model, 'fm_course_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),'course_id','course_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Course ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadbatchsemhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'fm_batch_id').'" ).html( data );
                            }
                        );
                    '    
                ]); ?>
    </div>
    <div class="col-sm-2">
    <?= $form->field($model, 'fm_batch_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([],
        [
                    'prompt'=>Yii::t('academics', '--- Select (Batch/Semester) ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsectionhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'fm_section_house_id').'" ).html( data );
                            }
                        );'    
                ]); ?>

      
    </div>
  
    <div class="col-sm-2">
    
      <?= $form->field($model, 'fm_section_house_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([],
        [
                    'prompt'=>Yii::t('academics', '--- Select Section/House ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsectionhousebatchsubjects').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'fm_subject_id').'" ).html( data );
                            }
                        );'    
                ]); ?>

    </div>
    <div class="col-sm-2">
        <?= $form->field($model, 'fm_subject_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([],
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'fm_actual_teacher_id').'" ).html( data );
                            }
                        ),
                        $.get( "'.Url::toRoute('dependent/acadsubjecttype').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'fm_student_group').'" ).html( data );
                            }
                        );
                    '    
                ]); ?>
    </div>
    <div class="col-sm-2">
    <?= $form->field($model, 'fm_actual_teacher_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Select Teacher -')]); ?>
    </div>
   <div class="col-sm-2">
    <?= $form->field($model, 'fm_student_group',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Group -')]); ?>
    </div>
     <div class="col-sm-2">
     <?= $form->field($model, 'fm_teacher_type',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('M'=>'Main Faculty','C'=>'Co Faculty','T'=>'Teaching Assistant','L'=>'Lab Assistant'),array('prompt'=>'Select','size'=>1)); ?>
    </div>
    <div class="col-sm-2">
    <?= $form->field($model, 'fm_is_actual_teacher_absent',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('0'=>'Present','1'=>'Absent'),array('size'=>1)); ?>
    </div>
    <div class="col-sm-2">
       <?= $form->field($model, 'fm_actual_teacher_absent_type')->textInput() ?>
    </div>
    <div class="col-sm-2">
       <?= $form->field($model, 'fm_substitute_teacher_id')->textInput() ?>
    </div>
    
    <div class="col-sm-2">
       <?= $form->field($model, 'abnormality_remarks')->textInput(['maxlength' => 500]) ?>
    </div>
    <div class="col-sm-2">
       <?= $form->field($model, 'late_coming')->textInput() ?>
    </div>
    <div class="col-sm-2">
       <?= $form->field($model, 'over_time')->textInput() ?>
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



