<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\modules\course\models\Batches;
use app\modules\fees\models\StudentDemandEntry;
use app\modules\fees\models\Demandpricesetup;


$this->title = Yii::t('report', 'Examination Related Batch & Section Wise Student Demand and Paid Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= Yii::$app->session->getFlash('msg') ?>
<h2 class="page-header">
	<i class="fa fa-info-circle"></i> <?php echo Yii::t('report', 'Examination Related Batch & Section Wise Student Demand and Paid Report'); ?>
</h2>

<?php if(\Yii::$app->getSession()->hasFlash('batcherror')) : ?>
<div class="alert alert-danger alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		<span aria-hidden="true">&times;</span>
	</button>
	<?= \Yii::$app->getSession()->getFlash('batcherror'); ?>
</div>
<?php endif; ?>

<div class="box box-solid box-info">
    <div class="box-header with-border">
	<h4 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('report', 'Select Criteria'); ?></h4>
    </div>
    <?php $form = ActiveForm::begin(['id' => 'emp-report-view-form']); ?>
    <div class="box-body">
	<div class="row">
		
        
        <div class="col-xs-12 col-sm-3 col-lg-3">
	<?= $form->field($model, 'demand_batch')->dropDownList(ArrayHelper::map(app\modules\course\models\Batches::find()->joinWith('batchCourse')->orderBy(['(batch_name)' => SORT_ASC])->all(),'batch_id','batch_name','batchCourse.course_name'),
		[
                    'prompt'=>Yii::t('course', '--- Select Batch ---'),
		    'required'=>'true',
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/studsection').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'report_section_id').'" ).html( data );
                            }
                        );
                    '
                ])->label('Select Batch'); ?>
	</div>
	
		<div class="col-xs-12 col-sm-3 col-lg-3">
		    
	    <?= $form->field($model, 'report_section_id')->dropDownList([''=>Yii::t('stu', '--- Select Section ---')],['class'=>'form-control','required'=>true])->label('Select Section'); ?>
	</div>
	   
	    
	    <div class="col-xs-12 col-sm-3 col-lg-3">
	        <?= $form->field($model,'demand_session')->dropDownList(ArrayHelper::map(StudentDemandEntry::find()->select('demand_session')->distinct()->all(),'demand_session','demand_session'), ['prompt' => Yii::t('stu', '--- Select Session ---'),'class'=>'form-control','required'=>true])->label('Select Session');?>
	        
	
	    </div>
	    
	    <div class="col-xs-12 col-sm-3 col-lg-3">
	        <?= $form->field($model,'demand_name')->dropDownList(ArrayHelper::map(Demandpricesetup::find()->andWhere(['is_status'=>0,'demand_relation'=>'S'])->orderBy(['demand_master_name'=>SORT_ASC])->all(),'demand_master_id','demand_master_name'), ['prompt' => Yii::t('stu', '--- Select Demand Head---'),'class'=>'form-control','required'=>true]);?>
	        
	
	    </div>
	   
	    
	</div>

    </div> <!--/ box-body -->
    <div class="box-footer">
	<?= Html::submitButton(Yii::t('report', 'Generate') , ['class' => 'btn generate btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div> <!--/ box -->


