<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\course\models\Subjects;
use app\modules\employee\models\SectionHouseSubjectTeacher;
use app\modules\employee\models\ExaminationDefined;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="examination-form">
  <?php
    if($this->context->action->id == 'update')
        $action = ['update', 'id'=>$_REQUEST['id']];
    else
        $action = ['create'];
    ?>
    
    <?php $form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-6">
        <?= $form->field($model, 'subjectexam_shst_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacher::find()->select('shst_teacher_id, shst_id, shst_course_id, shst_batch_id, shst_semester, shst_section_house_type, shst_section_house_id, shst_subject_id, student_group, courses.course_name AS ccorse, batches.batch_name AS bbatch,emp_info.emp_first_name AS empname, subjects.subject_name AS subjectname, house_defined.section_name as housename, section_defined.section_name as sectionname')->distinct()->
        joinWith(['courseBy', 'batchBy', 'facultyBy','subjectBy','onlyifsectionBy','onlyifhouseBy','activesemBy'])->where(['section_house_subject_teacher.is_status' => 0])->andWhere(['semester_defined.is_active' => '0'])->andWhere(['shst_teacher_id' => \Yii::$app->user->identity->id])->andWhere(['teacher_type' => 'M'])->all(),function($model, $defaultValue) {
        return $model['shst_id'];
    },function($model, $defaultValue) {
        //return $model['empname'].'-'.$model['shst_id'].'-'.$model['ccorse'].'-'.$model['bbatch'].'-'.$model['shst_semester'].'-'.$model['shst_section_house_type'].'-'.$model['shst_section_house_id'].'-'.$model['subjectname'].'-'.$model['student_group'];
        if ($model['shst_section_house_type']=='H'){
        return $model['bbatch'].'-SEM-'.$model['shst_semester'].'-'.$model['housename'].'-'.$model['subjectname'].'('.$model->subjectBy->subject_code.')-'.$model['student_group'];}
         if ($model['shst_section_house_type']=='S'){
        return $model['bbatch'].'-SEM-'.$model['shst_semester'].'-'.$model['sectionname'].'-'.$model['subjectname'].'-'.$model['student_group'];}
    }),
            [
                    'prompt'=> Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/fetchrelatedexams').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'subjectexam_exam_id').'" ).html( data );
                            }
                        );
                    '   
                  
                ]       
                )->label(false); 
                ?>
    </div>
    <div class="col-sm-6">
        <?= $form->field($model, 'subjectexam_exam_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Select Examination/Test/Quiz -')])->label(false); ?>
       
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


