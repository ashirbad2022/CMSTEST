<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\modules\employee\models\EmpInfo;
use kartik\widgets\Select2;

$this->title = Yii::t('report', 'Appointment as Examiner for Evaluation Letter Generate');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics')];
$this->params['breadcrumbs'][] = $this->title;
$model->exam_session=$modelMaster->exam_session;
$model->app_order_no=$modelMaster->app_order_no;
$model->the_course=$modelChild->course;
$model->the_sem=$modelChild->semester;
$model->the_subject=$modelChild->paper_code;
$model->the_subject_name=$modelChild->paper_name;
?>
<?= Yii::$app->session->getFlash('msg') ?>
<h2 class="page-header">
	<i class="fa fa-ticket"></i> <?php echo Yii::t('report', 'Generate Letter for Appointment as Examiner for Evaluation'); ?>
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
    <?php $form = ActiveForm::begin(['id' => 'emp-report-view-form', 'action'=> ['view','id'=>$modelChild->id]]); ?>
    <div class="box-body">
	<div class="row">
	<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-12">
	      <?= $form->field($model, 'exam_session',['inputOptions'=>[ 'class'=>'form-control','required'=>'true']])->textInput()->label('Examination Session'); ?>
	      </div></div>
	      	<div class="col-xs-12 col-lg-12 no-padding">
	      <div class="col-sm-12">
	      <?= $form->field($model, 'app_order_no',['inputOptions'=>[ 'class'=>'form-control','required'=>'true']])->textInput(['maxlength' => 200])->label('Appointment Order No./Date/Type'); ?>
	      </div>
	    </div>
	    	<div class="col-xs-12 col-lg-12 no-padding">
	    	    <div class="col-sm-2">
	      <?= $form->field($model, 'the_course',['inputOptions'=>[ 'class'=>'form-control','required'=>'true']])->textInput()->label('Course'); ?>
	      </div>
	      <div class="col-sm-2">
	      <?= $form->field($model, 'the_sem',['inputOptions'=>[ 'class'=>'form-control','required'=>'true']])->textInput()->label('Semester'); ?>
	      </div>
	      <div class="col-sm-3">
	      <?= $form->field($model, 'the_subject',['inputOptions'=>[ 'class'=>'form-control','required'=>'true']])->textInput()->label('Subject Code'); ?>
	      </div>
	      <div class="col-sm-5">
	      <?= $form->field($model, 'the_subject_name',['inputOptions'=>[ 'class'=>'form-control','required'=>'true']])->textInput()->label('Subject Name'); ?>
	      </div>
	    </div>
	    
	    	<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-12">
        <?php
    
            echo $form->field($model, 'emp_names[]')->dropDownList(ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(),'empMastersagain.emp_master_id',function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'].' ('.$model['university_regd_no'].')';
    }),['multiple' => "multiple", 'class'=>'form-control', 'placeholder' => 'Select Faculties','required'=>'true'])->label('Select Faculties');
    
    ?>
    
      
        
	
        </div></div>
	    
	</div>
	<hr>
	
    </div> <!--/ box-body -->
    <div class="box-footer">
	<?= Html::submitButton(Yii::t('report', 'Generate Appointment Letter') , ['class' => 'btn generate btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div> <!--/ box -->


<script>

$(document).ready(function() {
        $('#<?= Html::getInputId($model, "emp_names")?>').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
	    enableCaseInsensitiveFiltering: true,
	    enableClickableOptGroups: true,
	    buttonText: function(options, select) {
                if (options.length === 0) {
                    return 'Select Faculties';
                }
		else {
                     var labels = [];
                     options.each(function() {
                         if ($(this).attr('label') !== undefined) {
                             labels.push($(this).attr('label'));
                         }
                         else {
                             labels.push($(this).text());
                         }
                     });
                     return labels.join(', ') + '';
                }
	    }
        });
    });

</script>
<style>
fieldset.scheduler-border {
    border: 1px groove #ddd !important;
    padding: 0 15px 15px 15px !important;
    margin: 0 0 10px 0 !important;
    -webkit-box-shadow:  0px 0px 0px 0px #000;
            box-shadow:  0px 0px 0px 0px #000;
}

legend.scheduler-border {
    font-size: 1.2em !important;
    font-weight: bold !important;
    text-align: left !important;
    width:auto;
    padding:0 10px;
    border-bottom:none;
}
ul.multiselect-container{
    overflow: auto !important;
    height: 230px !important;
    left: auto;
    top: 35px;
}
</style>


