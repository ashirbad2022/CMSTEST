<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\jui\DatePicker;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\student\models\StuMaster */
/*
*/

$this->title = Yii::t('stu', 'Schedule Updated Timetable with Effect from : ');
?>
<script>
$(document).ready(function(){
	$('.modal-header').html('<div class="row"><div class="col-xs-12"><button class="close" aria-hidden="true" data-dismiss="modal" type="button">×</button><div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-edit"></i> <?= Html::encode($this->title) ?> </h3></div></div></div>');
});

</script>

<div class="col-xs-12 col-lg-12 no-padding">
  <div class="box-info box view-item col-xs-12 col-lg-12">
   <div class="stu-master-update">

    <?php $form = ActiveForm::begin([
			'id' => 'stu-master-update',
			'enableAjaxValidation' => false,
			'fieldConfig' => [
			    'template' => "{label}{input}{error}",
			],	
    ]); ?>

   <div class="col-xs-12 col-sm-12 col-lg-3 no-padding">
    <?= $form->field($model, 'schedule_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'schedule_date', 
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
<div class="col-xs-12 col-sm-12 col-lg-1 no-padding">
   &nbsp;
   </div>
<div class="col-xs-12 col-sm-12 col-lg-8 no-padding">
    <?= $form->field($model, 'for_which',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('single'=>'Apply for This Timetable Only','all'=>'Apply for All Timetables'),array('size'=>1)); ?> 
   </div>
   


  


    <div class="form-group col-xs-12 col-sm-6 col-lg-6 no-padding edusecArLangCss">
	<div class="col-xs-6 col-sm-6" style="<?= (Yii::$app->language == 'ar') ? 'float:none' : ''; ?>">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('stu', 'Create') : Yii::t('stu', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
	</div>
	<!--div class="col-xs-6">
	    <?php // Html::a('Cancel', ['view', 'id' => $model->stu_master_id], ['class' => 'btn btn-default btn-block']); ?>
	</div-->
    </div>

    <?php ActiveForm::end(); ?>
   </div>
  </div>
</div>
