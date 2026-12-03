<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\widgets\Pjax;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\Tablesheetmaster2beta;
use app\modules\academics\models\Timetablemaster2;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\EmpCategory */
/* @var $form yii\widgets\ActiveForm */


    if($model->tt_semester==1){$display_sem="1<sup>ST</sup> Semester";}
    else if($model->tt_semester==2){$display_sem="2<sup>ND</sup> Semester";}
    else if($model->tt_semester==3){$display_sem="3<sup>RD</sup> Semester";}
    else
    {$display_sem="$model->tt_semester<sup>TH</sup> Semester";}
    
echo "<h4 style='color:#900C3F;'><i class=\"fa fa-info-circle\"></i> Combine Classes of ";
echo Batches::findone($model->tt_batch_id)->batch_name." / ".$display_sem." / ";
if ($model->tt_section_house_type=='S'){echo SectionDefined::findone($model->tt_section_house_id)->section_name;}
if ($model->tt_section_house_type=='H'){echo HouseDefined::findone($model->tt_section_house_id)->section_name;}
echo " with Other Sections.</h4>";
?>
<div class="col-xs-12 col-lg-12">
  <div class="box-success box view-item col-xs-12 col-lg-12">
   <div class="bank-master-form">
    <?php $form = ActiveForm::begin([
			'id' => 'bank-master-form',
			'action' => ['facultywiseabstract','id'=>$id],
			'enableAjaxValidation' => false,
			
    ]); ?>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-12 col-lg-12">
     <?=
        $form->field($model, 'tt_id')->hiddenInput(['value'=> $id])->label(false);
        ?>
    </div>
    <div class="col-xs-12 col-sm-3 col-lg-3">
     <?= $form->field($model, 'remarks',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Monday','2'=>'Tuesday','3'=>'Wednesday','4'=>'Thursday','5'=>'Friday','6'=>'Saturday'),array('prompt'=>'Select','size'=>1))->label('Week&nbsp;Day'); ?>
     </div>
    <div class="col-xs-12 col-sm-3 col-lg-3">
      <?php echo $form->field($model,'starttime',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(Tablesheetmaster2beta::find()->andWhere(['course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'tt_day'=>1])->orderBy(['cell'=>SORT_ASC])->all(),'timefrom','timefrom'),
            [
                    'prompt'=> Yii::t('academics', '--- Time from ---'),
                  
                ]       
                )->label('Time From'); 
                ?> 
    </div>
    <div class="col-xs-12 col-sm-3 col-lg-3">
      <?php echo $form->field($model,'endtime',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(Tablesheetmaster2beta::find()->andWhere(['course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'tt_day'=>1])->orderBy(['cell'=>SORT_ASC])->all(),'timeto','timeto'),
            [
                    'prompt'=> Yii::t('academics', '--- Time to ---'),
                  
                ]       
                )->label('Time To'); 
                ?> 
    </div>
    
    <div class="col-xs-12 col-sm-3 col-lg-3">
        
        
       <?php 
       echo $form->field($model,'for_which',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(Timetablemaster2::find()->joinWith('courseBy')->joinWith('batchBy')->orderBy(['courses.course_name'=>SORT_ASC, 'batches.batch_name'=>SORT_DESC])->all(),'tt_id',function($model){
           if ($model->tt_section_house_type=='S')
           {
            return $model->onlyifsectionBy->section_name;   
           }
           else if($model->tt_section_house_type=='H')
           {
           return $model->onlyifhouseBy->section_name;    
           }
           },
           
           function($model){return $model->batchBy->batch_name;}),
            [
                    'prompt'=> Yii::t('academics', '- Combine With -'),
                  
                ]       
                )->label('Combine&nbsp;With..'); 
       
      
                ?> 
    </div>

   
    </div>
    
    <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-12 col-lg-12">
       <?php 
       echo $form->field($model,'temp_subject',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(Subjects::find()->andWhere(['is_relevant'=>0])->orderBy(['subject_name'=>SORT_ASC])->all(),'subject_id','subject_name'),
            [
                    'prompt'=> Yii::t('academics', '- Select Subject -'),
                  
                ]       
                )->label('Subject Name'); 
       
      
                ?>  
    </div>
    </div>
    <div class="form-group col-xs-12 col-sm-6 col-lg-6 no-padding edusecArLangCss">
	<div class="col-xs-6">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('fees', 'Register') : Yii::t('fees', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
	</div>
	<div class="col-xs-6">
	    <?= Html::resetButton(Yii::t('fees', 'Clear'), ['class' => 'btn btn-default btn-block']); ?>
	</div>
    </div>

    <?php ActiveForm::end(); ?>
   </div>
  </div>
</div>
