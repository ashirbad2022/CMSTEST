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
<div class="courseoutcome-form">
  <?php
if($this->context->action->id == 'update'){
        $facbookInfo = app\modules\academics\models\Courseoutcome::find()->where([ 'co_id' => $_REQUEST['id']])->one();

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
            'id' => 'courseoutcome-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-6">
        <?php echo $form->field($model,'co_subject_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\academics\models\Subjectteacher::find()->joinWith('subjectteacherSubject')->Where(['subjectteacher.subjectteacher_employee_id'=>\Yii::$app->user->identity->id])->andWhere(['subjectteacher.is_status'=>0])->orderBy(['(subjects.subject_name)' => SORT_ASC])->all(),'subjectteacher_subject_id',function($model){return $model->subjectteacherSubject->subject_name." (".$model->subjectteacherSubject->subject_code.")";}),
            [
                    'prompt'=> Yii::t('academics', '--- Select Subject ---'),
                  
                ]       
                )->label(false); 
                ?>
    </div>
    <div class="col-sm-2">
        <?php echo $form->field($model,'cotype',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\academics\models\CoDefined::find()->all(),'cotype','cotype'),
            [
                    'prompt'=> Yii::t('academics', '--- Select CO ---'),
                  
                ]       
                )->label(false); 
                ?>
    </div>
    <div class="col-sm-4">
        <?= $form->field($model, 'codescription',['inputOptions'=>[ 'class'=>'form-control', 'placeholder'=>Yii::t('academics', 'CO Description')] ])->textInput(['maxlength' => 200])->label(false); ?>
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



