<style>
.box .box-solid {
     background-color: #F8F8F8;
}
</style><?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\modules\academics\models\Timetablemaster;
/* @var $this yii\web\View */
/* @var $model app\modules\course\models\Courses */
/* @var $form yii\widgets\ActiveForm */


$i=explode('-',$cellrange[1]);
        
       
        $entity=Timetablemaster::find()->andWhere(['tt_course_id'=>$course,'tt_batch_id'=>$batch,'tt_semester'=>$semester,'tt_section_house_type'=>$sectiontype,'tt_section_house_id'=>$section,'is_status'=>0])->one();
        
        $starttime=$entity->starttime;
        $finalstarttime="";
        $finalendtime="";
        $finalendtime="";
        $checkstarttime=$i[0]-2;
        $checkendtime=$i[1]-$i[0];
        if($checkstarttime==0){$finalstarttime=$starttime;}
        else
        {
        $checkstarttimeaddminutes=$checkstarttime*30;
        $finalstarttime = date("h:i A", strtotime('+'.$checkstarttimeaddminutes .'minutes', strtotime($starttime)));
        }
        
        $checkendtimeaddminutes=($checkendtime+1)*30;
        $finalendtime = date("h:i A", strtotime('+'.$checkendtimeaddminutes .'minutes', strtotime($finalstarttime)));
        
   
        
        if($semester==1){$sem="1ST";}
        else if($semester==2){$sem="2ND";}
        else if($semester==3){$sem="3RD";}
        else {$sem=$semester."TH";}
            
        
        
        if($sectiontype=='S'){$section_name=\app\modules\course\models\SectionDefined ::findOne(['sid'=>$section])->section_name;}
        else if($sectiontype=='H'){$section_name=\app\modules\academics\models\HouseDefined ::findOne($section)->section_name;}
        
      $content="<table style='border: 3px solid #000000;width: 100%;text-align: left;border-collapse: collapse;'><thead style='background: #CFCFCF; background: -moz-linear-gradient(top, #dbdbdb 0%, #d3d3d3 66%, #CFCFCF 100%); background: -webkit-linear-gradient(top, #dbdbdb 0%, #d3d3d3 66%, #CFCFCF 100%); background: linear-gradient(to bottom, #dbdbdb 0%, #d3d3d3 66%, #CFCFCF 100%); border-bottom: 3px solid #000000;'><tr><th style='border: 1px solid #000000;padding: 5px 4px;font-size: 15px; font-weight: bold; color: #000000; text-align: left;'>Course</th><th style='border: 1px solid #000000;padding: 5px 4px;font-size: 15px; font-weight: bold; color: #000000; text-align: left;'>Batch</th><th style='border: 1px solid #000000;padding: 5px 4px;font-size: 15px; font-weight: bold; color: #000000; text-align: left;'>Section/House</th><th style='border: 1px solid #000000;padding: 5px 4px;font-size: 15px; font-weight: bold; color: #000000; text-align: left;'>Semester</th><th style='border: 1px solid #000000;padding: 5px 4px;font-size: 15px; font-weight: bold; color: #000000; text-align: left;'>Time</th></tr></thead><tr><td style='border: 1px solid #000000;
  padding: 5px 4px;'>".\app\modules\course\models\Courses::findOne($course)->course_name."</td><td style='border: 1px solid #000000;
  padding: 5px 4px;'>".\app\modules\course\models\Batches::findOne($batch)->batch_name."</td><td style='border: 1px solid #000000;
  padding: 5px 4px;'>$section_name</td><td style='border: 1px solid #000000;
  padding: 5px 4px;'>$sem</td><td style='border: 1px solid #000000;
  padding: 5px 4px;'>".$finalstarttime." - " .$finalendtime."</td></tr></table><p>Please intimate the reasons for such lapses on your part through CMS at <a href=\"https://cms.gift.edu.in/index.php?r=clarification%2Fdefault%2Findex\" target=\"_blank\"><font color='red'><b>this link</b></font></a>. Your reply should reach us by tomorrow.</p><p>
You are aware that we need to maintain high academic discipline to survive in this competitive world. It will be nice if you share your thoughts on how practicable measures to avoid such an occurrence/lapse in future.</p>";  
  
  
  
?>
<style>
.box .box-solid {
     background-color: #F8F8F8;
}

</style>

		<div class="courses-form">
		    <?php $form = ActiveForm::begin([
			'id' => 'payee-form',
			'enableAjaxValidation' => false,
			    ]); ?>
			    <input type="hidden" name="c" value="<?=$course?>">
        <input type="hidden" name="b" value="<?=$batch?>">
        <input type="hidden" name="sem" value="<?=$semester?>">
        <input type="hidden" name="st" value="<?=$sectiontype?>">
        <input type="hidden" name="s" value="<?=$section?>">
      
    <div class="col-xs-12 col-lg-12">
  <div class="box-success box view-item col-xs-12 col-lg-12">
    <div class="stu-master-form">
     <p class="note"><?php echo  Yii::t('stu', 'Fields with'); ?> <span class="required"> <b style=color:red;>*</b></span> <?php echo Yii::t('stu', 'are required'); ?>.</p>
     
    
  
    <div class="box box-solid box-info col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Recipient Information'); ?></h4>
      </div>
      
      <div class="box-body">

   <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
       <div class="col-xs-12 col-sm-6 col-lg-6">
     <?php 
     $model->staffname=$uid;
     echo $form->field($model,'staffname',['inputOptions'=>[ 'class'=>'form-control']])->dropDownList(ArrayHelper::map(\app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(),'empMastersagain.emp_master_user_id',function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }),
            [
                    'prompt'=> Yii::t('academics', '--- Select Employee ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/fetchmailid').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'emailid').'" ).html( data );
                            }
                        );
                    '    
                    
                ]       
                )->label('Employee Name'); 
                ?>

    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    
      <?echo $form->field($model, 'emailid',['inputOptions'=>[ 'class'=>'form-control','readOnly'=>true] ])->dropDownList([$mail =>$mail])->label('email'); ?>
    </div>
     
    </div></div>
    <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
       <div class="col-xs-12 col-sm-12 col-lg-12">
         <?=$form->field($model, 'change_faculty')->checkBox([])->label('Do you want to send the notice to some other employee?');?>
       </div>
    </div>
    
    
  </div></div></div></div>  
    
     <div class="col-xs-12 col-lg-12">
  <div class="box-danger box view-item col-xs-12 col-lg-12">
    <div class="stu-master-form">
    
    <div class="box box-solid box-danger col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'The following abnormality was observed during my visit today in the below Batch/Section/Semester/Subject and Time.'); ?></h4>
      </div>
      <div class="box-body">

   <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-10 col-lg-10">
      <?= $form->field($model, 'observation_type')->dropDownList(['1'=>Yii::t('fees', 'You have not attended your class'),'2'=>Yii::t('fees', 'Delayed in reaching your class by ** minutes'),'3'=>Yii::t('fees', 'Left the class ** minutes before'),'4'=>Yii::t('fees', 'Sitting inside the classroom while taking the class'),'5'=>Yii::t('fees', 'Talking with your mobile phone inside the Classroom/ Lab'),'6'=>Yii::t('fees', 'Talking with your mobile phone outside the Classroom/ Lab when on duty'),'7'=>Yii::t('fees', 'Absence in the assigned invigilation duty'),'8'=>Yii::t('fees', 'Talking with your mobile phone inside the room when on invigilation duty'),'9'=>Yii::t('fees', 'Talking with your mobile phone outside the room when on invigilation duty'),'10'=>Yii::t('fees', 'Attendance not entered in CMS')])->label('Observation Type');?>

    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2 cheque-data">
      <?= $form->field($model, 'minu')->textInput([])->label('Minutes');?>

    </div>
    <div class="col-xs-12 col-sm-12 col-lg-12">
         <?=$form->field($model, 'change_reason')->checkBox([])->label('Do you want to enter reason manually?');?>
       </div>
        <div class="col-xs-12 col-sm-12 col-lg-12 reas-data">
      <?= $form->field($model, 'otherreason')->textInput([])->label('Other Reason:-');?>

    </div>
       
    
    <div class="col-xs-12 col-sm-12 col-lg-12">
        <?php
        $model->default_fetch=$content;
        ?>
      <?= $form->field($model, 'default_fetch')->widget(\yii\redactor\widgets\Redactor::className())->label('Default Message (Edit as required)');?>

    </div>
    </div></div>
      
      </div></div></div></div>
   
  
     
       <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
	<div class="col-xs-6">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('stu' ,'Create') : Yii::t('stu', 'Send'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
	</div>
	<div class="col-xs-6">
	    <?= Html::a(Yii::t('stu', 'Cancel'), ['offline-timetable','c'=>$course,'b'=>$batch,'sem'=>$semester,'st'=>$sectiontype,'s'=>$section], ['class' => 'btn btn-default btn-block']); ?>
	</div>
    </div>
   
      
      <?php ActiveForm::end(); ?>
		  
</div>

<script>
$(document).ready(function(){
    $('#blankmail-staffname').prop('disabled', true);
    $('#blankmail-otherreason').prop('disabled', true);
    $('#payee-form').on('submit', function() {
    $('#blankmail-staffname').prop('disabled', false);
});

$("#blankmail-change_faculty").click(function(){
		var chkvalue = $('#blankmail-change_faculty').val();
		if($(this).is(":checked")) {
		$('#blankmail-staffname').prop('disabled', false);
		}
		else {
		$('#blankmail-staffname').prop('disabled', true);
		}
	});
	
$("#blankmail-change_reason").click(function(){
		var chkvalue = $('#blankmail-change_reason').val();
		if($(this).is(":checked")) {
		$('#blankmail-otherreason').prop('disabled', false);
		$('#blankmail-observation_type').prop('disabled', true);
		}
		else {
		$('#blankmail-otherreason').prop('disabled', true);
		$('#blankmail-observation_type').prop('disabled', false);
		}
	});
	

var chkvalu = $('#blankmail-observation_type').val();
	if(chkvalu=='2' || chkvalu=='3') {
		$(".cheque-data").show();
	}
	else {
		$(".cheque-data").hide();
	}

$("#blankmail-observation_type").change(function(){
		var chkvalu = $('#blankmail-observation_type').val();
		if(chkvalu==2 || chkvalu==3){
		$(".cheque-data").show();
		}
		else
		{
		$(".cheque-data").hide();    
		}
	});	
	
});
</script>


