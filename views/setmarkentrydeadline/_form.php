<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="setmarkentrydeadline-form">
  <?php
    if($this->context->action->id == 'update')
        $action = ['update', 'id'=>$_REQUEST['id']];
    else
        $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'setmarkentrydeadline-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-2">
       <?= $form->field($model, 'med_course_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),'course_id','course_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Course ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadbatchsemhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'med_batch_id').'" ).html( data );
                            }
                        );
                    '    
                ]); ?>
    </div>
     <div class="col-sm-3">
        <?= $form->field($model, 'med_batch_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([],
        [
                    'prompt'=>Yii::t('academics', '--- Select (Batch/Semester) ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsectionhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'med_section_house_id').'" ).html( data );
                            }
                        );'    
                ]); ?>

    </div>
    <div class="col-sm-2">
    <?= $form->field($model, 'med_section_house_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Section/House -')]); ?>
    </div>
   
    
    <div class="col-sm-3">
        <?php echo $form->field($model,'med_exam_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\academics\models\ExaminationDefined::find()->all(),'exam_id','exam_name'),
            [
                    'prompt'=> Yii::t('academics', '--- Select Examination/Test/Quiz ---')
                  
                ]       
                )->label('Examination'); 
                ?>
    </div>
    <div class="col-sm-2">
       <?= $form->field($model, 'due_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'due_date', 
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


