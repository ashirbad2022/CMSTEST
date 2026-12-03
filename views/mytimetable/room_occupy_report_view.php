<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use kartik\widgets\TimePicker;

$this->title = Yii::t('report', 'Search Rooms and Labs Without Academic Load');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?= Yii::$app->session->getFlash('msg') ?>
<h2 class="page-header">
	<i class="fa fa-info-circle"></i> <?php echo Yii::t('report', 'Search Rooms and Labs Without Academic Load'); ?>
</h2>

<?php if(\Yii::$app->getSession()->hasFlash('studerror')) : ?>
<div class="alert alert-danger alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		<span aria-hidden="true">&times;</span>
	</button>
	<?= \Yii::$app->getSession()->getFlash('studerror'); ?>
	
</div>
<?php endif; ?>

<div class="box box-info box-solid">
   <div class="box-header with-border">
 	<h4 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('report', 'Select Criteria'); ?></h4>
   </div>
   <?php $form = ActiveForm::begin(['id' => 'stu_info-form',]); ?>
   <div class="box-body">
      <div class="row">
      	     
     
	<div class="col-xs-12 col-sm-12 col-lg-12">


    <?php $model->date_from=date('d-m-Y')?>
    <div class="col-xs-12 col-sm-2 col-lg-2">
        <?= $form->field($model, 'date_from')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'date_from', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,],
                'options'=>[
            'class'=>'form-control',
                     ],])->label('Date') ?>        
    </div>
      <div class="col-xs-12 col-sm-4 col-lg-4">
			<?= $form->field($model, 'time_condition')->dropDownList(['0'=>Yii::t('fees', 'Anytime During the Day'), '1'=>Yii::t('fees', 'During Certain Time')]);?>
		</div>
      <div class="cheque-data">
      <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'student_attendance_classstarttime')->widget(TimePicker::classname(), [])->label('From Time'); ?>
    </div>
    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'student_attendance_classendtime')->widget(TimePicker::classname(), [])->label('To Time'); ?>
    </div>
    </div>
      </div>
      <div class="row">
	
      </div>
      <hr>
      
   </div> <!--/ box-body -->
   <div class="box-footer">
	<?= Html::submitButton(Yii::t('report', 'Generate') , ['class' => 'btn generate btn-success' ]) ?>
	
   <?php ActiveForm::end(); ?>
</div> <!--/ box -->

<script>
$(document).ready(function(){
	var chkvalue = $('#tablesheetpublic-time_condition').val();
	if(chkvalue==0) {
		$(".cheque-data").hide();
		}
	else {
		//$("#cheque-data").css("display","block");
		$(".cheque-data").show();
		
	}
	$("#tablesheetpublic-time_condition").change(function(){
		var chkvalue = $('#tablesheetpublic-time_condition').val();
		if(chkvalue==0) {
			$(".cheque-data").hide();
			
		}
		else {
			$(".cheque-data").show();
			
		}
	});
});

</script>
