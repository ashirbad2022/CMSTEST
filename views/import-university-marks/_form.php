<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<script>
$(document).ready(function(){
     $('input[type=file]').bootstrapFileInput();
});
</script>

<div class="col-xs-12 col-lg-12 no-padding" style="display:block;">

  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-default'; ?> box view-item col-xs-12 col-lg-12">
    <div class="stu-docs-form">

    
    <?php $form = ActiveForm::begin([
            'id' => 'stu-docs-form',
            'action' => ['import'],
            'options' => ['enctype' => 'multipart/form-data',],
            'enableAjaxValidation' => false,
            
                ]); ?>

<div class="col-xs-12 col-sm-12 col-lg-12" style="background-color:#f4f4f4; border-bottom:2px solid #ddd;margin-bottom:2%;padding:1%">
<div class="col-xs-12 col-sm-4 col-lg-4 no-padding">
            <div class="col-lg-10 col-sm-6 col-md-10">
            <?= $form->field($model, 'markfile')->fileInput(['data-filename-placement' => "inside",'title' => Yii::t('stu', 'Browse Document')])->label(false); ?>
            </div>
            
            </div>
</div>
<div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
<a href="SAMPLE_TR_SHEET.xls" target="_blank"><i class="fa fa-file-excel-o"></i> Download Sample Excel Format</a>
</div>
<div class="form-group col-xs-12 col-sm-2 edusecArLangCss" style="margin-top: 10px;">
        <?= Html::submitButton('<i class="fa fa-upload"></i>'. Yii::t('stu', 'Upload'), ['class' => $model->isNewRecord ? 'btn btn-block btn-success' : 'btn btn-primary btn-block']) ?>
        
    </div>



    

    <?php ActiveForm::end(); ?>
</div>
  </div>
</div>




