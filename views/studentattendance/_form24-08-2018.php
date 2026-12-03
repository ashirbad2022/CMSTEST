<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\builder\TabularForm;
use kartik\grid\GridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\widgets\TimePicker;


if(Yii::$app->controller->action->id == 'create')
    $label = Yii::t('subjects', 'Add');
else
    $label = Yii::t('subjects', 'Update');
?>

    <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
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
    <div class="col-xs-12 col-sm-4 col-lg-2">
    <?= $form->field($model, 'student_attendance_classstarttime')->widget(TimePicker::classname(), []); ?>
    </div>
    <div class="col-xs-12 col-sm-4 col-lg-2">
    <?= $form->field($model, 'student_attendance_classendtime')->widget(TimePicker::classname(), []); ?>
    </div>
    <div class="col-xs-12 col-sm-4 col-lg-6">
     <?= $form->field($model, 'shst_master_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacher::find()->select('shst_teacher_id, shst_id, shst_course_id, shst_batch_id, shst_semester, shst_section_house_type, shst_section_house_id, shst_subject_id, student_group, courses.course_name AS ccorse, batches.batch_name AS bbatch,emp_info.emp_first_name AS empname, subjects.subject_name AS subjectname, house_defined.section_name as housename, section_defined.section_name as sectionname')->distinct()->
        joinWith(['courseBy', 'batchBy', 'facultyBy','subjectBy','onlyifsectionBy','onlyifhouseBy','activesemBy'])->where(['section_house_subject_teacher.is_status' => 0])->andWhere(['semester_defined.is_active' => '0'])->andWhere(['shst_teacher_id' => \Yii::$app->user->identity->id])->andWhere(['teacher_type' => 'M'])->all(),function($model, $defaultValue) {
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
<link href="/cms/assets/6700f1b6/css/checkbox-x.css" rel="stylesheet">
<link href="/cms/assets/cf95a92b/css/checkbox-x.min.css" rel="stylesheet">
<style>
tr {
    display: block;
    border-bottom: 1px solid #000;
    width: 700px;
}
tr.oddrow {
    display: block;
    border-bottom: 1px solid #F00;
}
br {
        line-height: 2px;
     }
</style>
<script type="text/javascript">
// Specify the normal table row background color
//   and the background color for when the mouse 
//   hovers over the table row.

var TableBackgroundNormalColor = "#ffffff";
var TableBackgroundMouseoverColor = "#9999ff";

// These two functions need no customization.
function ChangeBackgroundColor(row) { row.style.backgroundColor = TableBackgroundMouseoverColor; }
function RestoreBackgroundColor(row) { row.style.backgroundColor = TableBackgroundNormalColor; }
</script>


<div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
<fieldset>
    <div class="checkbox">
    <div class="col-xs-12 col-sm-4 col-lg-12">
    <div style="padding: 5px 5px 5px 50px;">
    <input type="checkbox" class="checkall" id="check_all_id">
        <label for="check_all_id"> <?php echo Yii::t('report', 'Mark All Students Present/Absent'); ?> </label>


    <?= $form->field($model, 'student_attendance_student_id')->checkboxList([])->label(''); ?>
    </div>

     </div>
     </div>
</fieldset>
     </div>
   
    </div>
    </div>
  


           <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
                   
       <div class="col-xs-6">
                        <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Take Attendance') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
                    </div>
                    <div class="col-xs-6">
                        <?= Html::a(Yii::t('academics', 'Cancel'), ['index'], ['class' => 'btn btn-default btn-block']) ?>
                    </div>
    </div>
</div>

    <?php ActiveForm::end(); ?>
    <script>
$(function () {
    $('.checkall').click(function () {
        $(this).parents('fieldset:eq(0)').find(':checkbox').prop('checked', this.checked);
        if(this.checked)
           $(this).parents("fieldset:eq(0)").find(".checkbox").prop("checked",true);
        else
           $(this).parents("fieldset:eq(0)").find(".checkbox").prop("checked",false);
    });
});

$(document).ready(function(){
    $('.btn.generate').click(function (e) {
        if($("input[type=checkbox]:checked").length === 0)
        {
            e.preventDefault();
            alert("<?php echo Yii::t('report', 'Please select atleast one checkbox') ?>");
            return false;
        }
    });
});
</script>



