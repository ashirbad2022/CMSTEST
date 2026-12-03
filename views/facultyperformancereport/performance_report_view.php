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

$this->title = Yii::t('report', 'Faculty Performance Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<h2 class="page-header">
	<i class="fa fa-info-circle"></i> <?php echo Yii::t('report', 'Faculty Performance Report'); ?>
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
 	<h4 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('report', 'Select Criteria and Date range to Evaluate Performance'); ?></h4>
   </div>
   <?php $form = ActiveForm::begin(['id' => 'performance_info-form',]); ?>
   <div class="box-body">
      <div class="row">
	
	<div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'criteria',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('MS'=>'Mentor calls to Students','MP'=>'Mentor call to Parents','MB'=>'Mentor call to Both Student and Parent','AE'=>'Attendance entry','ME'=>'Marks entry','AL'=>'All above'),array('prompt'=>'Select','size'=>1))->label('Criteria'); ?>
    </div>
     <div class="col-xs-12 col-sm-3 col-lg-3">
     <?= $form->field($model, 'from_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'from_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,],
                'options'=>[
            'class'=>'form-control',
                     ],])->label('From Date') ?> 
     
    </div>
    <div class="col-xs-12 col-sm-3 col-lg-3">
     <?= $form->field($model, 'to_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'to_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,],
                'options'=>[
            'class'=>'form-control',
                     ],])->label('To Date') ?> 
     
    </div>
      </div>
      <div class="row">
	
      </div>
      <hr>
      <div class="row">
		<?php echo $this->render('performance_select_form', []); ?>
      </div>
   </div> <!--/ box-body -->
   <div class="box-footer">
	<?= Html::submitButton(Yii::t('report', 'Generate') , ['class' => 'btn generate btn-success' ]) ?>
	<br><br><font color="red">* <sub><font size="1">Data loading may take 1-2 minutes. Thank you for your patience.</font></sub></font>
   <?php ActiveForm::end(); ?>
</div> <!--/ box -->
