<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\widgets\TimePicker;
use kartik\widgets\TouchSpin;
use app\modules\academics\models\Floormanagerol;
use app\modules\academics\models\OnlineInfo;
use kartik\widgets\Select2;
use app\modules\academics\models\Abnormality;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */


$thedata=OnlineInfo::find()->andWhere(['ot_id'=>$iid])->one();

?>


<div class="floormanager-form">
 

   <?php $form = ActiveForm::begin([
            'id' => 'classroom-form',
            'enableAjaxValidation' => true,
                ]); ?>

   <div class="row">
 
        <div class="col-sm-4">
    <?= $form->field($itemModel, 'class_not_held',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array(''=>'---','All Students Absent'=>'All Students Absent','No Faculty Present'=>'No Faculty Present','Seminar/Workshop/Conference'=>'Seminar/Workshop/Conference','Study Tour'=>'Study Tour','Internal Examination'=>'Internal Examination','University Examination'=>'University Examination','Registration'=>'Registration'),array('size'=>1))->label('Reason if Class Not Held'); ?>
    </div>
         
         <div class="col-sm-4">
              
            <?php echo $form->field($itemModel,'taken_by',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(),'empMastersagain.emp_master_user_id',function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }),
            [
                    'options' => [$thedata->ot_teacher_id => ['Selected'=>'selected']],
                    'prompt'=> Yii::t('academics', '--- Select Teacher ---'),
                  
                ]       
                )->label('Class Taken By'); 
                ?>
         </div>
         
         <div class="col-sm-4">
             <?php echo $form->field($itemModel,'subject_taught',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(),'subject_id','subject_name'),
            [
                     'options' => [$thedata->ot_subject_id => ['Selected'=>'selected']],
                    'prompt'=> Yii::t('academics', '--- Select Subject ---'),
                  
                ]       
                )->label('Subject Taught'); 
                ?>
         </div>
     
     </div>
     <div class="row">
         <div class="col-sm-3">
              <?= $form->field($itemModel, 'late_to_class')->widget(TouchSpin::classname(), ['pluginOptions' => [
        'buttonup_class' => 'btn btn-primary', 
        'buttondown_class' => 'btn btn-info', 
        'buttonup_txt' => '<i class="glyphicon glyphicon-plus-sign"></i>', 
        'buttondown_txt' => '<i class="glyphicon glyphicon-minus-sign"></i>'
        
    ]])->label('Late to Class (Minutes)'); ?>

         </div>
         <div class="col-sm-3">
              <?= $form->field($itemModel, 'early_from_class')->widget(TouchSpin::classname(), ['pluginOptions' => [
        'buttonup_class' => 'btn btn-primary', 
        'buttondown_class' => 'btn btn-info', 
        'buttonup_txt' => '<i class="glyphicon glyphicon-plus-sign"></i>', 
        'buttondown_txt' => '<i class="glyphicon glyphicon-minus-sign"></i>'
        
    ]])->label('Left Early (Minutes)'); ?>

         </div>
         
         <div class="col-sm-3">
             <?= $form->field($itemModel, 'student_camera',['inputOptions'=>[ 'class'=>'form-control', 'placeholder'=>Yii::t('academics', '0')] ])->textInput(['maxlength' => 3])->label('No. of Students With Camera'); ?>
             </div>
        <div class="col-sm-3">
              <?= $form->field($itemModel, 'teacher_camera')->widget(kartik\widgets\SwitchInput::className(),
                [
            'model'=>$itemModel,
            'name' => 'teacher_camera',
    'pluginOptions' => [
        'size' => 'large',
        'onColor' => 'success',
        'offColor' => 'danger',
        'onText' => 'On',
        'offText' => 'Off',
                     ],])->label('Teacher Camera') ?> 

         </div>
         </div>
         <div class="row">
          <div class="col-sm-12">
  
  
   <?php $data = ArrayHelper::map(Abnormality::find()->asArray()->all(), 'ab_name', 'ab_name');
	foreach($data as $d)
		$langss[]=$d;

	echo $form->field($itemModel, 'remarks')->widget(Select2::classname(),[
			'name' => 'remarks[]',
			'options' => ['placeholder' => ''],
			'pluginOptions' => [
				'tags' => $langss,
				'maximumInputLength' => 5000,
				'multiple' => true
			],
		]); 
	?>
	
	 <?= $form->field($itemModel, 'mastertimetable_id')->hiddenInput(['value'=>$thedata->tt_id])->label(false)?>
             <?= $form->field($itemModel, 'onlineclass_id')->hiddenInput(['value'=>$iid])->label(false)?>
             <?= $form->field($itemModel, 'teacher_name')->hiddenInput(['value'=>$thedata->ot_teacher_id])->label(false)?>
             <?= $form->field($itemModel, 'subject_alias')->hiddenInput(['value'=>$thedata->ot_subject_id])->label(false)?>  
    </div>
    

         
    <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
    <div class="col-xs-6">
        <?= Html::submitButton($itemModel->isNewRecord ? Yii::t('academics', 'Save') : Yii::t('academics', 'Update'), ['class' => $itemModel->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-6">
    <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
    </div>
     </div>

</div>
    <?php ActiveForm::end(); ?>

</div>
 

