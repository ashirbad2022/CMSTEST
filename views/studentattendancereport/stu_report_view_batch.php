<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

$this->title = Yii::t('report', 'Student Attendance Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<h2 class="page-header">
    <i class="fa fa-info-circle"></i> Student Attendance Report
</h2>

<?php if (Yii::$app->session->hasFlash('studerror')): ?>
<div class="alert alert-danger">
    <?= Yii::$app->session->getFlash('studerror'); ?>
</div>
<?php endif; ?>

<div class="box box-info box-solid">
<div class="box-header with-border">
    <h4 class="box-title"><i class="fa fa-search"></i> Select Course, Batch & Date</h4>
</div>

<?php $form = ActiveForm::begin(['id' => 'stu_info-form']); ?>

<div class="box-body">
<div class="row">

<div class="col-sm-2">
<?= $form->field($model, 'student_attendance_date_from')
    ->widget(yii\jui\DatePicker::class, [
        'clientOptions' => ['dateFormat' => 'dd-mm-yyyy'],
        'options' => ['class' => 'form-control']
    ])->label('From Date'); ?>
</div>

<div class="col-sm-2">
<?= $form->field($model, 'student_attendance_date_to')
    ->widget(yii\jui\DatePicker::class, [
        'clientOptions' => ['dateFormat' => 'dd-mm-yyyy'],
        'options' => ['class' => 'form-control']
    ])->label('To Date'); ?>
</div>

<div class="col-sm-4">
<?= $form->field($model, 'stu_master_course_id')->dropDownList(
    ArrayHelper::map(
        app\modules\course\models\Courses::find()->where(['is_status' => 0])->all(),
        'course_id',
        'course_name'
    ),
    [
        'prompt' => '--- Select Course ---',
        'onchange' => '
            $.get("'.Url::toRoute('dependent/acadbatchsemhouse').'", { id: $(this).val() })
            .done(function(data){
                $("#'.Html::getInputId($model, 'report_batch_id').'").html(data);
            });
        ',
    ]
); ?>
</div>

<div class="col-sm-4">
<?= $form->field($model, 'report_batch_id')->dropDownList(
    [],
    ['prompt' => '--- Select Batch ---']
); ?>
</div>

</div>

<div class="row">
    <?= $this->render('stu_select_form'); ?>
</div>
</div>

<div class="box-footer">
<?= Html::submitButton('Generate Report', ['class' => 'btn btn-success']); ?>
<br><br>
<small class="text-danger">
* Data loading may take 1–2 minutes depending on batch strength.
</small>
</div>

<?php ActiveForm::end(); ?>
</div>
