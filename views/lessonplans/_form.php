<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="semesterdefined-form">
  <?php
    if($this->context->action->id == 'update')
        $action = ['update', 'id'=>$_REQUEST['id']];
    else
        $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'lessonplans-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
      <div class="col-sm-1">
     <?= Html::activeHiddenInput($model, "lessonplan_id") ?>
       <?= $form->field($model, 'lesson_co')->dropDownList([''=>Yii::t('academics', '---')]); ?>
    </div>

     <div class="col-sm-3">
       <?= $form->field($model, 'lesson_book')->dropDownList([''=>Yii::t('academics', '--- Book ---')]); ?>
    </div>

    <div class="col-sm-1">
      <?= $form->field($model, 'book_page',['inputOptions'=>[ 'class'=>'form-control', 'placeholder'=>Yii::t('academics', 'No.')] ])->textInput(['maxlength' => 4]); ?>
    </div>
         <div class="col-sm-2">
      <?= $form->field($model, 'ppt_url')->radioList(array('S'=>'Section','H'=>'House')); ?>
    </div>
 <div class="col-sm-4">
      <?= $form->field($model, 'video_url',['inputOptions'=>[ 'class'=>'form-control', 'placeholder'=>Yii::t('academics', 'URL')] ])->textInput(['maxlength' => 200]); ?>
    </div>

 
</div>
    <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
    <div class="col-xs-6">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Create') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-6">
    <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
    </div>
     </div>

    <?php ActiveForm::end(); ?>
</div>
  </div>
</div>
