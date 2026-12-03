<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\student\models\StuInfo;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="classroom-form">
  <?php

        $action = ['update', 'id'=>$_REQUEST['id']];

    //if($this->context->action->id == 'update')
      //  $action = ['update', 'id'=>$_REQUEST['id']];
    //else
      //  $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'classroom-form',
            'action' => $action,
            'enableAjaxValidation' => false,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-2">
        <?= $form->field($model, 'stu_regno',['inputOptions'=>[ 'class'=>'form-control'] ])->textInput(['readOnly'=> true]); ?>
    </div>
    <div class="col-sm-4">
        <?php
        $model->stu_name=StuInfo::findOne(['stu_unique_id'=>$model->stu_regno])->stu_first_name.' '.StuInfo::findOne(['stu_unique_id'=>$model->stu_regno])->stu_middle_name.' '.StuInfo::findOne(['stu_unique_id'=>$model->stu_regno])->stu_last_name;
        ?>
        <?= $form->field($model, 'stu_name',['inputOptions'=>[ 'class'=>'form-control'] ])->textInput(['readOnly'=> true])->label('Student Name'); ?>
        
    </div>
    <div class="col-sm-2">
        <?= $form->field($model, 'stu_semester',['inputOptions'=>[ 'class'=>'form-control'] ])->textInput(['readOnly'=> true]); ?>
       
    </div>
    <div class="col-sm-2">
        <?= $form->field($model, 'paper_code',['inputOptions'=>[ 'class'=>'form-control'] ])->textInput(['readOnly'=> true]); ?>
    </div>
    <div class="col-sm-2">
        <?= $form->field($model, 'grade',['inputOptions'=>[ 'class'=>'form-control', 'placeholder'=>Yii::t('academics', 'Grade')] ])->textInput(['readOnly'=> true]); ?>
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



