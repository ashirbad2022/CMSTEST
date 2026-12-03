<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;


$this->title = Yii::t('report', 'Paper Evaluation Report (for Remuneration)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;


?>
<?= Yii::$app->session->getFlash('msg') ?>
<h2 class="page-header">
	<i class="fa fa-info-circle"></i> <?php echo Yii::t('report', 'Paper Evaluation Report (for Remuneration)'); ?>
</h2>

<?php if(\Yii::$app->getSession()->hasFlash('emperror')) : ?>
<div class="alert alert-danger alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		<span aria-hidden="true">&times;</span>
	</button>
	<?= \Yii::$app->getSession()->getFlash('emperror'); ?>
</div>
<?php endif; ?>

<div class="box box-solid box-info">
    <div class="box-header with-border">
	<h4 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('report', 'Select Criteria'); ?></h4>
    </div>
    <?php $form = ActiveForm::begin(['id' => 'emp-report-view-form']); ?>
    <div class="box-body">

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
                    'autoSize'=>true,
                  //  'minDate' => '01-01-2019',
                //'maxDate' => 0,
                ],
                'options'=>[
            'class'=>'form-control',
            'required'=>'true',
                     ],]) ?>        
    </div>
      <div class="col-xs-12 col-sm-2 col-lg-2">
        <?= $form->field($model, 'date_to')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'date_to', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,
               // 'minDate' => '01-01-2019',
               // 'maxDate' => 0,
               ],
                'options'=>[
            'class'=>'form-control',
            'required'=>'true',
                     ],]) ?>        
    </div>
    

 
<div class="col-xs-12 col-sm-3 col-lg-3">
			<div class="form-group field-feespaymenttransaction-fees_pay_tran_mode required">
<label class="control-label" for="feespaymenttransaction-fees_pay_tran_mode">Report of</label><select id="feespaymenttransaction-fees_pay_tran_mode" class="form-control" name="FeesPaymentTransaction[fees_pay_tran_mode]">
<option value="1">End Semester Evaluation</option>
<option value="2">Improvement Evaluation</option>
<option value="3">Rechecking Evaluation</option>

</select><div class="help-block"></div>
</div>		</div>


	<div class="row">
		
 
	</div>
	<hr>

    </div> <!--/ box-body -->
    <div class="box-footer">
	<?= Html::submitButton(Yii::t('report', 'Generate') , ['class' => 'btn generate btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div> <!--/ box -->


