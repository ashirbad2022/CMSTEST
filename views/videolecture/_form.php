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
<div class="videolecture-form">
  <?php
if($this->context->action->id == 'update'){
        $facbookInfo = app\modules\academics\models\Videolecture::find()->where([ 'l_id' => $_REQUEST['id']])->one();

    if (isset($facbookInfo)){
        if ($facbookInfo->created_by == \Yii::$app->user->identity->id){
        $action = ['update', 'id'=>$_REQUEST['id']];
    }
    else $action = ['Reset'];
    }
        }
    else
        $action = ['create'];

    //if($this->context->action->id == 'update')
      //  $action = ['update', 'id'=>$_REQUEST['id']];
    //else
      //  $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'videolecture-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-4">
        <?php echo $form->field($model,'related_subject',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(),'subject_id','subject_name'),
            [
                    'prompt'=> Yii::t('academics', '--- Select Subject ---')
                  
                ]       
                )->label(false); 
                
                ?>
    </div>
    
    <div class="col-sm-8">
        <?= $form->field($model, 'brief_description',['inputOptions'=>[ 'class'=>'form-control', 'placeholder'=>Yii::t('academics', 'Video Description in brief')] ])->textInput(['maxlength' => 2000])->label(false); ?>
    </div>

</div>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-8">
        <?= $form->field($model, 'video_url',['inputOptions'=>[ 'class'=>'form-control', 'placeholder'=>Yii::t('academics', 'Video URL')] ])->textInput(['maxlength' => 2000])->label(false); ?>
    </div>
    <div class="col-sm-1">
        or
    </div>
    <div class="col-sm-3">
        Upload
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



