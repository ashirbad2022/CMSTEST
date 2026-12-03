<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Section;
use app\models\City;

$this->title = Yii::t('report', 'Tabulation Register (Student wise)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?= Yii::$app->session->getFlash('msg') ?>

<h2 class="page-header">
	<i class="fa fa-info-circle"></i> <?php echo Yii::t('report', 'Tabulation Register (Student wise)'); ?>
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
 	<h4 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('report', 'Select Course, Batch and Section/House'); ?></h4>
   </div>
   <?php $form = ActiveForm::begin(['id' => 'stu_info-form',]); ?>
   <div class="box-body">
      <div class="row">
      	     
     
	<div class="col-xs-12 col-sm-4 col-lg-4">


	<?= $form->field($model, 'stu_master_course_id')->dropDownList(ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),'course_id','course_name'),
		[
                    'prompt'=>Yii::t('course', '--- Select Course ---'),
		    'required'=>'true',
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadbatch').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'report_batch_id').'" ).html( data );
                            }
                        );
                    '
                ]); ?>
	</div>
	<div class="col-xs-12 col-sm-4 col-lg-4">
		 <?= $form->field($model, 'report_batch_id')->dropDownList([],
			[
		            'prompt'=>Yii::t('stu', '--- Select Batch ---'),
			    'onchange'=>'
		                $.get( "'.Url::toRoute('dependent/acadsection').'", { id: $(this).val() } )
		                    .done(function( data ) {
		                        $( "#'.Html::getInputId($model, 'report_section_id').'" ).html( data );
		                    }
                        );'
                ]); ?>
	</div>
	<div class="col-xs-12 col-sm-4 col-lg-4">
		 <?= $form->field($model, 'report_section_id')->dropDownList([],
			[
		            'prompt'=>Yii::t('stu', '--- Select Section ---'),
			    
                ]); ?>

	</div>

    
      </div>
      <div class="row">
		<div class="col-xs-12 col-sm-2 col-lg-2">
		  <?= $form->field($model, 'prov')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'prov', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,
//'minDate' => '0d',
                'maxDate' => 0,
                ],
                'options'=>[
            'class'=>'form-control',
            
                     ],])->label('Date on Provisional Marksheet') ?>    
	</div>
	<div class="col-xs-12 col-sm-2 col-lg-2">
		 <?= $form->field($model, 'marksheet')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'marksheet', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,
//'minDate' => '0d',
                'maxDate' => 0,
                ],
                'options'=>[
            'class'=>'form-control',
            
                     ],])->label('Date on Marksheet') ?> 

	</div>
	
	<div class="col-xs-12 col-sm-8 col-lg-8">
    <?= $form->field($model, 'institute_name')->textInput([
        'maxlength' => true,
        'placeholder' => 'Enter Institute Name on Tabulation Register'
    ]) ?>
</div>

      </div>
      <hr>
      <div class="row">
		<?php echo $this->render('stu_select_form', []); ?>
      </div>
   </div> <!--/ box-body -->
   <div class="box-footer">
	<?= Html::submitButton(Yii::t('report', 'Generate') , ['class' => 'btn generate btn-success' ]) ?>
	<br><br><font color="red">* <sub><font size="1">Data loading may take 1-2 minutes depending on strength of section, no. of subjects. Thank you for your patience.</font></sub></font>
   <?php ActiveForm::end(); ?>
</div> <!--/ box -->
