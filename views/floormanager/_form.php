<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\widgets\TimePicker;
use kartik\widgets\TouchSpin;
use app\modules\academics\models\Floormanager;
use kartik\widgets\Select2;
use app\modules\academics\models\Abnormality;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
use app\assets_b\EduSecUserProfile;
EduSecUserProfile::register($this);
?>
<div class="col-xs-12 col-lg-12">
  <div class="box view-item col-xs-12 col-lg-12">
<div class="floormanager-form">
 <?php
        $action = ['create'];
      
    ?>

    <?php $form = ActiveForm::begin([
            'id' => 'floormanager-form',
            'action' => $action,
            //'enableAjaxValidation' => true,
                ]); ?>

    
    <div class="col-xs-12 col-lg-12 no-padding">
        <div class="col-sm-3">
    <?= $form->field($model, 'class_not_held',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array(''=>'---','Class Suspended'=>'Class Suspended','Faculty Absent'=>'Faculty Absent','Student Absent'=>'Student Absent','Class Swapped'=>'Class Swapped','Class Merged'=>'Class Merged','On Leave'=>'On Leave','Seminar/Workshop/Conference'=>'Seminar/Workshop/Conference','Study Tour'=>'Study Tour','Internal Examination'=>'Internal Examination','University Examination'=>'University Examination','Registration'=>'Registration','Internship'=>'Internship','Practical on Field/Farm'=>'Practical on Field/Farm','Campus Drive'=>'Campus Drive','Guest Talk'=>'Guest Talk'),array('size'=>1))->label('Reason if Class Not Held'); ?>
    </div>
         <div class="col-sm-1">
             <?php echo $form->field($model, 'room_occupied',['inputOptions'=>[ 'class'=>'form-control','required'=>'true']])->textInput(['value'=>$room_occupied])->label('Room')?> 
         </div>
         <div class="col-sm-3">
              
            <?php echo $form->field($model,'taken_by',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(),'empMastersagain.emp_master_user_id',function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }),
            [
                    'options' => [$faculty_id => ['Selected'=>'selected']],
                    'prompt'=> Yii::t('academics', '--- Select Teacher ---'),
                  
                ]       
                )->label('Class Taken By'); 
                ?>
         </div>
         
         <div class="col-sm-3">
             <?php echo $form->field($model,'subject_taught',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(),'subject_id','subject_name'),
            [
                     'options' => [$subject_id => ['Selected'=>'selected']],
                    'prompt'=> Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjecttype').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'gr_attended').'" ).html( data );
                            }
                        );
                    '    
                  
                ]       
                )->label('Subject Taught'); 
                ?>
         </div>
         <div class="col-sm-2">
              

              <?php echo $form->field($model,'gr_attended')->dropDownList(ArrayHelper::map(\app\modules\academics\models\SectionHouseSubjectTeacher::find()->distinct('student_group')->where(['shst_subject_id' => $subject_id])->all(),'student_group','student_group'), ['options' => [$gr_id => ['Selected'=>'selected']],'prompt'=> Yii::t('stu', '--- Group ---')])->label('Student Group'); 
    ?>

         </div>
         <div class="col-sm-2">
              <?= $form->field($model, 'late_to_class')->widget(TouchSpin::classname(), ['pluginOptions' => [
        'buttonup_class' => 'btn btn-primary', 
        'buttondown_class' => 'btn btn-info', 
        'buttonup_txt' => '<i class="glyphicon glyphicon-plus-sign"></i>', 
        'buttondown_txt' => '<i class="glyphicon glyphicon-minus-sign"></i>'
        
    ]])->label('Late to Class (Minutes)'); ?>

         </div>
         <div class="col-sm-2">
              <?= $form->field($model, 'early_from_class')->widget(TouchSpin::classname(), ['pluginOptions' => [
        'buttonup_class' => 'btn btn-primary', 
        'buttondown_class' => 'btn btn-info', 
        'buttonup_txt' => '<i class="glyphicon glyphicon-plus-sign"></i>', 
        'buttondown_txt' => '<i class="glyphicon glyphicon-minus-sign"></i>'
        
    ]])->label('Left Early (Minutes)'); ?>

         </div>
          <div class="col-sm-8">
  
  
   <?php $data = ArrayHelper::map(Abnormality::find()->asArray()->all(), 'ab_name', 'ab_name');
	foreach($data as $d)
		$langss[]=$d;

	echo $form->field($model, 'remarks')->widget(Select2::classname(),[
			'name' => 'remarks[]',
			'options' => ['placeholder' => ''],
			'pluginOptions' => [
				'tags' => $langss,
				'maximumInputLength' => 5000,
				'multiple' => true
			],
		]); 
	?>
	
    </div>
    
    
    
   
</div>
<div class="hide">
             <?= $form->field($model, 'fm_date')->hiddenInput(['value'=>date('Y-m-d')])->label('')?>
             <?= $form->field($model, 'tt_id')->hiddenInput(['value'=>$model->tt_id])->label('')?>
             <?= $form->field($model, 'faculty_id')->hiddenInput(['value'=>$faculty_id])->label('')?>
             <?= $form->field($model, 'subject_id')->hiddenInput(['value'=>$subject_id])->label('')?>
             <?= $form->field($model, 'gr_id')->hiddenInput(['value'=>$gr_id])->label('')?>
             <?= $form->field($model, 'room')->hiddenInput(['value'=>$room_occupied])->label('')?>
             <?= $form->field($model, 'tf')->hiddenInput(['value'=>$tf])->label('')?>   
             <?= $form->field($model, 'tt')->hiddenInput(['value'=>$tt])->label('')?>
             <?= $form->field($model, 'dayofweek')->hiddenInput(['value'=>$dayofweek])->label('')?>
             
         </div>
    <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
    <div class="col-xs-6">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Save') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-6">
    <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
    </div>
     </div>


    <?php ActiveForm::end(); ?>

</div>
  </div>
</div>


