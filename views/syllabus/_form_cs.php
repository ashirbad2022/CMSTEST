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
<div class="sectionhousesubjectteacher-form">
  <?php
    if($this->context->action->id == 'update')
        $action = ['update-subject-class', 'id'=>$_REQUEST['id']];
    else
        $action = ['create-subject-class'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'sectionhousesubjectteacher-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-2">
       <?= $form->field($model, 'cs_course_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),'course_id','course_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Course ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadbatchsemhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'cs_batch_id').'" ).html( data );
                            }
                        );
                    '    
                ]); ?>
    </div>
     <div class="col-sm-3">
        <?= $form->field($model, 'cs_batch_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([],
        [
                    'prompt'=>Yii::t('academics', '--- Select (Batch/Semester) ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsectionhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'cs_section_house_id').'" ).html( data );
                            }
                        );'    
                ]); ?>

    </div>
    <div class="col-sm-2">
    <?= $form->field($model, 'cs_section_house_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Section/House -')])->label('Branch'); ?>
    </div>
   
    <div class="col-sm-5">
       <?= $form->field($model, 'cs_subject_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\course\models\Subjects::find()->where(['is_status' => 0])->andWhere(['is_relevant'=>0])->orderBy(['(subject_name)' => SORT_ASC])->all(),'subject_id',function($model){return $model->subject_name." (".$model->subject_code.")";},function($model){
           if($model->subject_type=='T'){return 'THEORY';}
           if($model->subject_type=='L'){return 'LABORATORY';}
           if($model->subject_type=='V'){return 'VALUE ADDED';}
           if($model->subject_type=='H'){return 'HONORS';}
           if($model->subject_type=='M'){return 'MINOR';}
       }),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    
                ]); ?>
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


