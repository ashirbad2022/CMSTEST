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

$this->title = Yii::t('report', 'Student Absent Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<h2 class="page-header">
	<i class="fa fa-info-circle"></i> <?php echo Yii::t('report', 'Student Absent Report'); ?>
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
	 
  <?= $form->field($model, 'filtering_choice',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('Days'=>'Last __ Days','Classes'=>'Last __ Classes','DateFilter'=>'From Date - To date'),array('prompt'=>'Select','size'=>1))->label('Continously Absent from'); ?>
    
   </div>
   <div class="col-xs-12 col-sm-3 col-lg-3 dayclass-data">
  <?= $form->field($model, 'filter1')->textInput()->label('Enter Value') ?>
    </div>
   
      	<div class="col-xs-12 col-sm-4 col-lg-4 from-data">
        <?= $form->field($model, 'student_attendance_date_from')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'student_attendance_date_from', 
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
      <div class="col-xs-12 col-sm-4 col-lg-4 to-data">
        <?= $form->field($model, 'student_attendance_date_to')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'student_attendance_date_to', 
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
      </div>

      <div class="row">
	<div class="col-xs-12 col-sm-2 col-lg-2">


	<?= $form->field($model, 'stu_master_course_id')->dropDownList(ArrayHelper::map(app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),'course_id','course_name'),
		[
                    'prompt'=>Yii::t('course', '--- Select Course ---'),
		    'required'=>'true',
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadbatchsemhouse').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'report_batch_id').'" ).html( data );
                            }
                        );
                    '
                ]); ?>
	</div>
	<div class="col-xs-12 col-sm-3 col-lg-3">
		 <?= $form->field($model, 'report_batch_id')->dropDownList([],
			[
		            'prompt'=>Yii::t('stu', '--- Select Batch ---'),
			    'onchange'=>'
		                $.get( "'.Url::toRoute('dependent/acadsectionhouse').'", { id: $(this).val() } )
		                    .done(function( data ) {
		                        $( "#'.Html::getInputId($model, 'report_section_id').'" ).html( data );
		                    }
                        );'
                ]); ?>
	</div>
	<div class="col-xs-12 col-sm-2 col-lg-2">
		 <?= $form->field($model, 'report_section_id')->dropDownList([],
			[
		            'prompt'=>Yii::t('stu', '--- Select Section/House ---'),
			    'onchange'=>'
		                $.get( "'.Url::toRoute('dependent/acadsectionhousebatchsubjecttypes').'", { id: $(this).val() } )
		                    .done(function( data ) {
		                        $( "#'.Html::getInputId($model, 'theoryorlab').'" ).html( data );
		                    }
                        );'
                ]); ?>

	</div>
	<div class="col-xs-12 col-sm-2 col-lg-2">
		<?= $form->field($model, 'theoryorlab')->dropDownList([],
			[
		            'prompt'=>Yii::t('stu', '--- Subject Type ---'),
			    'onchange'=>'
		                $.get( "'.Url::toRoute('dependent/acadsubjectname').'", { id: $(this).val() } )
		                    .done(function( data ) {
		                        $( "#'.Html::getInputId($model, 'subjectname').'" ).html( data );
		                    }
                        );'
                ])->label('Subject Type'); ?>

   
    </div>
    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'subjectname')->dropDownList([''=>Yii::t('stu', '--- Select Subject ---')])->label('Subject Name'); ?>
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


<script>
$(document).ready(function(){
  var chkvalue = $('#stumasterspecialforattendancereport-filtering_choice').val();
  if(chkvalue=='Days' || chkvalue=='Classes') {
    $(".dayclass-data").show();
    $(".from-data").hide();
    $(".to-data").hide();
  }
  else if (chkvalue=='DateFilter'){
    $(".dayclass-data").hide();
    $(".from-data").show();
    $(".to-data").show();
  }
  else
  {
    $(".dayclass-data").hide();
    $(".from-data").hide();
    $(".to-data").hide();
  }


  $("#stumasterspecialforattendancereport-filtering_choice").change(function(){
   var chkvalue = $('#stumasterspecialforattendancereport-filtering_choice').val();
  if(chkvalue=='Days' || chkvalue=='Classes') {
     $(".dayclass-data").show();
    $(".from-data").hide();
    $(".to-data").hide();
  }
  else if (chkvalue=='DateFilter'){
    $(".dayclass-data").hide();
    $(".from-data").show();
    $(".to-data").show();
  }
  else
  {
    $(".dayclass-data").hide();
    $(".from-data").hide();
    $(".to-data").hide();
  }
  });

 



});

</script>