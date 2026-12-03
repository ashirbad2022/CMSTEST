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
<div class="subjectteacher-form">
  
    
    <?php $form = ActiveForm::begin([
            'id' => 'subjectteacher-form',
            'action' => ['update-date','code'=>$code],
            'enableAjaxValidation' => false,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-4">
       
        
        <?= $form->field($model, 'student_attendance_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'student_attendance_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> true,
            'readOnly'=>true,
                    'autoSize'=>true,
//'minDate' => '0',
                'maxDate' => 0,
                ],
                'options'=>[
            'class'=>'form-control',
                     ],]) ?> 
    </div>
    
 
</div>
    <div class="form-group col-xs-12 col-sm-8 col-lg-8 no-padding edusecArLangCss">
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

