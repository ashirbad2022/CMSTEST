<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use app\modules\academics\models\Tablesheetfloormanager;
use app\modules\academics\models\Floormanager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Academic Load/Performance Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academic Load/Performance Report')];

?>

<?php if(\Yii::$app->getSession()->hasFlash('studerror')) : ?>
<div class="alert alert-danger alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		<span aria-hidden="true">&times;</span>
	</button>
	<?= \Yii::$app->getSession()->getFlash('studerror'); ?>
</div>
<?php endif; ?>
<?php
  $action = ['index'];
    $form = ActiveForm::begin([
            'id' => 'floormanager-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-2">
     <?= $form->field($model, 'fm_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'fm_date', 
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
     <div class="col-sm-2">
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
     <div class="col-sm-2">
      <?= $form->field($model, 'student_batch[]')->dropDownList(ArrayHelper::map(app\modules\course\models\Batches::find()->where(['is_status' => 0])->orderBy(['(batch_name)' => SORT_DESC])->all(),'batch_id','batch_name','batchCourse.course_name'),['multiple' => "multiple", 'class'=>'form-control', 'placeholder' => $model->getAttributeLabel('student_batch')])->label('Select Batch(es)') ?>
    </div>
     <div class="col-sm-2">
      <?= $form->field($model, 'branch_of_study[]')->dropDownList(ArrayHelper::map(app\modules\course\models\Section::find()->where(['is_status' => 0])->orderBy(['(section_name)' => SORT_ASC])->all(),'section_id','section_name'),['multiple' => "multiple", 'class'=>'form-control', 'placeholder' => $model->getAttributeLabel('branch_of_study')])->label('Select Branch(es)') ?>

    </div>
    
    <div class="col-sm-2"><br>
   <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Generate') : Yii::t('academics', 'Generate'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
     
    </div>
      <div class="col-sm-2"><br>
   <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
     
    </div>
    </div>
   
     <?php ActiveForm::end(); ?>



<script>

$(document).ready(function() {
        $('#<?= Html::getInputId($model, "student_batch")?>').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
        enableCaseInsensitiveFiltering: true,
        enableClickableOptGroups: true,
        buttonText: function(options, select) {
                if (options.length === 0) {
                    return 'Select Batch(es)';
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

          $('#<?= Html::getInputId($model, "branch_of_study")?>').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
        enableCaseInsensitiveFiltering: true,
        enableClickableOptGroups: true,
        buttonText: function(options, select) {
                if (options.length === 0) {
                    return 'Select Branch(es)';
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