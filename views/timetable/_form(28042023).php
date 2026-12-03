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
<div class="timetable-form">
  <?php
    if($this->context->action->id == 'update')
        $action = ['update', 'id'=>$_REQUEST['id']];
    else
        $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'timetable-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-4">
       <?= $form->field($model, 'tt_course_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),'course_id','course_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Course ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadbatchsemhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'tt_batch_id').'" ).html( data );
                            }
                        );
                    '    
                ]); ?>
    </div>
     <div class="col-sm-4">
        <?= $form->field($model, 'tt_batch_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([],
        [
                    'prompt'=>Yii::t('academics', '--- Select (Batch/Semester) ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/xacadsectionhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'tt_section_house_id').'" ).html( data );
                            }
                        );'    
                ]); ?>

    </div>
    <div class="col-sm-4">
    <?= $form->field($model, 'tt_section_house_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Section/House -')]); ?>
    </div>
   
   
 
</div>

<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-3">
       <?= $form->field($model, 'starttime')->widget(TimePicker::classname(), []); ?>
    </div>
     <div class="col-sm-3">
      <?= $form->field($model, 'endtime')->widget(TimePicker::classname(), []); ?>

    </div>
    <div class="col-sm-3">
   <?= $form->field($model, 'lunch_time_start')->widget(TimePicker::classname(), []); ?>
    </div>
    <div class="col-sm-3">
   <?= $form->field($model, 'lunch_time_end')->widget(TimePicker::classname(), []); ?>
    </div>
   
   
 
</div>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-4">
       <?= $form->field($model, 'hobby_day',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Monday','2'=>'Tuesday','3'=>'Wednesday','4'=>'Thursday','5'=>'Friday','6'=>'Saturday'),array('prompt'=>'Select','size'=>1)); ?>
    </div>
       <div class="col-sm-4">
   <?= $form->field($model, 'hobby_time_start')->widget(TimePicker::classname(), []); ?>
    </div>
    <div class="col-sm-4">
   <?= $form->field($model, 'hobby_time_end')->widget(TimePicker::classname(), []); ?>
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


