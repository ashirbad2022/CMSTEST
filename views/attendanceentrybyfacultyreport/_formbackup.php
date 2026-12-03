<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\StudentAttendance */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="student-attendance-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">

    <div class="col-xs-12 col-sm-4 col-lg-2">
        <?= $form->field($model, 'student_attendance_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'student_attendance_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,],
                'options'=>[
            'class'=>'form-control',
                     ],]) ?>        
    </div>
    <div class="col-xs-12 col-sm-4 col-lg-1">
    <?= $form->field($model, 'student_attendance_classstarttime')->textInput() ?>
    </div>
    <div class="col-xs-12 col-sm-4 col-lg-1">
    <?= $form->field($model, 'student_attendance_classendtime')->textInput() ?>
    </div>
    <div class="col-xs-12 col-sm-4 col-lg-8">
     <?= $form->field($model, 'shst_master_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacher::find()->select('shst_teacher_id, shst_id, shst_course_id, shst_batch_id, shst_semester, shst_section_house_type, shst_section_house_id, shst_subject_id, student_group, courses.course_name AS ccorse, batches.batch_name AS bbatch,emp_info.emp_first_name AS empname, subjects.subject_name AS subjectname, house_defined.section_name as housename, section.section_name as sectionname')->distinct()->
        joinWith(['courseBy', 'batchBy', 'facultyBy','subjectBy','onlyifsectionBy','onlyifhouseBy'])->where(['section_house_subject_teacher.is_status' => 0])->andWhere(['shst_teacher_id' => \Yii::$app->user->identity->id])->andWhere(['teacher_type' => 'M'])->all(),function($model, $defaultValue) {
        return $model['shst_teacher_id'].'-'.$model['shst_id'].'-'.$model['shst_course_id'].'-'.$model['shst_batch_id'].'-'.$model['shst_semester'].'-'.$model['shst_section_house_type'].'-'.$model['shst_section_house_id'].'-'.$model['shst_subject_id'].'-'.$model['student_group'];
    },function($model, $defaultValue) {
        //return $model['empname'].'-'.$model['shst_id'].'-'.$model['ccorse'].'-'.$model['bbatch'].'-'.$model['shst_semester'].'-'.$model['shst_section_house_type'].'-'.$model['shst_section_house_id'].'-'.$model['subjectname'].'-'.$model['student_group'];
        if ($model['shst_section_house_type']=='H'){
        return $model['bbatch'].'-SEM-'.$model['shst_semester'].'-'.$model['housename'].'-'.$model['subjectname'].'-'.$model['student_group'];}
         if ($model['shst_section_house_type']=='S'){
        return $model['bbatch'].'-SEM-'.$model['shst_semester'].'-'.$model['sectionname'].'-'.$model['subjectname'].'-'.$model['student_group'];}
    }),
        [
                    'prompt'=>Yii::t('academics', '--- Select Course ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/lessonplanfecth').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'student_attendance_lessonplan_id').'" ).html( data );
                            }
                        ),
                        $.get( "'.Url::toRoute('dependent/studentfecth').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($model, 'student_attendance_student_id').'" ).html( data );
                            }
                        );
                    '    
                ]); ?>
    </div>
    </div>



    <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">

    
    <div class="col-xs-12 col-sm-4 col-lg-12">
    <?= $form->field($model, 'student_attendance_lessonplan_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Select topic covered -')]); ?>
     </div>
     </div>

<div class="col-xs-12 col-sm-12 col-lg-12 no-padding">

    
    <div class="col-xs-12 col-sm-4 col-lg-12">
    <?= $form->field($model, 'student_attendance_student_id[]')->checkboxList([]); ?>
<!--
    <?= $form->field($model, 'student_attendance_student_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Select Students -')]); ?>-->
     </div>
     </div>
   
    </div>
    

    

    
    <?= $form->field($model, 'student_attendance_present_absent')->textInput(['maxlength' => 11]) ?>
    <?= $form->field($model, 'student_attendance_master_id')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'student_attendance_user_id')->textInput(['maxlength' => 11]) ?>

      <?= $form->field($model, 'shst_subject_type')->textInput(['maxlength' => 1]) ?>

    <?= $form->field($model, 'shst_teacher_emp_info_id')->textInput() ?>

    <?= $form->field($model, 'shst_teacher_emp_master_id')->textInput() ?>
<!--
    <?//= $form->field($model, 'shst_course_id')->textInput() ?>

    <?//= $form->field($model, 'shst_batch_id')->textInput(['maxlength' => 11]) ?>

    <?//= $form->field($model, 'shst_semester')->textInput() ?>

    <?//= $form->field($model, 'shst_section_house_type')->textInput(['maxlength' => 1]) ?>

    <?//= $form->field($model, 'shst_section_house_id')->textInput() ?>

    <?//= $form->field($model, 'shst_subject_id')->textInput() ?>

    <?//= $form->field($model, 'shst_teacher_user_id')->textInput() ?>

    <?//= $form->field($model, 'student_group')->textInput(['maxlength' => 3]) ?>

    <?//= $form->field($model, 'created_at')->textInput() ?>

    <?//= $form->field($model, 'created_by')->textInput() ?>

    <?//= $form->field($model, 'updated_at')->textInput() ?>

    <?//= $form->field($model, 'updated_by')->textInput() ?>

    <?//= $form->field($model, 'is_status')->textInput() ?>
-->
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Create') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
