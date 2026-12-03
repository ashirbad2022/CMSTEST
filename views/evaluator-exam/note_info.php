<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\widgets\FileInput;
?>

   

  <div class="videolecture-view">
<?php
if(isset($sem) AND isset($ex) AND isset($sub))
{
?>
          <?php $form = ActiveForm::begin(['options' => [
            'enctype' => 'multipart/form-data',
            'id' => 'dynamic-form'
        ]]); ?>
        
    <div class="row">
        
         <div class="col-sm-4">
        <?= $form->field($noteModel, 'ex_date')->textInput(['value'=>$ex,'readonly'=> true])->label('Date of Examination')?>
        </div>
        <div class="col-sm-4">
        <?= $form->field($noteModel, 'ex_sem')->textInput(['value'=>$sem,'readonly'=> true])->label('Semester')?>
        </div>
         <div class="col-sm-4">
        <?= $form->field($noteModel, 'ex_code')->textInput(['value'=>$sub,'readonly'=> true])->label('Subject Code')?>
        </div>
        <div class="col-sm-12">
        <?= $form->field($noteModel, 'ex_pap')->textInput(['value'=>\app\modules\academics\models\UniversitySubjects::findOne(['subject_code' => $sub])->subject_name,'readonly'=> true])->label('Paper Name')?>
        </div>
        
       
         <div class="form-group col-xs-12 col-sm-12 col-lg-12 no-padding edusecArLangCss">
        <div class="col-xs-12">
        <?= $form->field($noteModel, 'questionpaper_path')->fileInput(['data-filename-placement' => "inside",'title' => Yii::t('stu', 'Attach Question Paper')])->label('Choose File to Upload'); ?>
        </div>
        </div>
        </div>
    <div class="form-group">
        <?= Html::submitButton($noteModel->isNewRecord ? 'Upload' : 'Upload', ['class' => 'btn btn-primary']) ?>
       
    </div>

    <?php ActiveForm::end(); ?>
        <?php
      }
      else
      {
          echo "Oops! this action can't be performed.";
      }
      ?>

</div>
<script>
$(document).ready(function(){
     $('input[type=file]').bootstrapFileInput();
});
</script>