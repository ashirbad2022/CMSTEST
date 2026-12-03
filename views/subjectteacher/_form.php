<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\course\models\Subjects;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpInfo;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="subjectteacher-form">
  <?php
    if($this->context->action->id == 'update')
        $action = ['update', 'id'=>$_REQUEST['id']];
    else
        $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'subjectteacher-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-4">
        <?php echo $form->field($model,'subjectteacher_employee_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(),'empMastersagain.emp_master_user_id',function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }),
            [
                    'prompt'=> Yii::t('academics', '--- Select Teacher ---'),
                  
                ]       
                )->label('Faculty'); 
                ?>
    </div>
    <div class="col-sm-4">
        <?php echo $form->field($model,'subjectteacher_subject_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(),'subject_id',function($model){return $model->subject_name." (".$model->subject_code.")";}),
            [
                    'prompt'=> Yii::t('academics', '--- Select Subject ---')
                  
                ]       
                )->label('Subject'); 
                ?>
    </div>
    <div class="col-sm-2">
    <?= $form->field($model, 'lessonplan_exempted',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('0'=>'Yes','1'=>'No'),array('size'=>1)); ?>
    </div>
     <div class="col-sm-2">
    <?= $form->field($model, 'study_material_exempted',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('0'=>'Yes','1'=>'No'),array('size'=>1))->label('Study Note Required?'); ?>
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


