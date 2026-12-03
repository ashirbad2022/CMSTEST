<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\widgets\Pjax;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\EmpCategory */
/* @var $form yii\widgets\ActiveForm */
echo "<h5 style='color:#900C3F;'><i class=\"fa fa-info-circle\"></i> Examination Conducted on Date?</h5>";
?>

<div class="col-xs-12 col-lg-12">
  <div class="box-success box view-item col-xs-12 col-lg-12">
   <div class="bank-master-form">
    <?php $form = ActiveForm::begin([
			'id' => 'bank-master-form',
			'action' => ['exam-date','id'=>$id],
			'enableAjaxValidation' => false,
			
    ]); ?>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-12 col-lg-12">
     
        <?= $form->field($model, 'exam_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'exam_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,
//'minDate' => '-1d',
                'maxDate' => 0,
                ],
                'options'=>[
            'class'=>'form-control',
            
                     ],]) ?> 
        
    </div>
    

 
   </div>
    <div class="form-group col-xs-12 col-sm-6 col-lg-6 no-padding edusecArLangCss">
	<div class="col-xs-6">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('fees', 'Save') : Yii::t('fees', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
	</div>
	<div class="col-xs-6">
	    <?= Html::resetButton(Yii::t('fees', 'Clear'), ['class' => 'btn btn-default btn-block']); ?>
	</div>
    </div>

    <?php ActiveForm::end(); ?>
   </div>
  </div>
</div>