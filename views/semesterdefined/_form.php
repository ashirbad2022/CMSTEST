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
<div class="semesterdefined-form">
  <?php
    if($this->context->action->id == 'update')
        $action = ['update', 'id'=>$_REQUEST['id']];
    else
        $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'semesterdefined-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-3">
        <?= $form->field($model, 'sem_course_master_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),'course_id','course_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Course ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadbatch').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'sem_batch_master_id').'" ).html( data );
                            }
                        ),
                        $.get( "'.Url::toRoute('dependent/acadcoursesemester').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'semester').'" ).html( data );
                            }
                        );
                    '    

                ]); ?>
    </div>
     <div class="col-sm-3">
       
       <?php echo $form->field($model,'sem_batch_master_id')->dropDownList(ArrayHelper::map(\app\modules\course\models\Batches::find()->where(['batch_id' => $model->sem_batch_master_id, 'is_status' => 0])->all(),'batch_id','batch_name'), ['prompt'=> Yii::t('stu', '--- Select Batch ---')]); ?>
    </div>

     <div class="col-sm-3">
       <?php echo $form->field($model,'semester')->dropDownList(ArrayHelper::map(\app\modules\academics\models\SemesterDefined::find()->where(['semester' => $model->semester,'sem_batch_master_id' => $model->sem_batch_master_id])->all(),'semester','semester'), ['prompt'=> Yii::t('stu', '--- Select Semester ---')]); ?>

       
    </div>

    <div class="col-sm-3">
      <?= $form->field($model, 'sem_section_house_type',['inputOptions'=>[ 'class'=>'form-control'] ])->radioList(array('S'=>'Section','H'=>'House')); ?>
    </div>
    </div>
    <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-3">
      <?= $form->field($model, 'is_active',['inputOptions'=>[ 'class'=>'form-control'] ])->radioList(array('0'=>'Yes','1'=>'No')); ?>
    </div>
     <div class="col-sm-3">
      <?= $form->field($model, 'consider_for_accounts',['inputOptions'=>[ 'class'=>'form-control'] ])->radioList(array('1'=>'No','0'=>'Yes')); ?>
    </div>
    <div class="col-sm-3">
      <?= $form->field($model, 'bio',['inputOptions'=>[ 'class'=>'form-control'] ])->radioList(array('2'=>'No','0'=>'Yes')); ?>
    </div>
     <div class="col-sm-3">
      <?= $form->field($model, 'quizmail',['inputOptions'=>[ 'class'=>'form-control'] ])->radioList(array('N'=>'No','Y'=>'Yes')); ?>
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

