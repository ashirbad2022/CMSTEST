<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\editable\Editable;
use app\modules\academics\models\DeniedExamduty;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */


$this->title = Yii::t('academics', 'Examination Duty Communication');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

Modal::begin([
    'header' => 'Has the Employee Replied With Clarification?',
    'id'=>'pModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-danger').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

?>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="leaveapply-form">
  <?php
  
  $distinct_dates = DeniedExamduty::find()->select('date(sent_at) as sent_at')->distinct()->where(['master_id'=>$model->id])->orderBy(['sent_at'=>SORT_DESC])->all();
  
  $minid = DeniedExamduty::find()->where(['master_id'=>$model->id])->min('id');
  
?>

 <a id="facebook_ads_example">
<div class="courseoutcome-create">
   <div class="col-xs-12 col-lg-12">
  <div class="<?php echo $info->isNewRecord ? 'box-info' : 'box-success'; ?> box view-item col-xs-12 col-lg-12">
<div class="courseoutcome-form">
    <?php $form = ActiveForm::begin([
            'id' => 'courseoutcome-form',
            'action' => ['submit'],
            'enableAjaxValidation' => false,
                ]); ?>

<?php
if($model->alloted_to==Yii::$app->getid->getId() AND  $model->status==2)
{
?>
<div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-12 col-lg-12">
      <?= $form->field($info, 'isright')->dropDownList(['Yes'=>Yii::t('fees', 'Yes'),'No'=>Yii::t('fees', 'No')])->label('Did the observation Right?');?>

    </div>
    <div class="col-xs-12 col-sm-12 col-lg-12 a-data">
      <?= $form->field($info, 'isright_reason')->textInput()->label('State Reason');?>

    </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-12 col-lg-12">
      <?= $form->field($info, 'willavoid')->dropDownList(['Yes'=>Yii::t('fees', 'Yes'),'No'=>Yii::t('fees', 'No')])->label('Do you accept that it could have been avoided?');?>

    </div>
    <div class="col-xs-12 col-sm-12 col-lg-12 b-data">
      <?= $form->field($info, 'willavoid_reason')->textInput([])->label('State Reason');?>

    </div>
    </div></div>
    
    <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-12 col-lg-12">
      <?= $form->field($info, 'lapse')->dropDownList(['Yes'=>Yii::t('fees', 'Yes'),'No'=>Yii::t('fees', 'No'),'Does not arise'=>Yii::t('fees', 'Does not arise')])->label('Do You undertake not to repeat the lapse again?');?>

    </div>
    <div class="col-xs-12 col-sm-12 col-lg-12 c-data">
      <?= $form->field($info, 'lapse_reason')->textInput([])->label('State Reason');?>

    </div>
    </div></div>
    
    <script>
$(document).ready(function(){
    $(".a-data").hide();
    $(".b-data").hide();
    $(".c-data").hide();
    $("#deniedexamduty-isright").change(function(){
		var chkvalu = $('#deniedexamduty-isright').val();
		if(chkvalu=='Yes'){
		$(".a-data").hide();
		}
		else
		{
		$(".a-data").show();    
		}
	});	
	
	$("#deniedexamduty-willavoid").change(function(){
		var chkvalur = $('#deniedexamduty-willavoid').val();
		if(chkvalur=='Yes'){
		$(".b-data").hide();
		}
		else
		{
		$(".b-data").show();    
		}
	});	
	
	
		$("#deniedexamduty-lapse").change(function(){
		var chkvalury = $('#deniedexamduty-lapse').val();
		if(chkvalury=='Yes'){
		$(".c-data").hide();
		}
		else
		{
		$(".c-data").show();    
		}
	});	
	
});
</script>
<?php
}
?>
<div class="col-xs-12 col-lg-12 no-padding">
     <div class="col-sm-12">
         
        <?= $form->field($info, 'closing_remark',['inputOptions'=>[ 'class'=>'form-control','required'=>true, 'placeholder'=>Yii::t('academics', 'Your message...')] ])->textarea(['rows' => '5'])->label(false); ?>
        <?= $form->field($info, 'master_id')->hiddenInput(['value' => $model->id])->label(false); ?>
        <?= $form->field($info, 'sent_by')->hiddenInput(['value' => Yii::$app->getid->getId()])->label(false); ?>
        
        
    </div>
 
</div>
    <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
    <div class="col-xs-6">
        <?= Html::submitButton($info->isNewRecord ? Yii::t('academics', 'Send') : Yii::t('academics', 'Update'), ['class' => $info->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-6">
    <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
    </div>
     </div>

    <?php ActiveForm::end(); ?>
</div>
  </div>
</div>
  </div>
  </a>
  

<div class="col-xs-12">
  
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-4 left-padding">
	 
	</div>
	<div class="col-xs-4 left-padding">
	
	</div>
	<div class="col-xs-4 left-padding">
	
	    <?= Html::a(Yii::t('academics', 'Back'), ['exam-duties'], ['class' => 'btn btn-block btn-info']) ?>

	</div>
  </div>
</div>
   
<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="facultybooks-index">

<?php
if(!is_null($distinct_dates))
{
    ?>
    <section class="content">
         <!-- row -->
      <div class="row">
        <div class="col-md-12">
          <!-- The time line -->
          <ul class="timeline">
        <?php
    $kha=0;
    foreach($distinct_dates as $d)
{
    echo "<li class='time-label'><span class='bg-red'>".Yii::$app->formatter->asDate($d->sent_at)."</span></li>";
    
    $allcommunications=DeniedExamduty::find()->andWhere(['master_id'=>$model->id])->andWhere(['LIKE','sent_at',$d->sent_at])->orderBy(['sent_at'=>SORT_DESC])->all();
    foreach($allcommunications as $dt)
{
     if($model->alloted_to==$dt->sent_by)
        {
          echo "<li><i class=\"fa fa-envelope bg-blue\"></i><div class=\"timeline-item\"><span class=\"time\"><i class=\"fa fa-clock-o\"></i>&nbsp;".date('h:i A',strtotime($dt->sent_at))."</span><h3 class=\"timeline-header\"><a href=\"#\">".$dt->createdByEmployee->emp_title." ".$dt->createdByEmployee->emp_first_name." ".$dt->createdByEmployee->emp_middle_name." ".$dt->createdByEmployee->emp_last_name."</a></h3><div class=\"timeline-body\">".$dt->closing_remark."</div><div class=\"timeline-footer\">
                  <a href=\"#facebook_ads_example\" class=\"btn btn-primary btn-xs\">Reply</a>
                </div>
              </div>
            </li>";     
        }
        else
        {
            echo "<li><i class=\"fa fa-comments bg-yellow\"></i><div class=\"timeline-item\"><span class=\"time\"><i class=\"fa fa-clock-o\"></i>&nbsp;".date('h:i A',strtotime($dt->sent_at))."</span><h3 class=\"timeline-header\"><a href=\"#\">".$dt->createdByEmployee->emp_title." ".$dt->createdByEmployee->emp_first_name." ".$dt->createdByEmployee->emp_middle_name." ".$dt->createdByEmployee->emp_last_name."</a> commented on the communication</h3><div class=\"timeline-body\">".$dt->closing_remark."</div><div class=\"timeline-footer\">
                <a href=\"#facebook_ads_example\" class=\"btn btn-primary btn-xs\">Reply</a>
                  
                </div>
              </div>
            </li>";
        }
      
    }
 
}
?>
</ul>
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
</section>
<?php
}
?>


    

     
          
           
          

    


       
  

</div>
  </div>
</div>



