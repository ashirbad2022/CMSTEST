<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use kartik\widgets\TimePicker;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */

$thetimetable=Timetablemaster::find()->andWhere(['tt_id'=>$model->tt_id])->one();


?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="semesterdefined-form">
  <?php
    if($this->context->action->id == 'updateoff')
        $action = ['updateoff', 'id'=>$_REQUEST['id']];
    else if($this->context->action->id == 'updateoffx')
        $action = ['updateoffx', 'id'=>$_REQUEST['id']];
    else
        $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'semesterdefined-form',
            'action' => $action,
            'enableAjaxValidation' => false,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-3">
        <?= $form->field($model, 'ot_from')->widget(TimePicker::classname(), [])->label(false); ?>
    </div>
     <div class="col-sm-3">
       
       <?= $form->field($model, 'ot_to')->widget(TimePicker::classname(), [])->label(false); ?>
    </div>

     <div class="col-sm-3">
       
<?= $form->field($model, 'ot_subject_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'ot_teacher_id').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                
       
    </div>

    <div class="col-sm-2">
      <?= $form->field($model, 'ot_teacher_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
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
