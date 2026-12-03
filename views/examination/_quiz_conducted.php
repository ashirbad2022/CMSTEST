<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\widgets\Pjax;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\EmpCategory */
/* @var $form yii\widgets\ActiveForm */
echo "<h4 style='color:#327CDA;'>";
if($model->facs->shst_section_house_type=='S')  { 
    $ysec=$model->onlyifsectionBy->sid;
        echo $model->btchBy->batch_name.'-SEM-'.$model->facs->shst_semester.'-'.$model->onlyifsectionBy->section_name.'-'.$model->subjectfromShst->subject_name.'-'.$model->facs->student_group;
          }
          else if($model->facs->shst_section_house_type=='H')  {                    $ysec=$model->onlyifhouseBy->id;
        echo $model->btchBy->batch_name.'-SEM-'.$model->facs->shst_semester.'-'.$model->onlyifhouseBy->section_name.'-'.$model->subjectfromShst->subject_name.'-'.$model->facs->student_group;
          }
echo "&nbsp;&nbsp;<font color='#7525E1'>".$model->examfromExamdefined->exam_name."</font>";
echo "</h4>";
echo "<h5 style='color:#900C3F;'><i class=\"fa fa-info-circle\"></i> Once done, this action can't be Undone.</h5><h5 style='color:#900C3F;'><i class=\"fa fa-info-circle\"></i> Make sure you are choosing the correct Quiz you have conducted and want to link against the above Examination.</h5>";
?>

<div class="col-xs-12 col-lg-12">
  <div class="box-success box view-item col-xs-12 col-lg-12">
   <div class="bank-master-form">
    <?php $form = ActiveForm::begin([
			'id' => 'bank-master-form',
			'action' => ['linkquiz','id'=>$id],
			'enableAjaxValidation' => false,
			
    ]); ?>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-12 col-lg-12">
     <?=
        $form->field($model, 'subjectexam_id')->hiddenInput(['value'=> $id])->label(false);
        ?>
    </div>
    <div class="col-xs-12 col-sm-12 col-lg-12">
         <?php echo $form->field($model,'markfetch_id',['inputOptions'=>[ 'class'=>'form-control','required'=>'required'] ])->dropDownList(ArrayHelper::map(\app\modules\onlineexam\models\OnlineQuiz::find()->andWhere(['screated_by'=>$model->created_by ])->andWhere(['LIKE','gids',$model->btchBy->batch_id])->andWhere(['LIKE','shids',$model->btchBy->batch_id.'^'.$model->facs->shst_section_house_type.'^'.$ysec])->orderBy(['(quid)' => SORT_DESC])->all(),'quid','quiz_name'),
            [
                    'prompt'=> Yii::t('academics', '--- Select Quiz ---')
                  
                ]       
                )->label('Select Quiz'); 
                ?>
    </div>


   
    
   </div>
    <div class="form-group col-xs-12 col-sm-6 col-lg-6 no-padding edusecArLangCss">
	<div class="col-xs-6">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('fees', 'Create') : Yii::t('fees', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
	</div>
	<div class="col-xs-6">
	    <?= Html::resetButton(Yii::t('fees', 'Clear'), ['class' => 'btn btn-default btn-block']); ?>
	</div>
    </div>

    <?php ActiveForm::end(); ?>
   </div>
  </div>
</div>