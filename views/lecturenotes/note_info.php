<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\widgets\FileInput;
?>

   

  <div class="videolecture-view">
<?php
if(isset($sem) AND isset($tea) AND isset($sub))
{
?>
          <?php $form = ActiveForm::begin(['options' => [
            'enctype' => 'multipart/form-data',
            'id' => 'dynamic-form'
        ]]); ?>
        
    <div class="row">
        
        <div class="col-sm-10">
       
        <?php echo $form->field($noteModel,'subject',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\course\models\Subjects::find()->andWhere(['subject_id' => $sub])->all(),'subject_id','subject_name'))->label('Subject'); 
                ?>
        </div>
        <div class="col-sm-2">
        <?= $form->field($noteModel, 'sem')->textInput(['value'=>$sem,'readonly'=> true])->label('Semester')?>
        </div>
        <div class="col-sm-12">
        
        <?php echo $form->field($noteModel,'teacher',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master_user_id' => $tea])->all(),'empMastersagain.emp_master_user_id',function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }))->label('Faculty'); 
                ?>
        </div>
        <div class="col-sm-12">
        <?= $form->field($noteModel, 'description')->textInput()->label('Description')?>
        </div>
         <div class="form-group col-xs-12 col-sm-12 col-lg-12 no-padding edusecArLangCss">
        <div class="col-xs-12">
        <?= $form->field($noteModel, 'attachment')->fileInput(['data-filename-placement' => "inside",'title' => Yii::t('stu', 'Attach Lecture Note')])->label('Choose File to Upload'); ?>
        </div>
        </div>
        </div>
    <div class="form-group">
        <?= Html::submitButton($modelAddress->isNewRecord ? '' : 'Upload', ['class' => 'btn btn-primary']) ?>
       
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