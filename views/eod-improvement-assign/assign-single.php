<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Assign Single Evaluation';
?>

<h3><?= Html::encode($this->title) ?></h3>

<p>
    <b>Student Reg No:</b> <?= Html::encode($model->stu_regno) ?><br>
    <b>Paper Code:</b> <?= Html::encode($model->paper_code) ?><br>
    <b>Paper Name:</b> <?= Html::encode($model->paper_name) ?><br>
    <b>Semester:</b> <?= Html::encode($model->stu_semester) ?>
</p>

<?php $form = ActiveForm::begin(); ?>

<?= Html::dropDownList('employee_id', $model->assigned_to, $employeeList, [
    'class' => 'form-control',
    'prompt' => 'Select Employee'
]) ?>

<br>

<?= Html::submitButton('Assign Employee', [
    'class' => 'btn btn-success'
]) ?>

<?= Html::a('Back', ['index'], [
    'class' => 'btn btn-default'
]) ?>

<?php ActiveForm::end(); ?>